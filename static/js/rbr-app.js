/*!
 * Rede ba Rai — rbr-app.js
 * Vanilla JavaScript (la presiza jQuery). Presiza Bootstrap 5.3.9 bundle; AOS 2.3.1 opsionál.
 *
 *  1. I18N: lian 4 (TET default | ID | PT | EN) ho data-i18n + localStorage, la presiza reload.
 *     Testu Tetum mai husi HTML (servidór), entaun template sira prontu ba {% trans %} Django.
 *  2. AOS init + fallback        6. Diretóriu membru (filtru fokus + munisípiu)
 *  3. Progress scroll + menu     7. Filtru publikasaun
 *  4. Count-up estatístika       8. Lightbox atividade (Modal + Carousel, swipe, 1 / 5)
 *  5. Simbolu interativu         9. Fahe / kopia link, Facebook embed, mapa (karrega bainhira klik)
 */
(function () {
  "use strict";

  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var reduceMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  /* ── 1. I18N ─────────────────────────────────────────────────────────── */
  var DICT = {
    id: {
      skip: "Langsung ke konten utama",
      topbar_since: "Berdiri sejak 12 Maret 2001 • 24 Organisasi Anggota",
      nav_home: "Beranda", nav_about: "Tentang Kami", nav_programs: "Program", nav_members: "Anggota",
      nav_activities: "Kegiatan", nav_publications: "Publikasi", nav_secretariat: "Sekretariat",
      nav_news: "Berita", nav_partners: "Mitra & Donor",
      cta_case: "Laporkan Kasus", cta_about: "Kenali kami lebih jauh",
      hero_eyebrow: "Visi Rede ba Rai",
      vision: "Rakyat Timor-Leste yang terus hidup dengan hak dan akses atas tanah dan tempat tinggal yang adil dan berkelanjutan.",
      hero_lead: "Koalisi masyarakat sipil yang sejak 12 Maret 2001 berjalan bersama komunitas di 13 munisípiu untuk membela hak atas tanah dan tempat tinggal.",
      stat_members: "Organisasi Anggota", stat_munis: "Munisípiu", stat_cases: "Kasus Tanah Terdokumentasi", stat_year: "Tahun Berdiri (12 Maret 2001)",
      about_title: "Tentang Rede ba Rai",
      about_lede: "Rede ba Rai lahir pada 12 Maret 2001, ketika organisasi masyarakat sipil memutuskan bekerja bersama karena banyaknya kasus tanah dan penggusuran di negara yang baru merdeka ini.",
      sym_all: "Simbol utuh", sym_ring: "13 sosok", sym_gender: "7 Perempuan • 6 Laki-laki",
      sym_all_t: "Satu simbol, satu cerita",
      sym_all_p: "Ai-to'os di tengah dikelilingi 13 sosok yang bergandengan tangan. Pilih satu bagian untuk membaca maknanya.",
      sym_tree_t: "Ai-to'os: identitas yang terikat pada tanah",
      sym_tree_p: "Identitas nasional dan budaya Timor terikat erat pada tanah. Kita tak bisa hidup tanpa akar di tanah.",
      sym_ring_t: "13 sosok: 13 munisípiu",
      sym_ring_p: "Tiga belas sosok bergandengan tangan mewakili 13 munisípiu Timor-Leste: solidaritas jaringan dari Oe-Cusse hingga Lautém.",
      sym_gender_t: "7 perempuan, 6 laki-laki: kesetaraan",
      sym_gender_p: "Tujuh perempuan dan enam laki-laki menunjukkan prinsip kesetaraan gender. Hak perempuan atas tanah adalah inti kerja kami.",
      vision_label: "Visi", mission_label: "Misi",
      mission: "Memperkuat komunitas, terutama warga miskin dan rentan, agar dapat mengakses dan membela hak mereka atas tanah dan tempat tinggal melalui pendampingan kasus, pemantauan hukum dan kebijakan, serta pendidikan hukum.",
      values_title: "9 nilai yang menuntun kami",
      value1: "Kesetaraan", value1_t: "Semua orang, perempuan dan laki-laki, punya hak yang sama atas tanah.",
      value2: "Keadilan sosial dan ekonomi", value2_t: "Tanah bukan hanya milik mereka yang berkuasa dan berduit.",
      value3: "Solidaritas", value3_t: "Kami tidak membiarkan komunitas terdampak berjuang sendiri.",
      value4: "Kemanusiaan", value4_t: "Kehidupan dan martabat manusia yang utama.",
      value5: "Kolektivitas", value5_t: "Keputusan diambil bersama melalui jaringan.",
      value6: "Ekologi yang adil dan berkelanjutan", value6_t: "Tanah harus tetap hidup untuk generasi mendatang.",
      value7: "Tata kelola yang baik", value7_t: "Lembaga negara harus melayani rakyat.",
      value8: "Transparansi dan akuntabilitas", value8_t: "Kami bertanggung jawab kepada anggota dan komunitas.",
      value9: "Menjaga kearifan lokal dan menjunjung budaya Timor", value9_t: "Adat, uma lulik dan tanah budaya adalah akar kita.",
      prog_title: "Program prioritas",
      prog_lede: "Tiga tim kerja, masing-masing dipimpin koordinator sekretariat bersama organisasi anggota yang bekerja di lapangan.",
      prog_kazu: "Pendampingan Kasus Tanah dan Tempat Tinggal",
      prog_kazu_s: "Mendampingi komunitas yang menghadapi penggusuran, sengketa tanah dan proyek yang mengancam tempat tinggal mereka, dari pencatatan kasus, kunjungan lapangan, hingga mediasi dan bantuan hukum.",
      prog_lei: "Pemantauan Hukum dan Kebijakan",
      prog_lei_s: "Menganalisis dan memantau hukum pertanahan, kebijakan perumahan dan anggaran negara; menyiapkan submisi ke Parlamen Nasional dan Pemerintah agar hukum melindungi warga miskin dan rentan.",
      prog_edukasaun: "Pendidikan Hukum dan Mobilisasi Komunitas",
      prog_edukasaun_s: "Memberikan pendidikan hak atas tanah di suku dan aldeia, memperkuat kelompok komunitas, dan mendukung perempuan untuk memahami serta membela hak mereka atas tanah.",
      coordinator: "Koordinator",
      mem_title: "Direktori anggota dan tata kelola",
      mem_lede: "Jaringan ini terdiri dari 24 organisasi anggota dan anggota individu. Saring menurut fokus kerja atau munisípiu.",
      all: "Semua", all_munis: "Semua munisípiu", municipality: "Munisípiu",
      focus_kazu: "Kasus", focus_lei: "Hukum & kebijakan", focus_edu: "Pendidikan",
      members_shown: "anggota", dir_empty: "Tidak ada anggota yang sesuai filter ini.",
      kind_permanente: "Anggota Tetap",
      kind_permanente_t: "Organisasi masyarakat sipil dengan hak penuh untuk memilih dan mengambil keputusan di Majelis, serta membayar iuran (kuota) tahunan.",
      kind_asosiadu: "Anggota Asosiasi",
      kind_asosiadu_t: "Mitra, donor dan jaringan pendukung yang bekerja bersama Rede ba Rai tanpa hak suara.",
      kind_individu: "Anggota Individu",
      kind_individu_t: "Pakar dan aktivis independen yang belum diwakili organisasi anggota, untuk menghindari duplikasi.",
      kuota_title: "Sistem kuota (iuran anggota)",
      kuota_text: "Anggota Tetap membayar kuota setiap tahun. Kuota ini mendukung operasional sekretariat, memperkuat kemandirian jaringan, dan menunjukkan komitmen anggota pada misi Rede ba Rai.",
      taumatan_p: "Organ pengawas independen yang tidak bergantung pada sekretariat. Ekipa Tau Matan memastikan jaringan berjalan sesuai prinsipnya, agar anggota dan komunitas dapat mempercayai kami.",
      tm1: "Integritas jaringan", tm1_t: "Memastikan sekretariat dan anggota mematuhi Statuta dan prinsip Rede ba Rai.",
      tm2: "Keuangan", tm2_t: "Memeriksa laporan keuangan dan penggunaan dana jaringan secara transparan.",
      tm3: "Transisi sekretariat", tm3_t: "Mendampingi pergantian koordinator dan tim sekretariat agar kerja tidak terhenti.",
      act_title: "Kegiatan & dokumentasi lapangan",
      act_lede: "Satu kegiatan, lima foto: lihat apa yang kami kerjakan bersama komunitas dan temuan kami di lapangan.",
      act_all: "Semua kegiatan", act_empty: "Belum ada kegiatan dalam kategori ini.",
      photos: "Foto", sample: "Contoh",
      act_implementers: "Organisasi pelaksana", act_findings: "Temuan lapangan",
      share: "Bagikan:", copy_link: "Salin tautan",
      social_title: "Ikuti dan hubungi kami",
      social_p: "Kabar dari lapangan, video advokasi dan foto kegiatan.",
      hotline: "WhatsApp hotline sekretariat",
      fb_p: "Feed Facebook tidak dimuat otomatis agar menghemat kuota internet Anda.",
      fb_load: "Tampilkan feed", fb_open: "Buka di Facebook", fb_soon: "Halaman Facebook akan ditautkan di sini.",
      pub_title: "Pustaka publikasi",
      pub_lede: "Submisi, laporan dan info sheet riset. Unduh PDF; bahasa dokumen ditandai TET, PT atau EN.",
      pub_all: "Semua publikasi", soon: "Segera terbit", download: "Unduh PDF",
      doc_empty: "Belum ada publikasi dalam kategori ini.",
      law_p: "Undang-undang ini menetapkan siapa pemilik tanah melalui survei kadaster, mengakui dan memberikan hak milik dalam kasus yang disengketakan maupun tidak, serta mengatur kompensasi bila terjadi hak ganda.",
      law_p2: "Rede ba Rai memantau pelaksanaannya untuk melindungi warga miskin, perempuan, dan komunitas yang tinggal di tanah adat.",
      law_read: "Baca undang-undang (Tetum, PDF)",
      sek_title: "Sekretariat & pusat pengaduan kasus",
      sek_lede: "Tim kecil yang mengoordinasikan jaringan setiap hari dan menerima pengaduan kasus tanah dari komunitas.",
      desk_title: "Punya masalah tanah atau tempat tinggal?",
      desk_p: "Laporkan kasus lewat formulir, WhatsApp, atau datang langsung ke sekretariat. Tim Kasus akan mendampingi Anda.",
      map_load: "Tampilkan peta",
      footer_about: "Koalisi masyarakat sipil untuk hak atas tanah dan tempat tinggal di Timor-Leste. Berdiri 12 Maret 2001.",
      footer_network: "Jaringan", footer_inst: "Lembaga", back_top: "Kembali ke atas",
      bb_home: "Beranda", bb_activities: "Kegiatan", bb_publications: "Publikasi",
      case_title: "Laporkan kasus tanah atau tempat tinggal",
      case_intro: "Tim Kasus akan membaca dan menghubungi Anda kembali. Informasi ini rahasia.",
      case_f_name: "Nama Anda (boleh dikosongkan)", case_f_phone: "Telepon / WhatsApp", case_f_municipality: "Munisípiu",
      case_f_suku: "Suku / aldeia", case_f_case_type: "Jenis kasus", case_f_description: "Ceritakan singkat kasusnya",
      case_f_consent: "Saya setuju dihubungi Tim Kasus Rede ba Rai tentang kasus ini.",
      case_direct: "Ingin bicara langsung? WhatsApp Tim Kasus:",
      cancel: "Batal", case_submit: "Kirim kasus",
      more_photos: "Foto lainnya", more_acts: "Kegiatan lainnya",
      read_more: "Baca selengkapnya", js_copied: "Tautan disalin", js_copy_fail: "Salin tautan gagal"
    },
    pt: {
      skip: "Ir para o conteúdo principal",
      topbar_since: "Fundada a 12 de março de 2001 • 24 Organizações Membro",
      nav_home: "Início", nav_about: "Sobre Nós", nav_programs: "Programas", nav_members: "Membros",
      nav_activities: "Atividades", nav_publications: "Publicações", nav_secretariat: "Secretariado",
      nav_news: "Notícias", nav_partners: "Parceiros & Doadores",
      cta_case: "Denunciar Caso", cta_about: "Conheça-nos melhor",
      hero_eyebrow: "Visão da Rede ba Rai",
      vision: "Um povo timorense que continue a viver com direito e acesso à terra e à habitação de forma justa e sustentável.",
      hero_lead: "Coligação da sociedade civil que, desde 12 de março de 2001, caminha com as comunidades dos 13 municípios na defesa do direito à terra e à habitação.",
      stat_members: "Organizações Membro", stat_munis: "Municípios", stat_cases: "Casos de Terra Documentados", stat_year: "Ano de Fundação (12 de março de 2001)",
      about_title: "Sobre a Rede ba Rai",
      about_lede: "A Rede ba Rai nasceu a 12 de março de 2001, quando organizações da sociedade civil decidiram trabalhar em conjunto perante os muitos casos de terra e despejos no novo país.",
      sym_all: "Símbolo completo", sym_ring: "13 figuras", sym_gender: "7 Mulheres • 6 Homens",
      sym_all_t: "Um símbolo, uma história",
      sym_all_p: "O ai-to'os ao centro, rodeado por 13 figuras de mãos dadas. Escolha uma parte para ler o seu significado.",
      sym_tree_t: "Ai-to'os: identidade ligada à terra",
      sym_tree_p: "A identidade nacional e a cultura timorense estão firmemente ligadas à terra. Não podemos viver sem raízes na terra.",
      sym_ring_t: "13 figuras: 13 municípios",
      sym_ring_p: "Treze figuras de mãos dadas representam os 13 municípios de Timor-Leste: solidariedade da rede de Oe-Cusse a Lautém.",
      sym_gender_t: "7 mulheres, 6 homens: igualdade",
      sym_gender_p: "Sete mulheres e seis homens exprimem o princípio da igualdade de género. O direito das mulheres à terra está no centro do nosso trabalho.",
      vision_label: "Visão", mission_label: "Missão",
      mission: "Fortalecer as comunidades, sobretudo as pessoas pobres e vulneráveis, para acederem e defenderem o seu direito à terra e à habitação, através do acompanhamento de casos, da monitorização legislativa e política e da educação jurídica.",
      values_title: "9 valores que nos orientam",
      value1: "Igualdade", value1_t: "Todas as pessoas, mulheres e homens, têm o mesmo direito à terra.",
      value2: "Justiça social e económica", value2_t: "A terra não é só para quem tem poder e dinheiro.",
      value3: "Solidariedade", value3_t: "Não deixamos sozinhas as comunidades afetadas.",
      value4: "Humanidade", value4_t: "A vida e a dignidade humana vêm primeiro.",
      value5: "Coletividade", value5_t: "As decisões são tomadas em conjunto, em rede.",
      value6: "Ecologia justa e sustentável", value6_t: "A terra deve continuar viva para as gerações futuras.",
      value7: "Boa governação", value7_t: "As instituições do Estado devem servir o povo.",
      value8: "Transparência e prestação de contas", value8_t: "Prestamos contas aos membros e às comunidades.",
      value9: "Preservar o saber local e valorizar a cultura timorense", value9_t: "O lisan, as uma lulik e a terra cultural são a nossa raiz.",
      prog_title: "Programas prioritários",
      prog_lede: "Três equipas de trabalho, cada uma liderada por um coordenador do secretariado com organizações membro no terreno.",
      prog_kazu: "Acompanhamento de Casos de Terra e Habitação",
      prog_kazu_s: "Acompanhar comunidades que enfrentam despejos, disputas de terra e projetos que afetam a sua habitação: do registo do caso e visitas ao local até à mediação e apoio jurídico.",
      prog_lei: "Monitorização da Legislação e Políticas",
      prog_lei_s: "Analisar e monitorizar a lei de terras, a política de habitação e o Orçamento do Estado; preparar submissões ao Parlamento Nacional e ao Governo para que a lei proteja os mais pobres e vulneráveis.",
      prog_edukasaun: "Educação Jurídica e Mobilização Comunitária",
      prog_edukasaun_s: "Educação sobre o direito à terra nos sucos e aldeias, fortalecimento de grupos comunitários e apoio às mulheres para conhecerem e defenderem o seu direito à terra.",
      coordinator: "Coordenador",
      mem_title: "Diretório de membros e governação",
      mem_lede: "A rede é composta por 24 organizações membro e membros individuais. Filtre por área de trabalho ou município.",
      all: "Todos", all_munis: "Todos os municípios", municipality: "Município",
      focus_kazu: "Casos", focus_lei: "Lei & política", focus_edu: "Educação",
      members_shown: "membros", dir_empty: "Nenhum membro corresponde a este filtro.",
      kind_permanente: "Membro Permanente",
      kind_permanente_t: "Organização da sociedade civil com pleno direito de voto e decisão na Assembleia, que paga uma quota anual.",
      kind_asosiadu: "Membro Associado",
      kind_asosiadu_t: "Parceiros, doadores e redes de apoio que trabalham com a Rede ba Rai, sem direito de voto.",
      kind_individu: "Membro Individual",
      kind_individu_t: "Peritos e ativistas independentes não representados por uma organização membro, para evitar duplicação.",
      kuota_title: "Sistema de quotas (contribuição dos membros)",
      kuota_text: "Os Membros Permanentes pagam uma quota anual. A quota apoia o funcionamento do secretariado, reforça a independência da rede e mostra o compromisso dos membros com a missão da Rede ba Rai.",
      taumatan_p: "Órgão de fiscalização independente do secretariado. A Ekipa Tau Matan garante que a rede segue os seus princípios, para que membros e comunidades possam confiar em nós.",
      tm1: "Integridade da rede", tm1_t: "Verifica se o secretariado e os membros cumprem os Estatutos e os princípios da Rede ba Rai.",
      tm2: "Finanças", tm2_t: "Verifica os relatórios financeiros e o uso transparente dos fundos da rede.",
      tm3: "Transição do secretariado", tm3_t: "Acompanha a mudança de coordenadores e da equipa para que o trabalho não pare.",
      act_title: "Atividades & documentação de campo",
      act_lede: "Uma atividade, cinco fotografias: veja o que fazemos com as comunidades e o que encontramos no terreno.",
      act_all: "Todas as atividades", act_empty: "Ainda não há atividades nesta categoria.",
      photos: "Fotografias", sample: "Exemplo",
      act_implementers: "Organizações executoras", act_findings: "Resultados no terreno",
      share: "Partilhar:", copy_link: "Copiar ligação",
      social_title: "Siga-nos e fale connosco",
      social_p: "Notícias do terreno, vídeos de advocacia e fotografias das atividades.",
      hotline: "Linha WhatsApp do secretariado",
      fb_p: "O feed do Facebook não carrega automaticamente, para poupar os seus dados móveis.",
      fb_load: "Mostrar feed", fb_open: "Abrir no Facebook", fb_soon: "A página do Facebook será ligada aqui.",
      pub_title: "Biblioteca de publicações",
      pub_lede: "Submissões, relatórios e fichas de investigação. Descarregue o PDF; a língua do documento é indicada por TET, PT ou EN.",
      pub_all: "Todas as publicações", soon: "Brevemente", download: "Descarregar PDF",
      doc_empty: "Ainda não há publicações nesta categoria.",
      law_p: "Esta lei define quem é o proprietário da terra através do levantamento cadastral, reconhece e atribui direitos de propriedade em casos disputados e não disputados, e regula a compensação em casos de duplicidade de direitos.",
      law_p2: "A Rede ba Rai monitoriza a sua aplicação para proteger as pessoas pobres, as mulheres e as comunidades que vivem em terras tradicionais.",
      law_read: "Ler a lei (Tétum, PDF)",
      sek_title: "Secretariado & centro de denúncia de casos",
      sek_lede: "Uma pequena equipa que coordena a rede no dia a dia e recebe denúncias de casos de terra das comunidades.",
      desk_title: "Tem um problema de terra ou habitação?",
      desk_p: "Denuncie o caso pelo formulário, por WhatsApp ou venha diretamente ao secretariado. A Equipa de Casos irá acompanhá-lo.",
      map_load: "Mostrar mapa",
      footer_about: "Coligação da sociedade civil pelo direito à terra e à habitação em Timor-Leste. Fundada a 12 de março de 2001.",
      footer_network: "Rede", footer_inst: "Instituições", back_top: "Voltar ao topo",
      bb_home: "Início", bb_activities: "Atividades", bb_publications: "Publicações",
      case_title: "Denunciar um caso de terra ou habitação",
      case_intro: "A Equipa de Casos irá ler e contactá-lo. Esta informação é confidencial.",
      case_f_name: "O seu nome (opcional)", case_f_phone: "Telefone / WhatsApp", case_f_municipality: "Município",
      case_f_suku: "Suco / aldeia", case_f_case_type: "Tipo de caso", case_f_description: "Descreva brevemente o caso",
      case_f_consent: "Concordo em ser contactado pela Equipa de Casos da Rede ba Rai sobre este caso.",
      case_direct: "Prefere falar diretamente? WhatsApp da Equipa de Casos:",
      cancel: "Cancelar", case_submit: "Enviar caso",
      more_photos: "Mais fotografias", more_acts: "Outras atividades",
      read_more: "Ler mais", js_copied: "Ligação copiada", js_copy_fail: "Não foi possível copiar"
    },
    en: {
      skip: "Skip to main content",
      topbar_since: "Founded 12 March 2001 • 24 Member Organisations",
      nav_home: "Home", nav_about: "About Us", nav_programs: "Programmes", nav_members: "Members",
      nav_activities: "Activities", nav_publications: "Publications", nav_secretariat: "Secretariat",
      nav_news: "News", nav_partners: "Partners & Donors",
      cta_case: "Report a Case", cta_about: "Learn more about us",
      hero_eyebrow: "Rede ba Rai's vision",
      vision: "A Timorese people who continue to live with fair and sustainable rights and access to land and housing.",
      hero_lead: "A civil society coalition that, since 12 March 2001, has stood with communities across 13 municipalities to defend the right to land and housing.",
      stat_members: "Member Organisations", stat_munis: "Municipalities", stat_cases: "Land Cases Documented", stat_year: "Year Founded (12 March 2001)",
      about_title: "About Rede ba Rai",
      about_lede: "Rede ba Rai was born on 12 March 2001, when civil society organisations decided to work together in the face of widespread land disputes and evictions in the new nation.",
      sym_all: "Full symbol", sym_ring: "13 figures", sym_gender: "7 Women • 6 Men",
      sym_all_t: "One symbol, one story",
      sym_all_p: "The ai-to'os at the centre, surrounded by 13 figures holding hands. Choose a part to read its meaning.",
      sym_tree_t: "Ai-to'os: identity bound to the land",
      sym_tree_p: "National identity and Timorese culture are firmly bound to the land. We cannot live without roots in the land.",
      sym_ring_t: "13 figures: 13 municipalities",
      sym_ring_p: "Thirteen figures holding hands represent Timor-Leste's 13 municipalities: network solidarity from Oecusse to Lautém.",
      sym_gender_t: "7 women, 6 men: equality",
      sym_gender_p: "Seven women and six men express the principle of gender equality. Women's right to land is central to our work.",
      vision_label: "Vision", mission_label: "Mission",
      mission: "To strengthen communities, especially poor and vulnerable people, to access and defend their right to land and housing through case accompaniment, law and policy monitoring, and legal education.",
      values_title: "9 values that guide us",
      value1: "Equality", value1_t: "Everyone, women and men, has the same right to land.",
      value2: "Social and economic justice", value2_t: "Land is not only for those with power and money.",
      value3: "Solidarity", value3_t: "We never leave affected communities to struggle alone.",
      value4: "Humanity", value4_t: "Human life and dignity come first.",
      value5: "Collectivity", value5_t: "Decisions are made together, as a network.",
      value6: "Just and sustainable ecology", value6_t: "The land must stay alive for future generations.",
      value7: "Good governance", value7_t: "State institutions must serve the people.",
      value8: "Transparency and accountability", value8_t: "We are accountable to our members and communities.",
      value9: "Preserving local wisdom and honouring Timorese culture", value9_t: "Customary law, sacred houses and cultural land are our roots.",
      prog_title: "Priority programmes",
      prog_lede: "Three working teams, each led by a secretariat coordinator together with member organisations in the field.",
      prog_kazu: "Land and Housing Case Accompaniment",
      prog_kazu_s: "Accompanying communities facing eviction, land disputes and projects that threaten their homes, from case registration and site visits to mediation and legal support.",
      prog_lei: "Law and Policy Monitoring",
      prog_lei_s: "Analysing and monitoring land law, housing policy and the State Budget; preparing submissions to the National Parliament and Government so that the law protects poor and vulnerable people.",
      prog_edukasaun: "Legal Education and Community Mobilisation",
      prog_edukasaun_s: "Land rights education in sucos and aldeias, strengthening community groups, and supporting women to know and defend their right to land.",
      coordinator: "Coordinator",
      mem_title: "Member directory and governance",
      mem_lede: "The network is made up of 24 member organisations and individual members. Filter by area of work or municipality.",
      all: "All", all_munis: "All municipalities", municipality: "Municipality",
      focus_kazu: "Cases", focus_lei: "Law & policy", focus_edu: "Education",
      members_shown: "members", dir_empty: "No members match this filter.",
      kind_permanente: "Permanent Member",
      kind_permanente_t: "Civil society organisations with full voting and decision-making rights in the Assembly, who pay an annual quota.",
      kind_asosiadu: "Associate Member",
      kind_asosiadu_t: "Partners, donors and support networks that work with Rede ba Rai without voting rights.",
      kind_individu: "Individual Member",
      kind_individu_t: "Independent experts and activists not already represented by a member organisation, to avoid duplication.",
      kuota_title: "Quota system (member contributions)",
      kuota_text: "Permanent Members pay an annual quota. It supports the secretariat's operations, strengthens the network's independence, and shows members' commitment to Rede ba Rai's mission.",
      taumatan_p: "An independent oversight body that does not depend on the secretariat. Ekipa Tau Matan makes sure the network follows its principles, so members and communities can trust us.",
      tm1: "Network integrity", tm1_t: "Checks that the secretariat and members follow the Statutes and principles of Rede ba Rai.",
      tm2: "Finance", tm2_t: "Reviews financial reports and the transparent use of network funds.",
      tm3: "Secretariat transition", tm3_t: "Oversees changes of coordinators and secretariat staff so work never stops.",
      act_title: "Activities & field documentation",
      act_lede: "One activity, five photos: see what we do with communities and what we find in the field.",
      act_all: "All activities", act_empty: "No activities in this category yet.",
      photos: "Photos", sample: "Example",
      act_implementers: "Implementing organisations", act_findings: "Field findings",
      share: "Share:", copy_link: "Copy link",
      social_title: "Follow and talk to us",
      social_p: "Updates from the field, advocacy videos and activity photos.",
      hotline: "Secretariat WhatsApp hotline",
      fb_p: "The Facebook feed does not load automatically, to save your mobile data.",
      fb_load: "Show feed", fb_open: "Open on Facebook", fb_soon: "Our Facebook Page will be linked here.",
      pub_title: "Publications library",
      pub_lede: "Submissions, reports and research info sheets. Download the PDF; document language is marked TET, PT or EN.",
      pub_all: "All publications", soon: "Coming soon", download: "Download PDF",
      doc_empty: "No publications in this category yet.",
      law_p: "This law determines who owns land through cadastral surveying, recognises and grants property rights in both disputed and undisputed cases, and regulates compensation where rights overlap.",
      law_p2: "Rede ba Rai monitors its implementation to protect poor people, women and communities living on customary land.",
      law_read: "Read the law (Tetum, PDF)",
      sek_title: "Secretariat & case reporting centre",
      sek_lede: "A small team that coordinates the network day to day and receives land case reports from communities.",
      desk_title: "Facing a land or housing problem?",
      desk_p: "Report your case through the form, on WhatsApp, or visit the secretariat. The Case Team will accompany you.",
      map_load: "Show map",
      footer_about: "Civil society coalition for land and housing rights in Timor-Leste. Founded 12 March 2001.",
      footer_network: "Network", footer_inst: "Institutions", back_top: "Back to top",
      bb_home: "Home", bb_activities: "Activities", bb_publications: "Publications",
      case_title: "Report a land or housing case",
      case_intro: "The Case Team will read your report and contact you. This information is confidential.",
      case_f_name: "Your name (optional)", case_f_phone: "Phone / WhatsApp", case_f_municipality: "Municipality",
      case_f_suku: "Suco / aldeia", case_f_case_type: "Type of case", case_f_description: "Briefly describe the case",
      case_f_consent: "I agree to be contacted by Rede ba Rai's Case Team about this case.",
      case_direct: "Prefer to talk directly? WhatsApp the Case Team:",
      cancel: "Cancel", case_submit: "Send case",
      more_photos: "More photos", more_acts: "More activities",
      read_more: "Read more", js_copied: "Link copied", js_copy_fail: "Could not copy the link"
    }
  };

  /* Kamus v2 (tema WordPress tuir referénsia) */
  var V2 = {
    id: {
      show_all_members: "Lihat semua anggota", show_more_news: "Lihat berita lainnya", show_more_docs: "Lihat publikasi lainnya", show_less: "Tampilkan lebih sedikit", e404_title: "Halaman ini tidak ditemukan", e404_p: "Halaman ini sudah dipindah atau tidak ada. Mulai lagi dari beranda atau cari berita.", e404_home: "Kembali ke beranda", news_none: "Belum ada berita. Sekretariat akan menerbitkan kegiatan baru di sini.", act_see_news: "Lihat berita dari lapangan", show_map: "Tampilkan peta", map_note: "Peta Google dimuat setelah Anda klik.", members_note: "Daftar sebagian. Sekretariat akan melengkapi direktori 24 anggota.", all_activities: "Semua kegiatan", all_docs: "Semua publikasi", all_partners: "Lihat semua mitra", hero_badge: "Jaringan nasional sejak 2001", hero_title: "Tanah yang aman, masa depan yang baik bagi Timor-Leste",
      cta_work: "Lihat kerja kami", cta_report: "Baca laporan terbaru", cta_join: "Bergabung", nav_contact: "Kontak", nav_home: "Beranda", bb_news: "Berita",
      about_badge: "Bekerja untuk keadilan tanah", about_eyebrow: "Tentang kami", about_title: "Satu suara nasional untuk keadilan tanah",
      about_p1: "Rede ba Rai didirikan pada 12 Maret 2001 oleh organisasi masyarakat sipil yang melihat kisah yang sama terulang di seluruh negeri: keluarga tanpa sertifikat yang aman, komunitas yang digusur tanpa kompensasi adil, dan perempuan yang tidak dilibatkan dalam keputusan tentang tanah.",
      about_p2: "Kini 24 organisasi anggota bekerja bersama dalam pendampingan kasus, pemantauan hukum dan kebijakan, serta pendidikan hukum, untuk berbicara dengan satu suara kepada Pemerintah, Parlemen Nasional dan mitra pembangunan.",
      pillars_title: "Tiga pilar", stat_year: "Tahun berdiri",
      prog_eyebrow: "Kerja kami", prog_title: "Program yang melindungi tanah dan rumah", prog_lede: "Dari pertemuan di suku hingga debat kebijakan nasional, program kami menghubungkan suara komunitas dengan para pengambil keputusan.",
      area1: "Sosialisasi Undang-Undang Tanah di Suku", area1_t: "Lokakarya, radio dan pelatihan mediasi yang membawa UU No. 13/2017 kepada komunitas yang paling terdampak.",
      area2: "Hak Perempuan atas Tanah", area2_t: "Mendorong sertifikat bersama, hak waris dan kepemimpinan perempuan dalam keputusan tentang tanah.",
      area3: "Pemantauan Penggusuran", area3_t: "Mendokumentasikan kasus, mendampingi keluarga terdampak dan menuntut proses yang adil, konsultasi dan kompensasi.",
      area4: "Pemantauan Sistem Kadaster Nasional", area4_t: "Mengawal pendaftaran tanah agar survei kadaster transparan, mudah diakses dan tidak meninggalkan warga miskin.",
      area5: "Riset dan Kebijakan", area5_t: "Kajian dan lembar info berbasis bukti untuk anggota parlemen, media dan mitra.",
      learn_more: "Selengkapnya", join_title: "Bergabunglah dalam gerakan keadilan tanah", join_p: "Komunitas, LSM, donor atau relawan — kami ingin mendengar dari Anda.",
      mem_eyebrow: "Anggota kami", mem_title: "24 organisasi, satu jaringan", mem_lede: "Saring organisasi anggota menurut munisípiu dan bidang fokus.",
      focus_area: "Bidang fokus", showing: "Menampilkan", focus_feto: "Perempuan", focus_agri: "Pertanian", focus_env: "Lingkungan",
      news_eyebrow: "Berita & kabar terbaru", news_title: "Kabar dari lapangan", news_lede: "Lokakarya, siaran pers dan advokasi dari jaringan kami.",
      search_news: "Cari berita", search_news_ph: "Cari berita…", all_cats: "Semua kategori", news_empty: "Tidak ada berita yang cocok.", archive: "Lihat arsip lengkap",
      pub_eyebrow: "Sumber & publikasi", pub_title: "Unduh laporan dan panduan", pub_lede: "Materi gratis untuk komunitas, pengacara, jurnalis dan pembuat kebijakan.",
      all_types: "Semua jenis", doc_law: "Ringkasan hukum", request_email: "Minta lewat email",
      partners_eyebrow: "Mitra & donor", partners_title: "Bersama mereka yang mendukung kami", partners_lede: "Donor, mitra pelaksana dan jaringan yang memungkinkan kerja kami.",
      donors: "Donor", partners: "Mitra", networks: "Jaringan", become_partner: "Jadi mitra atau donor",
      impact_eyebrow: "Kisah dampak", read_story: "Baca kisah lengkap", sek_eyebrow: "Tim", sek_title: "Sekretariat Rede ba Rai",
      contact_eyebrow: "Kontak & keterlibatan", contact_title: "Bergabunglah dalam gerakan keadilan tanah",
      f_name: "Nama", f_org: "Organisasi", f_msg: "Pesan", send_msg: "Kirim pesan", address: "Alamat", open_maps: "Buka di Google Maps",
      hours: "Jam kerja", follow: "Ikuti kami", newsletter: "Buletin", newsletter_p: "Terima berita dan publikasi terbaru di email Anda.", subscribe: "Berlangganan",
      quick_links: "Tautan cepat", footer_about: "Jaringan advokasi nasional dari 24 organisasi masyarakat sipil untuk hak atas tanah, hak atas tempat tinggal dan keadilan sosial di Timor-Leste, sejak 12 Maret 2001.", rights: "Hak cipta dilindungi."
    },
    pt: {
      show_all_members: "Ver todos os membros", show_more_news: "Ver mais notícias", show_more_docs: "Ver mais publicações", show_less: "Mostrar menos", e404_title: "Não encontrámos esta página", e404_p: "A página mudou ou não existe. Volte ao início ou procure nas notícias.", e404_home: "Voltar ao início", news_none: "Ainda não há notícias. O secretariado vai publicar novas atividades aqui.", act_see_news: "Ver notícias do terreno", show_map: "Mostrar mapa", map_note: "O mapa do Google só carrega quando clicar.", members_note: "Lista parcial. O secretariado vai completar o diretório dos 24 membros.", all_activities: "Todas as atividades", all_docs: "Todas as publicações", all_partners: "Ver todos os parceiros", hero_badge: "Rede nacional desde 2001", hero_title: "Terra segura, um futuro melhor para Timor-Leste",
      cta_work: "Conheça o nosso trabalho", cta_report: "Ler o relatório mais recente", cta_join: "Junte-se a nós", nav_contact: "Contacto", nav_home: "Início", bb_news: "Notícias",
      about_badge: "A trabalhar pela justiça da terra", about_eyebrow: "Sobre nós", about_title: "Uma voz nacional pela justiça da terra",
      about_p1: "A Rede ba Rai foi fundada a 12 de março de 2001 por organizações da sociedade civil que viam a mesma história repetir-se em todo o país: famílias sem título seguro, comunidades despejadas sem compensação justa e mulheres excluídas das decisões sobre a terra.",
      about_p2: "Hoje, 24 organizações membro trabalham juntas no acompanhamento de casos, na monitorização da lei e das políticas e na educação jurídica, para falar a uma só voz com o Governo, o Parlamento Nacional e os parceiros de desenvolvimento.",
      pillars_title: "Três pilares", stat_year: "Ano de fundação",
      prog_eyebrow: "O nosso trabalho", prog_title: "Programas que protegem a terra e a habitação", prog_lede: "Das reuniões nos sucos aos debates políticos nacionais, os nossos programas ligam a voz das comunidades aos decisores.",
      area1: "Divulgação da Lei de Terras nos Sucos", area1_t: "Workshops, rádio e formação em mediação que levam a Lei n.º 13/2017 às comunidades mais afetadas.",
      area2: "Direito das Mulheres à Terra", area2_t: "Promover títulos conjuntos, direitos de herança e a liderança das mulheres nas decisões sobre a terra.",
      area3: "Monitorização de Despejos", area3_t: "Documentar casos, apoiar famílias afetadas e exigir processo justo, consulta e compensação.",
      area4: "Monitorização do Sistema Nacional de Cadastro", area4_t: "Acompanhar o registo de terras para que o levantamento cadastral seja transparente, acessível e não exclua os pobres.",
      area5: "Investigação e Políticas", area5_t: "Estudos e fichas informativas com evidências para deputados, comunicação social e parceiros.",
      learn_more: "Saber mais", join_title: "Junte-se ao movimento pela justiça da terra", join_p: "Comunidade, ONG, doador ou voluntário — queremos ouvi-lo.",
      mem_eyebrow: "Os nossos membros", mem_title: "24 organizações, uma rede", mem_lede: "Filtre as organizações membro por município e área de trabalho.",
      focus_area: "Área de trabalho", showing: "A mostrar", focus_feto: "Mulheres", focus_agri: "Agricultura", focus_env: "Ambiente",
      news_eyebrow: "Notícias & atualizações", news_title: "Do terreno", news_lede: "Workshops, comunicados de imprensa e advocacia da nossa rede.",
      search_news: "Pesquisar notícias", search_news_ph: "Pesquisar notícias…", all_cats: "Todas as categorias", news_empty: "Nenhuma notícia corresponde à pesquisa.", archive: "Ver arquivo completo",
      pub_eyebrow: "Recursos & publicações", pub_title: "Descarregue relatórios e guias", pub_lede: "Materiais gratuitos para comunidades, advogados, jornalistas e decisores.",
      all_types: "Todos os tipos", doc_law: "Resumo da lei", request_email: "Pedir por email",
      partners_eyebrow: "Parceiros & doadores", partners_title: "Com quem nos apoia", partners_lede: "Doadores, parceiros de implementação e redes que tornam o nosso trabalho possível.",
      donors: "Doadores", partners: "Parceiros", networks: "Redes", become_partner: "Torne-se parceiro ou doador",
      impact_eyebrow: "História de impacto", read_story: "Ler a história completa", sek_eyebrow: "Equipa", sek_title: "Secretariado da Rede ba Rai",
      contact_eyebrow: "Contacto & participação", contact_title: "Junte-se ao movimento pela justiça da terra",
      f_name: "Nome", f_org: "Organização", f_msg: "Mensagem", send_msg: "Enviar mensagem", address: "Morada", open_maps: "Abrir no Google Maps",
      hours: "Horário", follow: "Siga-nos", newsletter: "Newsletter", newsletter_p: "Receba notícias e publicações no seu email.", subscribe: "Subscrever",
      quick_links: "Ligações rápidas", footer_about: "Rede nacional de advocacia com 24 organizações da sociedade civil pelos direitos à terra e à habitação e pela justiça social em Timor-Leste, desde 12 de março de 2001.", rights: "Todos os direitos reservados."
    },
    en: {
      show_all_members: "See all members", show_more_news: "See more news", show_more_docs: "See more publications", show_less: "Show less", e404_title: "We couldn't find this page", e404_p: "This page has moved or no longer exists. Start again from the home page or browse the news.", e404_home: "Back to home", news_none: "No news yet. The secretariat will publish new activities here.", act_see_news: "See news from the field", show_map: "Show map", map_note: "The Google map loads only when you click.", members_note: "Partial list. The secretariat will complete the directory of all 24 members.", all_activities: "All activities", all_docs: "All publications", all_partners: "See all partners", hero_badge: "National network since 2001", hero_title: "Secure land, a brighter future for Timor-Leste",
      cta_work: "See our work", cta_report: "Read our latest report", cta_join: "Join us", nav_contact: "Contact", nav_home: "Home", bb_news: "News",
      about_badge: "Working for land justice", about_eyebrow: "About us", about_title: "A national voice for land justice",
      about_p1: "Rede ba Rai was founded on 12 March 2001 by civil society organisations that saw the same story repeating across the country: families without secure title, communities evicted without fair compensation, and women left out of decisions about land.",
      about_p2: "Today 24 member organisations work together on case accompaniment, law and policy monitoring, and legal education, speaking with one voice to Government, the National Parliament and development partners.",
      pillars_title: "Our three pillars", stat_year: "Year founded",
      prog_eyebrow: "Our work", prog_title: "Programmes that protect land and homes", prog_lede: "From suco meetings to national policy debates, our programmes connect community voices with decision-makers.",
      area1: "Land Law Dissemination in Sucos", area1_t: "Workshops, radio and mediation training that bring Law No. 13/2017 to the communities it affects most.",
      area2: "Women's Land Rights", area2_t: "Promoting joint titling, inheritance rights and women's leadership in land decision-making.",
      area3: "Monitoring Evictions", area3_t: "Documenting cases, supporting affected families and demanding due process, consultation and fair compensation.",
      area4: "National Cadastral System Monitoring", area4_t: "Tracking land registration so that surveys are transparent, accessible and do not exclude the poor.",
      area5: "Research & Policy", area5_t: "Evidence-based studies and info sheets for lawmakers, media and partners.",
      learn_more: "Learn more", join_title: "Join the movement for land justice", join_p: "Whether you are a community, an NGO, a donor or a volunteer, we would like to hear from you.",
      mem_eyebrow: "Our members", mem_title: "24 organisations, one network", mem_lede: "Filter our member organisations by municipality and area of focus.",
      focus_area: "Focus area", showing: "Showing", focus_feto: "Women", focus_agri: "Agriculture", focus_env: "Environment",
      news_eyebrow: "News & updates", news_title: "Latest from the field", news_lede: "Workshops, press releases and advocacy updates from our network.",
      search_news: "Search news", search_news_ph: "Search news…", all_cats: "All categories", news_empty: "No news matches your search.", archive: "Visit full archive",
      pub_eyebrow: "Resources & publications", pub_title: "Download our reports and guides", pub_lede: "Free, practical materials for communities, lawyers, journalists and policy makers.",
      all_types: "All types", doc_law: "Law summary", request_email: "Request by email",
      partners_eyebrow: "Partners & donors", partners_title: "Together with those who support us", partners_lede: "Donors, implementing partners and networks that make our work possible.",
      donors: "Donors", partners: "Partners", networks: "Networks", become_partner: "Become a partner or donor",
      impact_eyebrow: "Impact story", read_story: "Read the full story", sek_eyebrow: "Team", sek_title: "Rede ba Rai Secretariat",
      contact_eyebrow: "Contact & get involved", contact_title: "Join the movement for land justice",
      f_name: "Name", f_org: "Organisation", f_msg: "Message", send_msg: "Send message", address: "Address", open_maps: "Open in Google Maps",
      hours: "Office hours", follow: "Follow us", newsletter: "Newsletter", newsletter_p: "Get news and new publications in your inbox.", subscribe: "Subscribe",
      quick_links: "Quick links", footer_about: "A national advocacy network of 24 civil society organisations working for land rights, housing rights and social justice in Timor-Leste since 12 March 2001.", rights: "All rights reserved."
    }
  };
  ["id", "pt", "en"].forEach(function (l) { for (var k in V2[l]) { DICT[l][k] = V2[l][k]; } });
  DICT.tet = { js_copied: "Link kopia ona", js_copy_fail: "La konsege kopia link" };

  var LANGS = ["tet", "id", "pt", "en"];
  var STORE = "rbr-lang";
  // Testu Tetum orijinál rai de'it bainhira troka lian (setLang) — la toka DOM iha karrega.

  function t(key) {
    var lang = document.documentElement.getAttribute("data-lang") || "tet";
    return (DICT[lang] && DICT[lang][key]) || DICT.tet[key] || key;
  }

  function setLang(lang, persist) {
    if (LANGS.indexOf(lang) < 0) lang = "tet";
    var d = DICT[lang] || {};
    $$("[data-i18n]").forEach(function (el) {
      var key = el.getAttribute("data-i18n");
      var tet = el.getAttribute("data-i18n-tet");
      if (tet === null) { tet = el.textContent.trim(); el.setAttribute("data-i18n-tet", tet); }
      el.textContent = lang === "tet" ? tet : (d[key] || tet);
    });
    $$("[data-i18n-ph]").forEach(function (el) {
      var key = el.getAttribute("data-i18n-ph");
      var tet = el.getAttribute("data-i18n-ph-tet");
      if (tet === null) { tet = el.getAttribute("placeholder") || ""; el.setAttribute("data-i18n-ph-tet", tet); }
      el.setAttribute("placeholder", lang === "tet" ? tet : (d[key] || tet));
    });
    var root = document.documentElement;
    root.setAttribute("lang", lang);
    root.setAttribute("data-lang", lang);
    $$("[data-lang-btn]").forEach(function (b) {
      b.setAttribute("aria-pressed", b.getAttribute("data-lang-btn") === lang ? "true" : "false");
    });
    if (persist) {
      try { localStorage.setItem(STORE, lang); } catch (e) { /* modu privadu */ }
      // Prontu ba {% trans %}: servidór Django lee cookie ne'e (CookieLocaleMiddleware).
      document.cookie = "django_language=" + lang + ";path=/;max-age=31536000;SameSite=Lax";
    }
  }

  var saved = null;
  try { saved = localStorage.getItem(STORE); } catch (e) { /* ignore */ }
  if (saved && saved !== "tet") setLang(saved, false);
  $$("[data-lang-btn]").forEach(function (b) {
    b.addEventListener("click", function () { setLang(b.getAttribute("data-lang-btn"), true); });
  });

  /* Toast ki'ik */
  var toastEl = $("[data-toast]"), toastTimer;
  function toast(msg) {
    if (!toastEl) return;
    toastEl.textContent = msg;
    toastEl.hidden = false;
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { toastEl.hidden = true; }, 2200);
  }

  function pressGroup(buttons, active) {
    buttons.forEach(function (b) {
      var on = b === active;
      b.classList.toggle("is-active", on);
      b.setAttribute("aria-pressed", on ? "true" : "false");
    });
  }

  /* ── 3. Progress scroll + seksaun ativu ─────────────────────────────── */
  var bar = $(".rbr-progress span");
  var headerEl = $("[data-header]");
  var toTop = $("[data-totop]");
  var ticking = false;
  function onScroll() {
    if (ticking) return;
    ticking = true;
    requestAnimationFrame(function () {
      var h = document.documentElement;
      var max = h.scrollHeight - h.clientHeight;
      if (bar) bar.style.setProperty("--p", max > 0 ? (h.scrollTop / max).toFixed(4) : 0);
      if (headerEl) headerEl.classList.toggle("is-scrolled", h.scrollTop > 40);
      if (toTop) toTop.classList.toggle("is-visible", h.scrollTop > 700);
      ticking = false;
    });
  }
  window.addEventListener("scroll", onScroll, { passive: true });
  onScroll();

  if ("IntersectionObserver" in window) {
    var sectionIds = ["uma", "kona-ba-ami", "programa", "membru", "atividade", "notisia", "publikasaun", "parseiru", "sekretariadu", "kontaktu"];
    var spy = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        var id = en.target.id;
        $$(".rbr-nav a, .rbr-bottombar a").forEach(function (a) {
          var href = a.getAttribute("href") || "";
          a.classList.toggle("is-current", href.slice(href.indexOf("#") + 1) === id && href.indexOf("#") > -1);
        });
      });
    }, { rootMargin: "-45% 0px -50% 0px" });
    sectionIds.forEach(function (id) { var el = document.getElementById(id); if (el) spy.observe(el); });
  }

  /* ── 4. Count-up estatístika ────────────────────────────────────────── */
  function countUp(el) {
    var end = parseInt(el.getAttribute("data-count"), 10);
    if (isNaN(end) || reduceMotion) return;
    var start = end > 1000 ? end - 30 : 0;   // tinan: komesa husi 1971 → 2001
    var dur = 1400, t0 = null;
    function step(ts) {
      if (!t0) t0 = ts;
      var p = Math.min((ts - t0) / dur, 1);
      var eased = 1 - Math.pow(1 - p, 3);
      el.textContent = Math.round(start + (end - start) * eased);
      if (p < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }
  var counters = $$("[data-count]");
  if (counters.length && "IntersectionObserver" in window && !reduceMotion) {
    var co = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) { countUp(en.target); co.unobserve(en.target); } });
    }, { threshold: .6 });
    counters.forEach(function (c) { co.observe(c); });
  }

  /* ── 5. Simbolu interativu ──────────────────────────────────────────── */
  var stage = $("[data-symbol-stage]");
  var symButtons = $$("[data-symbol]");
  symButtons.forEach(function (btn) {
    btn.addEventListener("click", function () {
      var key = btn.getAttribute("data-symbol");
      if (stage) stage.setAttribute("data-focus", key);
      $$("[data-symbol-text]").forEach(function (p) { p.hidden = p.getAttribute("data-symbol-text") !== key; });
      pressGroup(symButtons, btn);
    });
  });

  /* ── 6. Diretóriu membru ────────────────────────────────────────────── */
  var dir = $("[data-directory]");
  if (dir) {
    var focusBtns = $$("[data-dir-focus]", dir);
    var muniSel = $("[data-dir-muni]", dir);
    var items = $$(".rbr-member, .rbr-mcard", dir);
    var state = { focus: "all", muni: "all" };
    var applyDir = function () {
      var shown = 0;
      items.forEach(function (li) {
        var f = (li.getAttribute("data-focus") || "").split(" ");
        var ok = (state.focus === "all" || f.indexOf(state.focus) > -1) &&
                 (state.muni === "all" || li.getAttribute("data-muni") === state.muni);
        li.hidden = !ok;
        if (ok) shown++;
      });
      var c = $("[data-dir-count]", dir); if (c) c.textContent = shown;
      var e = $("[data-dir-empty]", dir); if (e) e.hidden = shown > 0;
      if (window.rbrRefreshLimits) window.rbrRefreshLimits();
    };
    focusBtns.forEach(function (b) {
      b.addEventListener("click", function () { state.focus = b.getAttribute("data-dir-focus"); pressGroup(focusBtns, b); applyDir(); });
    });
    if (muniSel) muniSel.addEventListener("change", function () { state.muni = muniSel.value; applyDir(); });
    var muniBtns = $$("[data-dir-muni-btn]", dir);
    muniBtns.forEach(function (b) {
      b.addEventListener("click", function () { state.muni = b.getAttribute("data-dir-muni-btn"); pressGroup(muniBtns, b); applyDir(); });
    });
  }

  /* ── 6b. Limite lista: CSS (:nth-child) subar item liu; JS de'it troka klase ──
     .is-expanded = hatudu hotu; .is-filtering = filtru/buska ativu (hatudu rezultadu hotu). */
  var currentLang = function () { return document.documentElement.getAttribute("data-lang") || "tet"; };
  var refreshLimits = function () {
    $$("[data-limit]").forEach(function (box) {
      var filtering = Array.prototype.some.call(box.children, function (c) { return c.hidden; });
      box.classList.toggle("is-filtering", filtering);
      var btn = $('[data-limit-more="' + box.id + '"]');
      if (btn) btn.parentElement.classList.toggle("is-hidden", filtering);
    });
  };
  $$("[data-limit-more]").forEach(function (btn) {
    var box = document.getElementById(btn.getAttribute("data-limit-more"));
    if (!box) return;
    var label = btn.innerHTML;
    btn.addEventListener("click", function () {
      var open = box.classList.toggle("is-expanded");
      btn.setAttribute("aria-expanded", open ? "true" : "false");
      btn.innerHTML = open ? '<span data-i18n="show_less">' + (DICT[currentLang()] && DICT[currentLang()].show_less || "Hatudu uitoan") + "</span>" : label;
      if (!open) box.scrollIntoView({ block: "start", behavior: "smooth" });
      if (window.AOS) window.AOS.refresh();
    });
  });
  window.rbrRefreshLimits = refreshLimits;

  /* ── 7. Filtru publikasaun (uma pájina) ─────────────────────────────── */
  var docBtns = $$("[data-doc-cat]");
  var docList = $("[data-doc-list]");
  docBtns.forEach(function (b) {
    b.addEventListener("click", function () {
      var cat = b.getAttribute("data-doc-cat"), shown = 0;
      $$("[data-cat]", docList).forEach(function (d) {
        var ok = cat === "all" || d.getAttribute("data-cat") === cat;
        d.hidden = !ok; if (ok) shown++;
      });
      var e = $("[data-doc-empty]"); if (e) e.hidden = shown > 0;
      pressGroup(docBtns, b);
      refreshLimits();
    });
  });

  /* ── 7b. Filtru notísia: buska + kategoria ─────────────────────────── */
  var newsList = $("[data-news-list]");
  if (newsList) {
    var newsInput = $("[data-news-search]");
    var newsBtns = $$("[data-news-cat]");
    var newsState = { q: "", cat: "all" };
    var norm = function (t) { return (t || "").toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, ""); };
    var applyNews = function () {
      var shown = 0;
      $$("[data-search]", newsList).forEach(function (card) {
        var ok = (newsState.cat === "all" || card.getAttribute("data-cat") === newsState.cat) &&
                 (!newsState.q || norm(card.getAttribute("data-search")).indexOf(newsState.q) > -1);
        card.hidden = !ok;
        if (ok) shown++;
      });
      var e = $("[data-news-empty]"); if (e) e.hidden = shown > 0;
      refreshLimits();
    };
    if (newsInput) newsInput.addEventListener("input", function () { newsState.q = norm(newsInput.value.trim()); applyNews(); });
    newsBtns.forEach(function (b) {
      b.addEventListener("click", function () { newsState.cat = b.getAttribute("data-news-cat"); pressGroup(newsBtns, b); applyNews(); });
    });
  }

  /* ── 9a. Fahe: kopia link ───────────────────────────────────────────── */
  function copyText(text) {
    if (navigator.clipboard && window.isSecureContext) return navigator.clipboard.writeText(text);
    return new Promise(function (res, rej) {
      var ta = document.createElement("textarea");
      ta.value = text; ta.setAttribute("readonly", ""); ta.style.position = "fixed"; ta.style.opacity = "0";
      document.body.appendChild(ta); ta.select();
      try { document.execCommand("copy") ? res() : rej(); } catch (e) { rej(e); }
      document.body.removeChild(ta);
    });
  }
  document.addEventListener("click", function (e) {
    var btn = e.target.closest("[data-copy-link]");
    if (!btn) return;
    copyText(btn.getAttribute("data-copy-link")).then(function () { toast(t("js_copied")); }, function () { toast(t("js_copy_fail")); });
  });

  /* ── 9b. Facebook Page embed (karrega bainhira klik) ─────────────────── */
  $$("[data-fb-load]").forEach(function (btn) {
    btn.addEventListener("click", function () {
      var box = btn.closest("[data-fb-embed]");
      var href = box && box.getAttribute("data-fb-embed");
      if (!href) return;
      var w = Math.min(Math.round(box.clientWidth), 500);
      var src = "https://www.facebook.com/plugins/page.php?href=" + encodeURIComponent(href) +
        "&tabs=timeline&width=" + w + "&height=560&small_header=true&adapt_container_width=true&hide_cover=false&show_facepile=false";
      box.innerHTML = '<iframe title="Facebook Rede ba Rai" src="' + src + '" loading="lazy" allow="encrypted-media; picture-in-picture; web-share" allowfullscreen></iframe>';
    });
  });

  /* ── 9c. Mapa (karrega bainhira klik → poupa kuota) ─────────────────── */
  $$("[data-map-load]").forEach(function (btn) {
    btn.addEventListener("click", function () {
      var box = btn.closest("[data-map-src]");
      var f = document.createElement("iframe");
      f.title = "Mapa sekretariadu Rede ba Rai";
      f.src = box.getAttribute("data-map-src");
      f.referrerPolicy = "strict-origin-when-cross-origin";
      f.allowFullscreen = true;
      box.classList.remove("rbr-map--facade");
      box.replaceChildren(f);
    });
  });

  /* ── Animasaun scroll (kompatível ho atributu data-aos, CSS AOS mini) ──
     IntersectionObserver: la lee layout → la iha "forced reflow" (TBT ki'ik). */
  window.AOS = { refresh: function () {} };
  (function () {
    var els = $$("[data-aos]");
    if (!els.length) return;
    if (reduceMotion || !("IntersectionObserver" in window)) {
      els.forEach(function (el) { el.classList.add("aos-animate"); });
      return;
    }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add("aos-animate"); io.unobserve(en.target); }
      });
    }, { rootMargin: "0px 0px -8% 0px" });
    els.forEach(function (el) { io.observe(el); });
  })();

  /* ── Slider hero (la presiza Bootstrap): fade, auto, seta, pontu, swipe ── */
  var hero = document.getElementById("rbrHeroSlider");
  if (hero) {
    var slides = $$(".carousel-item", hero);
    var dots = $$("[data-hero-to]");
    var cur = 0, timer = null, paused = false;
    var hydrate = function (i) {
      var img = slides[i] && $("img[data-src]", slides[i]);
      if (!img) return;
      if (img.getAttribute("data-srcset")) img.srcset = img.getAttribute("data-srcset");
      img.src = img.getAttribute("data-src");
      img.removeAttribute("data-src");
    };
    var go = function (i) {
      if (!slides.length) return;
      i = (i + slides.length) % slides.length;
      hydrate(i); hydrate((i + 1) % slides.length);
      slides[cur].classList.remove("active");
      slides[i].classList.add("active");
      dots.forEach(function (d, k) {
        d.classList.toggle("active", k === i);
        if (k === i) d.setAttribute("aria-current", "true"); else d.removeAttribute("aria-current");
      });
      cur = i;
    };
    var stop = function () { clearInterval(timer); timer = null; };
    var start = function () {
      stop();
      if (!reduceMotion && !paused && slides.length > 1 && !document.hidden) timer = setInterval(function () { go(cur + 1); }, 6000);
    };
    $$("[data-hero-prev]").forEach(function (b) { b.addEventListener("click", function () { go(cur - 1); start(); }); });
    $$("[data-hero-next]").forEach(function (b) { b.addEventListener("click", function () { go(cur + 1); start(); }); });
    dots.forEach(function (d) { d.addEventListener("click", function () { go(parseInt(d.getAttribute("data-hero-to"), 10)); start(); }); });
    hero.addEventListener("mouseenter", function () { paused = true; stop(); });
    hero.addEventListener("mouseleave", function () { paused = false; start(); });
    document.addEventListener("visibilitychange", start);
    var x0 = null;
    hero.addEventListener("touchstart", function (e) { x0 = e.touches[0].clientX; }, { passive: true });
    hero.addEventListener("touchend", function (e) {
      if (x0 === null) return;
      var dx = e.changedTouches[0].clientX - x0; x0 = null;
      if (Math.abs(dx) > 40) { go(cur + (dx < 0 ? 1 : -1)); start(); }
    }, { passive: true });
    window.addEventListener("load", function () { setTimeout(function () { hydrate(1); start(); }, 1200); });
  }

  /* ── Bootstrap: karrega bainhira presiza (interasaun uluk) ──────────────
     Menu, modal, lightbox no alert uza Bootstrap. La karrega iha inísiu (TBT ki'ik);
     karrega iha toke/tecla dahuluk. Klik ne'ebé akontese molok karrega, hala'o fali. */
  var bsSrc = (document.querySelector('meta[name="rbr-bs"]') || {}).content;
  var bsReady = null, pending = null;
  var loadBootstrap = function () {
    if (bsReady) return bsReady;
    bsReady = new Promise(function (resolve, reject) {
      if (window.bootstrap) return resolve(window.bootstrap);
      var sc = document.createElement("script");
      sc.src = bsSrc; sc.async = true;
      sc.onload = function () { resolve(window.bootstrap); };
      sc.onerror = reject;
      document.head.appendChild(sc);
    }).then(function (bs) { initBootstrap(bs); return bs; });
    return bsReady;
  };
  var replay = function (bs, el) {
    var t = el.closest("[data-bs-toggle]");
    if (t) {
      var target = document.querySelector(t.getAttribute("data-bs-target") || t.getAttribute("href"));
      var kind = t.getAttribute("data-bs-toggle");
      if (target && kind === "offcanvas") bs.Offcanvas.getOrCreateInstance(target).toggle(t);
      if (target && kind === "modal") bs.Modal.getOrCreateInstance(target).toggle(t);
      return;
    }
    var al = el.closest('[data-bs-dismiss="alert"]');
    if (al) { bs.Alert.getOrCreateInstance(al.closest(".alert")).close(); return; }
    var ph = el.closest("[data-lb-src]");
    if (ph) ph.click();
  };
  document.addEventListener("click", function (e) {
    if (window.bootstrap) return;
    var el = e.target.closest('[data-bs-toggle], [data-bs-dismiss="alert"], [data-lb-src]');
    if (!el) return;
    e.preventDefault();
    pending = el;
    loadBootstrap().then(function (bs) { if (pending) { var p = pending; pending = null; replay(bs, p); } });
  }, true);
  ["pointerdown", "keydown", "touchstart"].forEach(function (ev) {
    window.addEventListener(ev, function () { loadBootstrap(); }, { once: true, passive: true });
  });
  if ($("[data-open-case-modal]")) loadBootstrap();

  /* Karrosel logo: kria kópia daruak (ba loop infinitu) depois karrega pájina */
  window.addEventListener("load", function () {
    $$(".rbr-marquee__track").forEach(function (tr) {
      var ul = tr.querySelector("ul");
      if (!ul) return;
      var c = ul.cloneNode(true);
      c.setAttribute("aria-hidden", "true");
      $$("a", c).forEach(function (a) { a.tabIndex = -1; });
      $$("img", c).forEach(function (i) { i.alt = ""; });
      tr.appendChild(c);
      tr.classList.add("is-ready");
    });
  });

  /* Konteúdu menu/modal iha <template data-lazy>: tama ba DOM de'it bainhira presiza. */
  function hydrateLazy() {
    var tpls = $$("template[data-lazy]");
    if (!tpls.length) return;
    tpls.forEach(function (t) { t.replaceWith(t.content); });
    var lang = document.documentElement.getAttribute("data-lang") || "tet";
    if (lang !== "tet") setLang(lang, false);
  }

  function initBootstrap(bs) {
    hydrateLazy();

    /* Taka offcanvas bainhira klik âncora */
    var menuEl = document.getElementById("rbrMenu");
    $$("[data-close-menu]").forEach(function (a) {
      a.addEventListener("click", function () { var m = bs.Offcanvas.getInstance(menuEl); if (m) m.hide(); });
    });

    /* 8. Lightbox atividade */
    var lbModalEl = document.getElementById("rbrLightbox");
    var lbCarEl = document.getElementById("rbrLightboxCarousel");
    if (lbModalEl && lbCarEl) {
      var slidesBox = $("[data-lb-slides]", lbModalEl);
      var countEl = $("[data-lb-count]", lbModalEl);
      var titleEl = $("[data-lb-title]", lbModalEl);
      var lbModal = bs.Modal.getOrCreateInstance(lbModalEl);
      var total = 0;
      var updateCount = function (i) { if (countEl) countEl.textContent = (i + 1) + " / " + total; };

      document.addEventListener("click", function (e) {
        var ph = e.target.closest("[data-lb-src]");
        if (!ph) return;
        var group = ph.closest("[data-lb-group]");
        var photos = $$("[data-lb-src]", group);
        var start = photos.indexOf(ph);
        total = photos.length;
        slidesBox.innerHTML = "";
        photos.forEach(function (p, i) {
          var fig = document.createElement("figure");
          fig.className = "carousel-item m-0" + (i === start ? " active" : "");
          var img = document.createElement("img");
          img.src = p.getAttribute("data-lb-src");
          img.alt = p.getAttribute("data-lb-caption") || "";
          img.loading = i === start ? "eager" : "lazy";
          var cap = document.createElement("figcaption");
          cap.textContent = p.getAttribute("data-lb-caption") || "";
          fig.appendChild(img); fig.appendChild(cap);
          slidesBox.appendChild(fig);
        });
        if (titleEl) titleEl.textContent = group.getAttribute("data-lb-title") || "";
        var old = bs.Carousel.getInstance(lbCarEl); if (old) old.dispose();
        bs.Carousel.getOrCreateInstance(lbCarEl, { interval: false, ride: false, touch: true, wrap: true });
        updateCount(start);
        lbModal.show();
      });
      lbCarEl.addEventListener("slid.bs.carousel", function (e) { updateCount(e.to); });
      lbModalEl.addEventListener("keydown", function (e) {
        var c = bs.Carousel.getInstance(lbCarEl); if (!c) return;
        if (e.key === "ArrowLeft") c.prev();
        if (e.key === "ArrowRight") c.next();
      });
    }

    /* Loke modal kazu se formuláriu fila ho erru */
    if ($("[data-open-case-modal]")) bs.Modal.getOrCreateInstance("#rbrCaseModal").show();
  }
})();
