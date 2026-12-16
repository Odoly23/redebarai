"""
Konteúdu estátiku Rede ba Rai (Tetum).

Dadus ne'ebé la muda beibeik — slogan, valor, programa, sekretariadu —
hela iha ne'e para template sira bele uza `{% for %}` no editór la presiza
loke HTML. Bainhira presiza edita husi admin, bele muda ba model.
"""

FOUNDED = "12 Marsu 2001"
FOUNDED_YEAR = 2001
MEMBER_ORGS = 24

SLOGANS = [
    "Rai mak moris",
    "Rai mak família",
    "Rai mak kultura",
    "Rai mak identidade",
    "Rai mak nasaun",
    "Rai mak dignidade",
]

# Munisípiu 13 ne'ebé reprezenta iha simbolu Rede ba Rai.
MUNICIPALITIES = [
    "Aileu", "Ainaru", "Baukau", "Bobonaru", "Kovalima", "Díli", "Ermera",
    "Lautein", "Likisá", "Manatutu", "Manufahi", "Oé-Kusi Ambenu", "Vikeke",
]

VALUES = [
    ("Igualidade", "Ema hotu, feto no mane, iha direitu hanesan ba rai."),
    ("Justisa sosiál no ekonómika", "Rai la'ós de'it ba sira ne'ebé iha kbiit no osan."),
    ("Solidariedade", "Ami la husik komunidade afetadu mesak."),
    ("Umanidade", "Ema-nia moris no dignidade mak uluk liu."),
    ("Kolektividade", "Desizaun foti hamutuk liuhusi rede."),
    ("Ekolojia justu no sustentavel", "Rai tenke moris ba jerasaun aban-bainrua."),
    ("Governasaun di'ak", "Instituisaun Estadu tenke serbí povu."),
    ("Transparénsia no akuntabilidade", "Ami fó konta ba membru no komunidade."),
    ("Preserva matenek lokál no tane a'as kultura Timor", "Lisan, uma lulik no rai kultura mak ita-nia hun."),
]

PROGRAMS = [
    {
        "id": "kazu",
        "short": "Akompañamentu kazu",
        "title": "Akompañamentu Kazu Rai no Hela Fatin",
        "coordinator": "Koordenadór Kazu",
        "coordinator_name": "Domingos de Andrade",
        "icon": "bi-house-exclamation",
        "summary": (
            "Akompaña komunidade ne'ebé hasoru despeju, disputa rai no "
            "projetu ne'ebé afeta sira-nia hela fatin — husi rejistu kazu, "
            "vizita ba fatin, to'o mediasaun no apoiu legál."
        ),
        "team": ["HAK", "Liberta", "Fundasaun Haburas", "Belun", "Unaer", "MDI", "KSI", "Tahan"],
    },
    {
        "id": "lei",
        "short": "Monitorizasaun lei",
        "title": "Monitorizasaun ba Lei no Polítika",
        "coordinator": "Koordenadór Legál",
        "coordinator_name": "Julio da Silva",
        "icon": "bi-bank",
        "summary": (
            "Analiza no monitoriza lei rai, polítika uma no orsamentu Estadu; "
            "prepara submisaun ba Parlamentu Nasionál no Governu atu lei sira "
            "proteje ema kiak no vulneravel."
        ),
        "team": ["La'o Hamutuk", "Ass. HAK", "KSI", "Unaer", "Jurista Advokasia", "Liberta", "JSMP", "Oxfam", "Tahan"],
    },
    {
        "id": "edukasaun",
        "short": "Edukasaun legál",
        "title": "Edukasaun Legál no Mobilizasaun Komunidade",
        "coordinator": "Koordenadór Nasionál RbR",
        "coordinator_name": "Hortencio Pedro Vieira",
        "icon": "bi-people",
        "summary": (
            "Halo edukasaun kona-ba direitu ba rai iha suku no aldeia, hametin "
            "grupu komunidade, no apoia feto atu hatene no defende sira-nia "
            "direitu ba rai."
        ),
        "team": ["KSI", "Unaer", "MDI", "FTM", "Fundasaun Haburas", "Ass. HAK", "Oxfam", "Tahan"],
    },
]

MEMBERSHIP = [
    {
        "title": "Membru Permanente",
        "icon": "bi-shield-check",
        "key": "permanente",
        "text": (
            "Organizasaun sosiedade sivíl ne'ebé iha direitu tomak atu vota no "
            "foti desizaun iha Asembleia, no selu kuota tinan-tinan."
        ),
    },
    {
        "title": "Membru Asosiadu",
        "icon": "bi-diagram-3",
        "key": "asosiadu",
        "text": (
            "Parseiru, doadór no rede apoiu ne'ebé servisu hamutuk ho Rede ba "
            "Rai maibé la iha direitu vota."
        ),
    },
    {
        "title": "Membru Individu",
        "icon": "bi-person-check",
        "key": "individu",
        "text": (
            "Peritu no ativista independente ne'ebé la reprezenta organizasaun "
            "membru ida ona, atu la iha duplikasaun."
        ),
    },
]

TAU_MATAN_DUTIES = [
    (
        "Integridade rede",
        "Haree katak sekretariadu no membru sira halo tuir Estatutu no "
        "prinsípiu Rede ba Rai.",
    ),
    (
        "Finansa",
        "Verifika relatóriu finanseiru no uza osan rede nian ho transparénsia.",
    ),
    (
        "Tranzisaun sekretariadu",
        "Akompaña prosesu muda koordenadór no ekipa sekretariadu atu servisu "
        "la para.",
    ),
]

SECRETARIAT = [
    {"name": "Hortencio Pedro Vieira", "role": "Koordenadór Nasionál", "role_en": "National Coordinator",
     "phone": "77811481", "email": "vieiraloivacho@gmail.com"},
    {"name": "Julio da Silva", "role": "Koordenadór Legál", "role_en": "Legal Coordinator",
     "phone": "", "email": ""},
    {"name": "Domingos de Andrade", "role": "Koordenadór Kazu", "role_en": "Case Coordinator",
     "phone": "77542969", "email": "ameuredebarai@gmail.com"},
    {"name": "Estalita Natalia Olo", "role": "Koordenadora Admin no Finansa", "role_en": "Coordinator of Admin & Finance",
     "phone": "", "email": ""},
    {"name": "Alvir Reynato B. de O.", "role": "Ofisiál Média", "role_en": "Media Officer",
     "phone": "77716158", "email": "Alvir.oliveira97@gmail.com"},
]

# Lista membru husi redebarai.org/about-us/membru-rede-ba-rai/ (Dezembru 2026).
MEMBER_ORGS_KNOWN = [
    "Asosiasaun HAK", "Belun", "AJAR", "Fokupers", "FONGTIL", "Rede Covalima", "Forum Tau Matan",
    "ACbit", "Hasatil", "Reinu Oecusse", "JSMP", "KSI", "La'o Hamutuk", "MDI", "Liberta",
    "Luta Hamutuk", "Mokatil", "RHTO", "Oxfam", "Permatil", "Rede Feto", "Fundasaun Mahein",
    "UNAER", "Jurista Advokasia", "CGT",
]

EXTERNAL_LINKS = [
    ("Governu Timor-Leste", "https://timor-leste.gov.tl/"),
    ("Prezidénsia RDTL", "https://presidenciarepublica.tl/"),
    ("Jornal da República", "https://www.jornal.gov.tl/"),
    ("Fundasaun Haburas", "https://haburas.org/"),
]

STATS = [
    {"value": 24, "suffix": "+", "label": "Organizasaun Membru", "key": "stat_members"},
    {"value": 13, "suffix": "", "label": "Munisípiu", "key": "stat_munis"},
    {"value": 180, "suffix": "+", "label": "Kazu Rai Dokumentadu", "key": "stat_cases"},
    {"value": 2001, "suffix": "", "label": "Tinan Hari'i", "key": "stat_year"},
]

# Área programa (kartaun ho foto iha uma pájina). (ikon, títulu, testu, kategoria atividade ba "Lee liu")
PROGRAM_AREAS = [
    {"icon": "bi-megaphone", "title": "Disemina Lei Rai iha Suku", "category": "treinamentu",
     "text": "Workshop, radiu no treinamentu mediasaun ne'ebé lori Lei N.º 13/2017 ba komunidade ne'ebé hetan impaktu boot liu."},
    {"icon": "bi-gender-female", "title": "Direitu Feto ba Rai", "category": "",
     "text": "Promove títulu hamutuk, direitu ba heransa no lideransa feto iha desizaun kona-ba rai."},
    {"icon": "bi-house-exclamation", "title": "Monitoriza Despeju", "category": "kazu",
     "text": "Dokumenta kazu, apoia família afetadu no ezije prosesu justu, konsulta no kompensasaun."},
    {"icon": "bi-map", "title": "Monitoriza Sistema Kadastru Nasionál", "category": "konsultasaun",
     "text": "Akompaña rejistu rai atu levantamentu kadastrál transparente, asesivel no la husik ema kiak."},
    {"icon": "bi-bar-chart-line", "title": "Peskiza no Polítika", "category": "advokasia",
     "text": "Estudu no info sheet ho evidénsia ba deputadu, média no parseiru sira."},
]

# Área fokus membru: xave → (xave i18n, etiketa Tetun, klase kór)
FOCUS_LABELS = {
    "kazu": ("focus_kazu", "Kazu", "is-earth"),
    "lei": ("focus_lei", "Lei & polítika", "is-green"),
    "edukasaun": ("focus_edu", "Edukasaun", "is-ochre"),
    "feto": ("focus_feto", "Feto", "is-rose"),
    "agrikultura": ("focus_agri", "Agrikultura", "is-brown"),
    "ambiente": ("focus_env", "Ambiente", "is-teal"),
}

# Lei Rai prinsipál ne'ebé Rede ba Rai monitoriza.
LAND_LAW = {
    "number": "Lei N.º 13/2017",
    "date": "5 Juñu 2017",
    "title_tet": "Rejime Espesiál ba Definisaun Titularidade Bein Imovel",
    "title_pt": "Regime Especial para a Definição da Titularidade dos Bens Imóveis",
    "url": "https://www.mj.gov.tl/jornal/public/docs/2017/traducao/TRADUSAUN_REJIME_ESPESIAL_BA_DEFINISAUN_TITULARIDADE_BEIN_IMOVEL_Lei_NO_13_2017_2.pdf",
}


def _mark(name):
    import re
    words = [w for w in re.split(r"[\s'’]+", name) if w]
    if len(words) > 1:
        return "".join(w[0] for w in words[:3]).upper()
    return name[:3].upper()


def known_members():
    """
    Lista membru ne'ebé ita hatene husi ekipa servisu (fallback bainhira
    seidauk iha Member iha admin). Fokus hetan husi ekipa programa.
    Munisípiu seidauk hatene — kompleta iha admin.
    """
    alias = {"HAK": "Asosiasaun HAK", "Ass. HAK": "Asosiasaun HAK", "Unaer": "UNAER", "FTM": "Forum Tau Matan"}
    focus = {}
    for p in PROGRAMS:
        for org in p["team"]:
            focus.setdefault(alias.get(org, org), set()).add(p["id"])
    return [
        {"name": name, "focus": sorted(focus.get(name, [])), "kind": "permanente",
         "mark": _mark(name), "municipality": "", "website": "", "logo": None}
        for name in MEMBER_ORGS_KNOWN
    ]


# ---------------------------------------------------------------------------
# Konteúdu EZEMPLU: mosu de'it bainhira admin seidauk aumenta dadus loos.
# Imajen sira iha static/img/placeholder-*.svg — troka ho foto atividade.
# ---------------------------------------------------------------------------
FALLBACK_SLIDES = [
    {"image": "img/placeholder-1.svg", "caption": "Komunidade no rai — Vikeke"},
    {"image": "img/placeholder-2.svg", "caption": "Edukasaun legál iha suku"},
    {"image": "img/placeholder-3.svg", "caption": "Advokasia iha Parlamentu Nasionál"},
]

FALLBACK_ACTIVITIES = [
    {
        "slug": "ezemplu-uma-quic",
        "title": "Advokasia ho komunidade afetadu iha Suku Uma-Quic",
        "date": "14/10/2026",
        "municipality": "Vikeke",
        "suku": "Suku Uma-Quic",
        "category": "Advokasia",
        "implementers": ["Ass. HAK", "KSI"],
        "findings": (
            "Família sira hato'o preokupasaun kona-ba rai agríkola ne'ebé afetadu husi projetu. "
            "Ekipa rejista kazu no prepara karta ba instituisaun relevante."
        ),
        "photos": [
            ("img/placeholder-1.svg", "Enkontru ho xefe suku no lia-na'in"),
            ("img/placeholder-4.svg", "Komunidade hatudu rai to'os afetadu"),
            ("img/placeholder-2.svg", "Rejistu kazu ho família sira"),
            ("img/placeholder-5.svg", "Diskusaun grupu feto"),
            ("img/placeholder-3.svg", "Prepara karta advokasia"),
        ],
    },
    {
        "slug": "ezemplu-lissadila",
        "title": "Konsultasaun públiku kona-ba Lei Rai iha Lissadila",
        "date": "02/09/2026",
        "municipality": "Likisá",
        "suku": "Lissadila",
        "category": "Konsultasaun Públiku",
        "implementers": ["MDI", "Fundasaun Haburas"],
        "findings": (
            "Partisipante barak seidauk hatene prosesu rejistu rai tuir Lei N.º 13/2017. "
            "Komunidade husu sesaun edukasaun legál tan."
        ),
        "photos": [
            ("img/placeholder-6.svg", "Sesaun konsultasaun iha sentru komunidade"),
            ("img/placeholder-2.svg", "Esplika prosesu rejistu rai"),
            ("img/placeholder-7.svg", "Pergunta husi partisipante"),
            ("img/placeholder-1.svg", "Mapa partisipativu"),
            ("img/placeholder-8.svg", "Foto hamutuk ho komunidade"),
        ],
    },
]

FALLBACK_DOCUMENTS = [
    {"title": "Submisaun ba Komisaun C Parlamentu Nasionál kona-ba OJE", "category": "submisaun",
     "category_label": "Submisaun Komisaun C / OJE", "languages": ["TET"],
     "summary": "Rekomendasaun Rede ba Rai atu orsamentu Estadu proteje komunidade afetadu husi despeju."},
    {"title": "Relatóriu paralelu ba UN CEDAW: direitu feto ba rai", "category": "cedaw",
     "category_label": "Relatóriu UN CEDAW", "languages": ["EN", "PT"],
     "summary": "Situasaun feto-nia asesu ba rai no hela fatin iha Timor-Leste."},
    {"title": "Info sheet peskiza: rejistu rai iha área rurál", "category": "peskiza",
     "category_label": "Info Sheet Peskiza", "languages": ["TET", "EN"],
     "summary": "Rezumu badak rezultadu peskiza ba komunidade no desizór polítika."},
]
