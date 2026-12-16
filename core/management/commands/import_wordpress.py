"""
Importa notísia husi database WordPress redebarai.org (MySQL/MariaDB) ba Django.

Uza:
    1. Importa dump .sql ba MySQL/MariaDB (ezemplu database `rederai_rederai`).
    2. python manage.py import_wordpress --db rederai_rederai --user wp --password ... [--uploads /dalan/wp-content/uploads]
    3. Haree relatóriu; uza --dry-run uluk atu haree de'it.

Seguransa:
    * Lee de'it (SELECT). La foti tabela users, komentáriu, opsaun, snippet.
    * Postajen spam (kazinu, aposta…) no blok HTML subar ne'ebé hacker tau (position:fixed / display:none)
      la tama. HTML hotu hamoos ho allowlist (la iha script, iframe, style).
    * Bele hala'o dala barak: postajen ne'ebé importa ona (wp_id) atualiza, la duplika.
"""

import html
import os
import re
import shutil
from datetime import date
from pathlib import Path

from django.conf import settings
from django.core.management.base import BaseCommand, CommandError
from django.utils.text import slugify

from core.models import NewsPost
from core.templatetags.rbr_tags import clean_html

SPAM_RE = re.compile(
    r"casino|kasino|kasyno|cazino|kaszin|bookmaker|betting|poker|roulette|jackpot|slots?\b|bonus(es|sen)?\b|"
    r"deposit|withdraw|gamstop|spins?\b|deep ?nude|hacklink|jojobet|viagra|crypto|kasyn|kazin|"
    r"wypłat|płatno|žaid|περιστροφ|καζίνο|казино|ставк",
    re.I,
)
# Blok HTML subar ne'ebé hacker tau iha pájina/postajen.
HIDDEN_BLOCK_RE = re.compile(
    r"(?:<!--\s*wp:html\s*-->\s*)?<(div|p|span|section)[^>]*style=\"[^\"]*(?:position:\s*(?:fixed|absolute)[^\"]*-\d{3,}px"
    r"|display:\s*none|visibility:\s*hidden)[^\"]*\"[^>]*>.*?</\1>(?:\s*<!--\s*/wp:html\s*-->)?",
    re.I | re.S,
)
BLOCK_COMMENT_RE = re.compile(r"<!--.*?-->", re.S)
SHORTCODE_RE = re.compile(r"\[/?[a-zA-Z_][\w-]*(?:\s[^\]]*)?\]")
UPLOAD_URL_RE = re.compile(r"https?://(?:www\.)?redebarai\.org/wp-content/uploads/([^\"'\s<>?#]+)", re.I)
IMG_RE = re.compile(r"<img[^>]+src=\"([^\"]+)\"", re.I)
TAG_RE = re.compile(r"<[^>]+>")

# Kategoria WordPress → kategoria notísia Django
CATEGORY_MAP = {
    "workshop": "Workshop",
    "foto evento": "Atividade",
    "informasaun": "Informasaun",
    "notisia": "Notísia",
    "noticia": "Notísia",
    "esbosu lei": "Lei & polítika",
    "sumario kazu": "Kazu",
    "forsadu": "Despeju",
    "eviksaun": "Despeju",
    "relatoriu": "Relatóriu",
    "publikasaun": "Publikasaun",
    "submisaun": "Submisaun",
}


def autop(text):
    """Versaun simples wpautop: liña mamuk = parágrafu foun (postajen editór klásiku)."""
    if re.search(r"<p[\s>]", text, re.I):
        return text
    parts = [p.strip() for p in re.split(r"\n\s*\n", text) if p.strip()]
    return "\n".join(
        p if re.match(r"<(h\d|ul|ol|table|figure|blockquote)", p, re.I) else "<p>" + p.replace("\n", "<br>") + "</p>"
        for p in parts
    )


def plain(text, words=45):
    t = html.unescape(TAG_RE.sub(" ", text))
    t = re.sub(r"\s+", " ", t).strip()
    w = t.split(" ")
    return " ".join(w[:words]) + ("…" if len(w) > words else "")


class Command(BaseCommand):
    help = "Importa notísia husi database WordPress redebarai.org (filtra spam no HTML perigozu)."

    def add_arguments(self, parser):
        parser.add_argument("--host", default=os.environ.get("WP_DB_HOST", "127.0.0.1"))
        parser.add_argument("--port", type=int, default=int(os.environ.get("WP_DB_PORT", "3306")))
        parser.add_argument("--db", default=os.environ.get("WP_DB_NAME", "rederai_rederai"))
        parser.add_argument("--user", default=os.environ.get("WP_DB_USER", "root"))
        parser.add_argument("--password", default=os.environ.get("WP_DB_PASSWORD", ""),
                            help="Di'ak liu uza variavel ambiente WP_DB_PASSWORD.")
        parser.add_argument("--prefix", default="", help="Prefiksu tabela (ezemplu w3r_). Se mamuk, buka automátiku.")
        parser.add_argument("--uploads", default="",
                            help="Dalan ba folder wp-content/uploads (husi cPanel) atu kopia imajen ba media/.")
        parser.add_argument("--dry-run", action="store_true", help="Haree de'it; la rai buat ida.")

    def handle(self, *args, **opts):
        try:
            import pymysql
        except ImportError as exc:  # pragma: no cover
            raise CommandError("Instala uluk: pip install pymysql") from exc

        conn = pymysql.connect(host=opts["host"], port=opts["port"], user=opts["user"],
                               password=opts["password"], database=opts["db"], charset="utf8mb4")
        cur = conn.cursor(pymysql.cursors.DictCursor)
        prefix = opts["prefix"] or self._detect_prefix(cur)
        uploads = Path(opts["uploads"]) if opts["uploads"] else None
        if uploads and not uploads.is_dir():
            raise CommandError(f"Folder uploads la iha: {uploads}")

        cur.execute(f"""
            SELECT p.ID, p.post_author, p.post_title, p.post_name, p.post_date, p.post_content, p.post_excerpt,
                   (SELECT GROUP_CONCAT(t.name SEPARATOR '|') FROM {prefix}term_relationships r
                      JOIN {prefix}term_taxonomy tt ON tt.term_taxonomy_id = r.term_taxonomy_id
                      JOIN {prefix}terms t ON t.term_id = tt.term_id
                     WHERE r.object_id = p.ID AND tt.taxonomy = 'category') AS cats
              FROM {prefix}posts p
             WHERE p.post_type = 'post' AND p.post_status = 'publish'
             ORDER BY p.post_date""")
        rows = cur.fetchall()
        conn.close()

        # Autór ne'ebé postajen barak liu mak spam (konta hacker) → postajen hotu husi nia la tama.
        per_author = {}
        for row in rows:
            body = HIDDEN_BLOCK_RE.sub("", row["post_content"] or "")
            is_spam = bool(SPAM_RE.search(html.unescape(row["post_title"]))) or len(SPAM_RE.findall(body)) >= 3
            tot, sp = per_author.get(row["post_author"], (0, 0))
            per_author[row["post_author"]] = (tot + 1, sp + is_spam)
        spam_authors = {a for a, (tot, sp) in per_author.items() if sp / tot >= 0.5}

        # Duplikadu (títulu hanesan) → rai de'it versaun uluk liu (rows ordena ona tuir data).
        seen_titles = set()

        stats = {"import": 0, "update": 0, "spam": 0, "empty": 0, "duplicate": 0, "images_copied": 0, "images_remote": 0}
        spam_titles = []
        for row in rows:
            title = html.unescape(row["post_title"]).strip()
            body = HIDDEN_BLOCK_RE.sub("", row["post_content"] or "")
            if row["post_author"] in spam_authors or SPAM_RE.search(title) or len(SPAM_RE.findall(body)) >= 3:
                stats["spam"] += 1
                spam_titles.append(title[:70])
                continue
            key = re.sub(r"\b(husi|ba|no)\b|[^a-z0-9]", "", html.unescape(title).lower())
            if key in seen_titles:
                stats["duplicate"] += 1
                continue
            seen_titles.add(key)
            body = BLOCK_COMMENT_RE.sub("", body)
            body = SHORTCODE_RE.sub("", body)
            body = body.replace("\r\n", "\n")
            body = self._rewrite_uploads(body, uploads, stats, opts["dry_run"])
            body = clean_html(autop(body.strip()))
            if len(plain(body, 1000)) < 20 and "<img" not in body:
                stats["empty"] += 1
                continue

            excerpt = plain(html.unescape(row["post_excerpt"] or "") or body, 45)[:400]
            first_img = IMG_RE.search(body)
            cats = [c for c in (row["cats"] or "").split("|") if c]
            category = next((CATEGORY_MAP[c.lower()] for c in cats if c.lower() in CATEGORY_MAP), "Notísia")
            pub = row["post_date"].date() if row["post_date"] else date.today()
            name = row["post_name"] or ""
            slug = (slugify(name) if name and "%" not in name else slugify(title))[:50].strip("-") or f"wp-{row['ID']}"

            existing = NewsPost.objects.filter(wp_id=row["ID"]).first()
            if not existing and NewsPost.objects.filter(slug=slug).exists():
                slug = f"{slug[:44]}-{row['ID']}"
            img = first_img.group(1) if first_img else ""
            media_prefix = "/" + settings.MEDIA_URL.strip("/") + "/"
            data = {
                "title": title[:255], "excerpt": excerpt, "body": body, "published_on": pub,
                "category": category, "is_published": True,
                # Imajen kopia ona → ImageField; se lae → link ba website uluk.
                "image": img[len(media_prefix):] if img.startswith(media_prefix) else "",
                "image_url": "" if img.startswith(media_prefix) else img,
            }
            if opts["dry_run"]:
                stats["update" if existing else "import"] += 1
                continue
            if existing:
                for k, v in data.items():
                    setattr(existing, k, v)
                existing.save()
                stats["update"] += 1
            else:
                NewsPost.objects.create(wp_id=row["ID"], slug=slug, **data)
                stats["import"] += 1

        self.stdout.write(self.style.SUCCESS(
            f"Notísia foun: {stats['import']} · atualiza: {stats['update']} · spam la tama: {stats['spam']} · "
            f"mamuk: {stats['empty']} · duplikadu: {stats['duplicate']} · imajen kopia: {stats['images_copied']} · imajen link uluk: {stats['images_remote']}"
            + (" (DRY RUN — la rai buat ida)" if opts["dry_run"] else "")
        ))
        if spam_titles and opts["verbosity"] >= 2:
            for t in spam_titles:
                self.stdout.write(f"  spam: {t}")

    def _detect_prefix(self, cur):
        cur.execute("SHOW TABLES LIKE '%posts'")
        names = [list(r.values())[0] for r in cur.fetchall()]
        names = [n for n in names if n.endswith("posts") and not n.endswith("_postmeta")]
        if not names:
            raise CommandError("La hetan tabela *posts. Uza --prefix.")
        return names[0][: -len("posts")]

    def _rewrite_uploads(self, body, uploads, stats, dry_run):
        """Imajen /wp-content/uploads/: kopia ba media/wp/ (se iha --uploads), se lae uza link https uluk."""
        def repl(m):
            rel = m.group(1)
            # Foto download ona (download_wp_images) → uza fail lokál.
            if (Path(settings.MEDIA_ROOT) / "wp" / rel).is_file():
                stats["images_copied"] += 1
                return "/" + settings.MEDIA_URL.strip("/") + "/wp/" + rel
            if uploads:
                src = (uploads / rel).resolve()
                if uploads.resolve() in src.parents and src.is_file():
                    dest = Path(settings.MEDIA_ROOT) / "wp" / rel
                    if not dry_run:
                        dest.parent.mkdir(parents=True, exist_ok=True)
                        if not dest.exists():
                            shutil.copy2(src, dest)
                    stats["images_copied"] += 1
                    return "/" + settings.MEDIA_URL.strip("/") + "/wp/" + rel
            stats["images_remote"] += 1
            return f"https://redebarai.org/wp-content/uploads/{rel}"
        return UPLOAD_URL_RE.sub(repl, body)
