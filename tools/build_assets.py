#!/usr/bin/env python3
"""
Build asset frontend Rede ba Rai (performance / Lighthouse).

Rezultadu (commit iha git — servidór la presiza Node):
  static/css/app.min.css        Bootstrap (purge) + ikon (subset) + AOS + rbr-custom + rbr-v2, minifika
  static/vendor/*.js            bootstrap.bundle.min.js, aos.js
  static/fonts/*.woff2          Plus Jakarta Sans, Open Sans, bootstrap-icons — subset Latin / ikon uza de'it

Hala'o bainhira muda CSS, template (klase foun) ka ikon:
  pip install fonttools brotli
  npm i -g purgecss csso-cli        (ka: npx sei download)
  python tools/build_assets.py
"""

import json
import re
import shutil
import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
SRC = ROOT / "assets_src"
STATIC = ROOT / "static"
OUT_CSS = STATIC / "css" / "app.min.css"
FONTS = STATIC / "fonts"
VENDOR = STATIC / "vendor"

CONTENT_GLOBS = ["templates/**/*.html", "static/js/rbr-app.js", "core/**/*.py"]
# Klase Bootstrap ne'ebé JS tau (la iha template) — labele purge.
SAFELIST = [
    r"^show$", r"^showing$", r"^hiding$", r"^collapsing$", r"^fade$", r"^active$", r"^disabled$",
    r"^carousel", r"^modal", r"^offcanvas", r"^was-validated$", r"^is-", r"^(in)?valid-feedback$",
    r"^btn-close", r"^alert", r"^visually-hidden", r"^aos-", r"^js$", r"^no-js$", r"^aos-off$", r"^page-",
]
# Tetum / Portugés / Indonézia / Inglés: Latin-1 + pontuasaun
LATIN = "U+0020-007E,U+00A0-00FF,U+0131,U+0152-0153,U+02C6,U+02DA,U+02DC,U+2013-2014,U+2018-201E,U+2022,U+2026,U+20AC,U+2122,U+2192"


def run(cmd):
    print("$", " ".join(cmd))
    subprocess.run(cmd, check=True, cwd=ROOT)


def content_text():
    out = []
    for g in CONTENT_GLOBS:
        for p in ROOT.glob(g):
            out.append(p.read_text(encoding="utf-8", errors="ignore"))
    return "\n".join(out)


def used_icons(text):
    return sorted(set(re.findall(r"\bbi-[a-z0-9]+(?:-[a-z0-9]+)*", text)))


def subset_font(src, dest, unicodes):
    from fontTools import subset

    opts = subset.Options()
    opts.flavor = "woff2"
    opts.layout_features = ["*"]
    opts.name_IDs = ["*"]
    opts.notdef_outline = True
    font = subset.load_font(str(src), opts)
    sub = subset.Subsetter(opts)
    sub.populate(unicodes=subset.parse_unicodes(unicodes) if isinstance(unicodes, str) else unicodes)
    sub.subset(font)
    subset.save_font(font, str(dest), opts)
    print(f"  {dest.name}: {src.stat().st_size // 1024} KB → {dest.stat().st_size // 1024} KB")


def main():
    FONTS.mkdir(parents=True, exist_ok=True)
    VENDOR.mkdir(parents=True, exist_ok=True)
    text = content_text()

    # 1. Font tekstu (variable, Latin de'it)
    subset_font(SRC / "fonts/plus-jakarta-sans-latin-wght-normal.woff2", FONTS / "plus-jakarta-sans.woff2", LATIN)
    subset_font(SRC / "fonts/open-sans-latin-wght-normal.woff2", FONTS / "open-sans.woff2", LATIN)

    # 2. Ikon: font no CSS ho ikon ne'ebé uza de'it
    icons = used_icons(text)
    codes = json.loads((SRC / "bootstrap-icons/bootstrap-icons.json").read_text())
    missing = [i for i in icons if i[3:] not in codes]
    icons = [i for i in icons if i[3:] in codes]
    if missing:
        print("  ikon la hetan (ignora):", ", ".join(missing))
    subset_font(SRC / "bootstrap-icons/bootstrap-icons.woff2", FONTS / "bootstrap-icons.woff2",
                [codes[i[3:]] for i in icons])
    icon_css = (
        '@font-face{font-display:block;font-family:"bootstrap-icons";'
        'src:url("../fonts/bootstrap-icons.woff2") format("woff2")}'
        '.bi::before,[class^="bi-"]::before,[class*=" bi-"]::before{display:inline-block;'
        'font-family:bootstrap-icons!important;font-style:normal;font-weight:normal!important;'
        'font-variant:normal;text-transform:none;line-height:1;vertical-align:-.125em;'
        '-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale}'
        + "".join(f'.{i}::before{{content:"\\{codes[i[3:]]:x}"}}' for i in icons)
    )
    print(f"  ikon: {len(icons)}")

    # 3–4. CSS: bundle jerál (pájina hotu) + bundle uma pájina (ki'ik liu → render lalais)
    tmp = ROOT / "assets_src/.build"
    tmp.mkdir(exist_ok=True)
    bundles = {
        OUT_CSS: CONTENT_GLOBS,
        STATIC / "css" / "home.min.css": [
            "templates/base.html", "templates/home.html", "templates/partials/navbar.html",
            "templates/partials/footer.html", "templates/partials/bottom_bar.html",
            "templates/partials/case_modal.html", "templates/partials/dcard.html",
            "templates/partials/map_facade.html", "static/js/rbr-app.js", "core/forms.py", "core/content.py",
        ],
    }
    for out_css, globs in bundles.items():
        cfg = tmp / "purgecss.config.cjs"
        out_dir = tmp / out_css.stem
        out_dir.mkdir(exist_ok=True)
        cfg.write_text(
            "module.exports = {content: %s, css: ['assets_src/bootstrap/bootstrap.min.css', 'static/css/rbr-custom.css', "
            "'static/css/rbr-v2.css'], output: '%s/',"
            " safelist: {standard: [%s], greedy: [/carousel/, /modal/, /offcanvas/, /aos/]}, fontFace: false, keyframes: true, variables: false};"
            % (json.dumps(globs), out_dir.relative_to(ROOT).as_posix(), ", ".join("/" + s + "/" for s in SAFELIST))
        )
        run(["npx", "--yes", "purgecss@9", "--config", str(cfg)])
        bootstrap_css = (out_dir / "bootstrap.min.css").read_text(encoding="utf-8")
        parts = [
            "/*! Bootstrap v5.3.9 | MIT | getbootstrap.com */",
            re.sub(r"/\*!.*?\*/", "", bootstrap_css, flags=re.S),
            "/*! Bootstrap Icons v1.13.2 (subset) | MIT */",
            icon_css,
            (SRC / "aos/aos-mini.css").read_text(encoding="utf-8"),
            '@font-face{font-family:"Plus Jakarta Sans";font-style:normal;font-weight:200 800;font-display:swap;'
            'src:url("../fonts/plus-jakarta-sans.woff2") format("woff2")}',
            '@font-face{font-family:"Open Sans";font-style:normal;font-weight:300 800;font-display:swap;'
            'src:url("../fonts/open-sans.woff2") format("woff2")}',
            (out_dir / "rbr-custom.css").read_text(encoding="utf-8"),
            (out_dir / "rbr-v2.css").read_text(encoding="utf-8"),
        ]
        joined = out_dir / "app.css"
        joined.write_text("\n".join(parts), encoding="utf-8")
        run(["npx", "--yes", "csso-cli", str(joined), "--output", str(out_css), "--comments", "exclamation"])
        print(f"  {out_css.relative_to(ROOT)}: {out_css.stat().st_size // 1024} KB")

    # 5. JS vendor
    # Hasai referénsia sourcemap (fail .map la iha → collectstatic falla).
    for src, dest in ((SRC / "bootstrap/bootstrap.min.js", VENDOR / "bootstrap.min.js"),):
        js = re.sub(r"\n?//# sourceMappingURL=\S+\s*$", "\n", src.read_text(encoding="utf-8"))
        dest.write_text(js, encoding="utf-8")
    shutil.rmtree(tmp, ignore_errors=True)
    print("OK")


if __name__ == "__main__":
    sys.exit(main())
