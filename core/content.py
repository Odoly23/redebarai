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
        "text": (
            "Organizasaun sosiedade sivíl ne'ebé iha direitu tomak atu vota no "
            "foti desizaun iha Asembleia, no selu kuota tinan-tinan."
        ),
    },
    {
        "title": "Membru Asosiadu",
        "icon": "bi-diagram-3",
        "text": (
            "Parseiru, doadór no rede apoiu ne'ebé servisu hamutuk ho Rede ba "
            "Rai maibé la iha direitu vota."
        ),
    },
    {
        "title": "Membru Individu",
        "icon": "bi-person-check",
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

MEMBER_ORGS_KNOWN = [
    "Asosiasaun HAK", "Belun", "FTM", "Fundasaun Haburas", "JSMP", "Jurista Advokasia",
    "KSI", "La'o Hamutuk", "Liberta", "MDI", "Oxfam", "Tahan", "Unaer",
]

EXTERNAL_LINKS = [
    ("Governu Timor-Leste", "https://timor-leste.gov.tl/"),
    ("Prezidénsia RDTL", "https://presidenciarepublica.tl/"),
    ("Jornal da República", "https://www.jornal.gov.tl/"),
    ("Fundasaun Haburas", "https://haburas.org/"),
]

# ---------------------------------------------------------------------------
# Konteúdu ezemplu: mosu de'it bainhira admin seidauk aumenta dadus loos.
# Imajen sira iha static/img/placeholder-*.svg — troka ho foto atividade.
# ---------------------------------------------------------------------------
FALLBACK_SLIDES = [
    {
        "title": "Rai mak moris. Rai mak dignidade.",
        "subtitle": "Dezde 2001, organizasaun sosiedade sivíl 24 hamutuk defende direitu povu ba rai no hela fatin.",
        "image": "img/placeholder-1.svg",
        "button_text": "Kona-ba Rede ba Rai",
        "button_url": "/kona-ba-ami/",
    },
    {
        "title": "Hakat hamutuk ho komunidade iha munisípiu 13",
        "subtitle": "Akompañamentu kazu, edukasaun legál no mobilizasaun komunidade husi suku to'o nasionál.",
        "image": "img/placeholder-2.svg",
        "button_text": "Haree galeria atividade",
        "button_url": "/galeria/",
    },
    {
        "title": "Lei no polítika rai ne'ebé proteje ema kiak",
        "subtitle": "Submisaun ba Parlamentu Nasionál no monitorizasaun ba Orsamentu Jerál Estadu.",
        "image": "img/placeholder-3.svg",
        "button_text": "Lee dokumentus",
        "button_url": "/dokumentus/",
    },
]

FALLBACK_ALBUMS = [
    {"title": "Edukasaun legál ho grupu feto", "category": "Edukasaun legál", "image": "img/placeholder-2.svg"},
    {"title": "Vizita ba komunidade afetadu", "category": "Akompañamentu kazu", "image": "img/placeholder-4.svg"},
    {"title": "Audiénsia ho Komisaun C", "category": "Advokasia & polítika", "image": "img/placeholder-3.svg"},
    {"title": "Enkontru anuál membru rede", "category": "Enkontru rede", "image": "img/placeholder-1.svg"},
]
