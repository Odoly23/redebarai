<?php
/**
 * Uma pájina Rede ba Rai.
 * Seksaun: hero · estatístika · kona-ba ami · programa · membru · notísia ·
 * publikasaun · parseiru & doadór · istória impaktu · sekretariadu · kontaktu & mapa.
 *
 * @package rede-ba-rai
 */

defined( 'ABSPATH' ) || exit;
get_header();

/* ── Dadus ─────────────────────────────────────────────────────────── */
$rbr_recent = get_posts( array( 'numberposts' => 12, 'ignore_sticky_posts' => true ) );
$rbr_with_photo = array();
foreach ( $rbr_recent as $p ) {
	$ph = rbr_post_photos( $p, 1 );
	if ( $ph ) {
		$rbr_with_photo[] = array( $p, $ph[0] );
	}
}
$rbr_photo_pool = array();
foreach ( $rbr_with_photo as $wp ) {
	$rbr_photo_pool[] = $wp[1]['src'];
}
$rbr_pick = function ( $i, $fallback ) use ( $rbr_photo_pool ) {
	return isset( $rbr_photo_pool[ $i ] ) ? $rbr_photo_pool[ $i ] : rbr_img( $fallback );
};

$rbr_hero = rbr_opt_image( 'hero_image', 'full' );
if ( ! $rbr_hero ) {
	$rbr_hero = $rbr_pick( 0, 'placeholder-1.svg' );
}
$rbr_about_img = rbr_opt_image( 'about_image', 'large' );
if ( ! $rbr_about_img ) {
	$rbr_about_img = $rbr_pick( 1, 'placeholder-2.svg' );
}

$rbr_stats = array(
	array( rbr_opt( 'stat_members' ), '+', 'stat_members', 'Organizasaun Membru' ),
	array( rbr_opt( 'stat_munis' ), '', 'stat_munis', 'Munisípiu' ),
	array( rbr_opt( 'stat_cases' ), '+', 'stat_cases', 'Kazu Rai Dokumentadu' ),
	array( rbr_opt( 'stat_year' ), '', 'stat_year', "Tinan Hari'i" ),
);

list( $rbr_members, $rbr_members_real ) = rbr_members();
$rbr_munis = array_values( array_unique( array_filter( wp_list_pluck( $rbr_members, 'muni' ) ) ) );
sort( $rbr_munis );
$rbr_focus = rbr_data( 'focus_labels' );
$rbr_used_focus = array();
foreach ( $rbr_members as $m ) {
	foreach ( $m['focus'] as $f ) {
		$rbr_used_focus[ $f ] = true;
	}
}

$rbr_news = array_slice( $rbr_recent, 0, 7 );
// Kartaun boot (feature) presiza foto: muda notísia dahuluk ne'ebé iha foto ba oin.
foreach ( $rbr_news as $k => $p ) {
	if ( rbr_post_photos( $p, 1 ) ) {
		if ( $k ) {
			unset( $rbr_news[ $k ] );
			array_unshift( $rbr_news, $p );
		}
		break;
	}
}
$rbr_news      = array_values( $rbr_news );
$rbr_news_cats = array();
foreach ( $rbr_news as $p ) {
	$c = rbr_post_category( $p );
	if ( $c && (int) $c->term_id !== (int) get_option( 'default_category' ) ) {
		$rbr_news_cats[ $c->slug ] = $c->name;
	}
}
$rbr_archive = get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/?post_type=post' );

$rbr_docs     = rbr_publication_posts( 6 );
$rbr_partners = rbr_partners();

$rbr_impact_id = absint( rbr_opt( 'impact_post' ) );
$rbr_impact    = $rbr_impact_id ? get_post( $rbr_impact_id ) : null;
if ( ! $rbr_impact ) {
	$found      = get_posts( array( 's' => 'Ilimanu', 'numberposts' => 1 ) );
	$rbr_impact = $found ? $found[0] : ( $rbr_with_photo ? $rbr_with_photo[0][0] : null );
}
?>

<!-- ═══ HERO ═══════════════════════════════════════════════════════════ -->
<section id="uma" class="rbr-hero" aria-labelledby="hero-title">
	<div class="rbr-hero__bg" aria-hidden="true"><img src="<?php echo esc_url( $rbr_hero ); ?>" alt="" fetchpriority="high"></div>
	<div class="container rbr-hero__inner">
		<div class="rbr-hero__content">
			<p class="rbr-pill" data-aos="fade-up"><span class="rbr-dot" aria-hidden="true"></span> <span data-i18n="hero_badge">Rede nasionál dezde 2001</span></p>
			<h1 id="hero-title" class="rbr-hero__title" data-aos="fade-up" data-aos-delay="100" data-i18n="hero_title">Rai seguru, futuru di'ak ba Timor-Leste</h1>
			<p class="rbr-hero__lead" data-aos="fade-up" data-aos-delay="200" data-i18n="vision">Povu Timor-Leste ne’ebé moris nafatin ho direitu no asesu ba rai no hela fatin ne’ebé maka justu no sustentavel.</p>
			<div class="rbr-hero__cta" data-aos="fade-up" data-aos-delay="300">
				<a class="btn rbr-btn-accent btn-lg" href="#programa"><span data-i18n="cta_work">Haree ami-nia servisu</span> <i class="bi bi-arrow-right rbr-arrow" aria-hidden="true"></i></a>
				<a class="btn rbr-btn-outline-light btn-lg" href="#publikasaun"><span data-i18n="cta_report">Lee relatóriu foun</span></a>
			</div>
		</div>
	</div>
	<a class="rbr-scroll-cue d-none d-md-grid" href="#estatistika" aria-label="Scroll"><i class="bi bi-chevron-down" aria-hidden="true"></i></a>
</section>

<!-- ═══ ESTATÍSTIKA ════════════════════════════════════════════════════ -->
<section id="estatistika" class="rbr-statband" aria-label="Estatístika">
	<div class="container">
		<ul class="rbr-statband__grid">
			<?php foreach ( $rbr_stats as $i => $s ) : ?>
				<li data-aos="zoom-in" data-aos-delay="<?php echo (int) ( $i * 100 ); ?>">
					<span class="rbr-statband__num"><span data-count="<?php echo esc_attr( $s[0] ); ?>"><?php echo esc_html( $s[0] ); ?></span><?php echo esc_html( $s[1] ); ?></span>
					<span class="rbr-statband__label" data-i18n="<?php echo esc_attr( $s[2] ); ?>"><?php echo esc_html( $s[3] ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<!-- ═══ KONA-BA AMI ════════════════════════════════════════════════════ -->
<section id="kona-ba-ami" class="rbr-sec" aria-labelledby="about-title">
	<div class="container">
		<div class="row g-4 g-lg-5 align-items-center">
			<div class="col-lg-6" data-aos="fade-right">
				<figure class="rbr-about__media">
					<img src="<?php echo esc_url( $rbr_about_img ); ?>" alt="" loading="lazy">
					<figcaption class="rbr-about__badge"><strong>2001</strong><span data-i18n="about_badge">Servisu ba justisa rai</span></figcaption>
				</figure>
			</div>
			<div class="col-lg-6" data-aos="fade-left">
				<p class="rbr-eyebrow" data-i18n="about_eyebrow">Kona-ba ami</p>
				<h2 id="about-title" class="rbr-title rbr-title--bar" data-i18n="about_title">Lian nasionál ida ba justisa rai</h2>
				<p data-i18n="about_p1">Rede ba Rai hari'i iha 12 Marsu 2001 husi organizasaun sosiedade sivíl sira ne'ebé haree istória hanesan akontese iha nasaun tomak: família la iha títulu seguru, komunidade hasai husi sira-nia rai la ho kompensasaun justu, no feto la partisipa iha desizaun kona-ba rai.</p>
				<p data-i18n="about_p2">Ohin loron organizasaun membru 24 servisu hamutuk iha akompañamentu kazu, monitorizasaun lei no polítika, no edukasaun legál, atu ko'alia ho lian ida ba Governu, Parlamentu Nasionál no parseiru dezenvolvimentu.</p>
				<div class="row g-3 mt-1">
					<div class="col-sm-6">
						<div class="rbr-vmcard">
							<h3><i class="bi bi-eye" aria-hidden="true"></i> <span data-i18n="vision_label">Vizaun</span></h3>
							<p data-i18n="vision">Povu Timor-Leste ne’ebé moris nafatin ho direitu no asesu ba rai no hela fatin ne’ebé maka justu no sustentavel.</p>
						</div>
					</div>
					<div class="col-sm-6">
						<div class="rbr-vmcard rbr-vmcard--earth">
							<h3><i class="bi bi-bullseye" aria-hidden="true"></i> <span data-i18n="mission_label">Misaun</span></h3>
							<p data-i18n="mission">Hametin komunidade sira, liuliu ema kiak no vulneravel, atu asesu no defende sira-nia direitu ba rai no hela fatin liuhusi akompañamentu kazu, monitorizasaun lei no polítika, no edukasaun legál.</p>
						</div>
					</div>
				</div>
			</div>
		</div>

		<h3 class="rbr-subtitle" data-aos="fade-up" data-i18n="pillars_title">Pilar tolu</h3>
		<div class="row g-3 g-lg-4">
			<?php foreach ( rbr_data( 'programs' ) as $i => $p ) : ?>
				<div class="col-md-4">
					<article class="rbr-pillar h-100" data-aos="fade-up" data-aos-delay="<?php echo (int) ( $i * 120 ); ?>">
						<span class="rbr-pillar__num" aria-hidden="true">0<?php echo (int) ( $i + 1 ); ?></span>
						<span class="rbr-icon"><i class="bi <?php echo esc_attr( $p['icon'] ); ?>" aria-hidden="true"></i></span>
						<h4 data-i18n="prog_<?php echo esc_attr( $p['id'] ); ?>"><?php echo esc_html( $p['title'] ); ?></h4>
						<p data-i18n="prog_<?php echo esc_attr( $p['id'] ); ?>_s"><?php echo esc_html( $p['summary'] ); ?></p>
						<p class="rbr-pillar__lead"><i class="bi bi-person-badge" aria-hidden="true"></i> <span data-i18n="coordinator">Koordenadór</span>: <strong><?php echo esc_html( $p['lead'] ); ?></strong></p>
					</article>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="rbr-values" data-aos="fade-up">
			<h3 class="rbr-subtitle" data-i18n="values_title">Valor 9 ne'ebé matadalan ami</h3>
			<ul class="rbr-values__list">
				<?php foreach ( rbr_data( 'values' ) as $i => $v ) : ?>
					<li><span data-i18n="value<?php echo (int) ( $i + 1 ); ?>"><?php echo esc_html( $v[0] ); ?></span></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>

<!-- ═══ PROGRAMA ═══════════════════════════════════════════════════════ -->
<section id="programa" class="rbr-sec rbr-sec--sand" aria-labelledby="prog-title">
	<div class="container">
		<header class="rbr-sechead" data-aos="fade-up">
			<p class="rbr-eyebrow" data-i18n="prog_eyebrow">Ami-nia servisu</p>
			<h2 id="prog-title" class="rbr-title rbr-title--bar rbr-title--center" data-i18n="prog_title">Programa ne'ebé proteje rai no uma</h2>
			<p data-i18n="prog_lede">Husi enkontru iha suku to'o debate polítika nasionál, ami-nia programa liga lian komunidade ho desizór sira.</p>
		</header>
		<div class="rbr-progrid">
			<?php foreach ( rbr_data( 'program_areas' ) as $i => $a ) : ?>
				<article class="rbr-progcard" data-aos="fade-up" data-aos-delay="<?php echo (int) ( ( $i % 3 ) * 100 ); ?>">
					<a class="rbr-progcard__media" href="<?php echo esc_url( home_url( '/?s=' . rawurlencode( $a[3] ) ) ); ?>" tabindex="-1" aria-hidden="true">
						<img src="<?php echo esc_url( $rbr_pick( $i + 2, 'placeholder-' . ( ( $i % 8 ) + 1 ) . '.svg' ) ); ?>" alt="" loading="lazy">
						<span class="rbr-icon rbr-icon--float"><i class="bi <?php echo esc_attr( $a[0] ); ?>"></i></span>
					</a>
					<div class="rbr-progcard__body">
						<h3 data-i18n="area<?php echo (int) ( $i + 1 ); ?>"><?php echo esc_html( $a[1] ); ?></h3>
						<p data-i18n="area<?php echo (int) ( $i + 1 ); ?>_t"><?php echo esc_html( $a[2] ); ?></p>
						<a class="rbr-link" href="<?php echo esc_url( home_url( '/?s=' . rawurlencode( $a[3] ) ) ); ?>"><span data-i18n="learn_more">Lee liu</span> <i class="bi bi-arrow-right rbr-arrow" aria-hidden="true"></i></a>
					</div>
				</article>
			<?php endforeach; ?>
			<article class="rbr-progcard rbr-progcard--cta" data-aos="fade-up" data-aos-delay="200">
				<div class="rbr-progcard__body">
					<h3 data-i18n="join_title">Tama ba movimentu justisa rai</h3>
					<p data-i18n="join_p">Komunidade, ONG, doadór ka voluntáriu — ami hakarak rona husi ita.</p>
					<a class="btn rbr-btn-accent" href="#kontaktu"><span data-i18n="cta_join">Hamutuk ho Ami</span> <i class="bi bi-arrow-right rbr-arrow" aria-hidden="true"></i></a>
				</div>
			</article>
		</div>
	</div>
</section>

<!-- ═══ MEMBRU ═════════════════════════════════════════════════════════ -->
<section id="membru" class="rbr-sec" aria-labelledby="mem-title">
	<div class="container">
		<header class="rbr-sechead" data-aos="fade-up">
			<p class="rbr-eyebrow" data-i18n="mem_eyebrow">Ami-nia membru</p>
			<h2 id="mem-title" class="rbr-title rbr-title--bar rbr-title--center" data-i18n="mem_title">Organizasaun 24, rede ida</h2>
			<p data-i18n="mem_lede">Filtra organizasaun membru tuir munisípiu no área fokus.</p>
		</header>

		<div class="rbr-dir" data-directory>
			<div class="rbr-filterbox" data-aos="fade-up">
				<?php if ( $rbr_munis ) : ?>
					<p class="rbr-filterbox__label" data-i18n="municipality">Munisípiu</p>
					<div class="rbr-chips" role="group" aria-label="Munisípiu">
						<button type="button" class="rbr-chip is-active" data-dir-muni-btn="all" aria-pressed="true" data-i18n="all">Hotu</button>
						<?php foreach ( $rbr_munis as $m ) : ?>
							<button type="button" class="rbr-chip" data-dir-muni-btn="<?php echo esc_attr( $m ); ?>" aria-pressed="false"><?php echo esc_html( $m ); ?></button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
				<p class="rbr-filterbox__label" data-i18n="focus_area">Área fokus</p>
				<div class="rbr-chips" role="group" aria-label="Fokus">
					<button type="button" class="rbr-chip is-active" data-dir-focus="all" aria-pressed="true" data-i18n="all">Hotu</button>
					<?php foreach ( $rbr_focus as $k => $l ) : if ( isset( $rbr_used_focus[ $k ] ) ) : ?>
						<button type="button" class="rbr-chip" data-dir-focus="<?php echo esc_attr( $k ); ?>" aria-pressed="false" data-i18n="<?php echo esc_attr( $l[0] ); ?>"><?php echo esc_html( $l[1] ); ?></button>
					<?php endif; endforeach; ?>
				</div>
			</div>
			<p class="rbr-dir__count" aria-live="polite"><span data-i18n="showing">Hatudu</span> <strong data-dir-count><?php echo count( $rbr_members ); ?></strong> / <?php echo count( $rbr_members ); ?> <span data-i18n="members_shown">membru</span></p>

			<ul class="rbr-members">
				<?php foreach ( $rbr_members as $i => $m ) : ?>
					<?php
					$abbr = $m['short'];
					if ( ! $abbr ) {
						$words = preg_split( '/[\s\'’]+/u', $m['name'] );
						$abbr  = count( $words ) > 1 ? implode( '', array_map( function ( $w ) { return mb_strtoupper( mb_substr( $w, 0, 1 ) ); }, array_slice( $words, 0, 3 ) ) ) : mb_strtoupper( mb_substr( $m['name'], 0, 3 ) );
					}
					?>
					<li class="rbr-mcard" data-focus="<?php echo esc_attr( implode( ' ', $m['focus'] ) ); ?>" data-muni="<?php echo esc_attr( $m['muni'] ); ?>" data-aos="zoom-in" data-aos-delay="<?php echo (int) ( ( $i % 4 ) * 60 ); ?>">
						<?php if ( $m['logo'] ) : ?>
							<img class="rbr-mcard__logo" src="<?php echo esc_url( $m['logo'] ); ?>" alt="" loading="lazy">
						<?php else : ?>
							<span class="rbr-mcard__mark" aria-hidden="true"><?php echo esc_html( mb_substr( $abbr, 0, 4 ) ); ?></span>
						<?php endif; ?>
						<h3 class="rbr-mcard__name"><?php if ( $m['url'] ) : ?><a href="<?php echo esc_url( $m['url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $m['name'] ); ?></a><?php else : echo esc_html( $m['name'] ); endif; ?></h3>
						<?php if ( $m['muni'] ) : ?><p class="rbr-mcard__muni"><?php echo esc_html( $m['muni'] ); ?></p><?php endif; ?>
						<ul class="rbr-mcard__tags">
							<?php foreach ( $m['focus'] as $f ) : if ( isset( $rbr_focus[ $f ] ) ) : ?>
								<li class="<?php echo esc_attr( $rbr_focus[ $f ][2] ); ?>" data-i18n="<?php echo esc_attr( $rbr_focus[ $f ][0] ); ?>"><?php echo esc_html( $rbr_focus[ $f ][1] ); ?></li>
							<?php endif; endforeach; ?>
						</ul>
					</li>
				<?php endforeach; ?>
			</ul>
			<p class="rbr-empty" data-dir-empty hidden data-i18n="dir_empty">La iha membru ne'ebé tuir filtru ne'e.</p>
		</div>

		<div class="row g-3 g-lg-4 mt-3">
			<?php foreach ( rbr_data( 'membership' ) as $i => $t ) : ?>
				<div class="col-md-4">
					<article class="rbr-kind h-100" data-aos="fade-up" data-aos-delay="<?php echo (int) ( $i * 100 ); ?>">
						<span class="rbr-icon rbr-icon--soft"><i class="bi <?php echo esc_attr( $t[1] ); ?>" aria-hidden="true"></i></span>
						<h3 data-i18n="kind_<?php echo esc_attr( $t[0] ); ?>"><?php echo esc_html( $t[2] ); ?></h3>
						<p data-i18n="kind_<?php echo esc_attr( $t[0] ); ?>_t"><?php echo esc_html( $t[3] ); ?></p>
					</article>
				</div>
			<?php endforeach; ?>
		</div>
		<div class="rbr-taumatan" data-aos="zoom-in-up">
			<span class="rbr-icon rbr-icon--accent"><i class="bi bi-eye" aria-hidden="true"></i></span>
			<div>
				<h3>Ekipa Tau Matan</h3>
				<p data-i18n="taumatan_p">Órgaun fiskalizasaun independente ne'ebé la depende ba sekretariadu. Ekipa Tau Matan haree katak rede la'o tuir ninia prinsípiu, atu membru no komunidade bele fiar ami.</p>
				<ul>
					<?php foreach ( rbr_data( 'tau_matan' ) as $i => $d ) : ?>
						<li><i class="bi bi-check2-circle" aria-hidden="true"></i> <span data-i18n="tm<?php echo (int) ( $i + 1 ); ?>"><?php echo esc_html( $d[0] ); ?></span></li>
					<?php endforeach; ?>
					<li><i class="bi bi-check2-circle" aria-hidden="true"></i> <span data-i18n="kuota_title">Sistema kuota (kontribuisaun membru)</span></li>
				</ul>
			</div>
		</div>
	</div>
</section>

<!-- ═══ NOTÍSIA ════════════════════════════════════════════════════════ -->
<section id="notisia" class="rbr-sec rbr-sec--sand" aria-labelledby="news-title">
	<div class="container">
		<header class="rbr-sechead" data-aos="fade-up">
			<p class="rbr-eyebrow" data-i18n="news_eyebrow">Notísia &amp; atualizasaun</p>
			<h2 id="news-title" class="rbr-title rbr-title--bar rbr-title--center" data-i18n="news_title">Foun husi terenu</h2>
			<p data-i18n="news_lede">Workshop, komunikadu imprensa no advokasia husi ami-nia rede.</p>
		</header>

		<div class="rbr-newsbar" data-aos="fade-up">
			<label class="rbr-searchbox">
				<i class="bi bi-search" aria-hidden="true"></i>
				<span class="visually-hidden" data-i18n="search_news">Buka notísia</span>
				<input type="search" placeholder="Buka notísia…" data-news-search data-i18n-ph="search_news_ph">
			</label>
			<div class="rbr-chips" role="group" aria-label="Kategoria">
				<button type="button" class="rbr-chip is-active" data-news-cat="all" aria-pressed="true" data-i18n="all_cats">Kategoria hotu</button>
				<?php foreach ( $rbr_news_cats as $slug => $name ) : ?>
					<button type="button" class="rbr-chip" data-news-cat="<?php echo esc_attr( $slug ); ?>" aria-pressed="false"><?php echo esc_html( $name ); ?></button>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="rbr-newsgrid" data-news-list>
			<?php
			if ( $rbr_news ) :
				foreach ( $rbr_news as $i => $p ) :
					$c      = rbr_post_category( $p );
					$ph     = rbr_post_photos( $p, 1 );
					$place  = rbr_post_place( $p );
					$excerp = has_excerpt( $p ) ? $p->post_excerpt : rbr_plain( $p->post_content, 0 === $i ? 40 : 22 );
					?>
					<article class="rbr-ncard<?php echo 0 === $i ? ' rbr-ncard--feature' : ''; ?>" data-cat="<?php echo esc_attr( $c ? $c->slug : '' ); ?>" data-search="<?php echo esc_attr( strtolower( remove_accents( get_the_title( $p ) . ' ' . $excerp . ' ' . $place ) ) ); ?>" data-aos="fade-up" data-aos-delay="<?php echo (int) ( ( $i % 3 ) * 80 ); ?>">
						<a class="rbr-ncard__media" href="<?php echo esc_url( get_permalink( $p ) ); ?>" tabindex="-1" aria-hidden="true">
							<?php if ( $ph ) : ?><img src="<?php echo esc_url( 0 === $i ? $ph[0]['src'] : $ph[0]['thumb'] ); ?>" alt="" loading="lazy"><?php else : ?><span class="rbr-ncard__ph"><i class="bi bi-newspaper"></i></span><?php endif; ?>
							<?php if ( $c ) : ?><span class="rbr-ncard__cat"><?php echo esc_html( $c->name ); ?></span><?php endif; ?>
						</a>
						<div class="rbr-ncard__body">
							<p class="rbr-ncard__meta">
								<span><i class="bi bi-calendar3" aria-hidden="true"></i> <time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d', $p ) ); ?>"><?php echo esc_html( get_the_date( 'd/m/Y', $p ) ); ?></time></span>
								<?php if ( $place ) : ?><span><i class="bi bi-geo-alt" aria-hidden="true"></i> <?php echo esc_html( $place ); ?></span><?php endif; ?>
							</p>
							<h3 class="rbr-ncard__title"><a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo esc_html( get_the_title( $p ) ); ?></a></h3>
							<p class="rbr-ncard__excerpt"><?php echo esc_html( $excerp ); ?></p>
							<span class="rbr-link"><span data-i18n="read_more">Lee kompletu</span> <i class="bi bi-arrow-right rbr-arrow" aria-hidden="true"></i></span>
						</div>
					</article>
					<?php
				endforeach;
			else :
				foreach ( rbr_fallback_activities() as $i => $f ) :
					?>
					<article class="rbr-ncard<?php echo 0 === $i ? ' rbr-ncard--feature' : ''; ?>" data-cat="" data-search="<?php echo esc_attr( strtolower( remove_accents( $f['title'] ) ) ); ?>" data-aos="fade-up">
						<span class="rbr-ncard__media"><img src="<?php echo esc_url( rbr_img( $f['photos'][0][0] ) ); ?>" alt="" loading="lazy"><span class="rbr-ncard__cat"><?php echo esc_html( $f['category'] ); ?></span></span>
						<div class="rbr-ncard__body">
							<p class="rbr-ncard__meta"><span><i class="bi bi-geo-alt" aria-hidden="true"></i> <?php echo esc_html( $f['place'] ); ?></span><span class="rbr-tag rbr-tag--sample" data-i18n="sample">Ezemplu</span></p>
							<h3 class="rbr-ncard__title"><?php echo esc_html( $f['title'] ); ?></h3>
							<p class="rbr-ncard__excerpt"><?php echo esc_html( $f['findings'] ); ?></p>
						</div>
					</article>
					<?php
				endforeach;
			endif;
			?>
		</div>
		<p class="rbr-empty text-center" data-news-empty hidden data-i18n="news_empty">La iha notísia ne'ebé tuir buska ne'e.</p>
		<div class="text-center mt-4" data-aos="fade-up">
			<a class="btn rbr-btn-outline" href="<?php echo esc_url( $rbr_archive ); ?>"><span data-i18n="archive">Haree arkivu tomak</span> <i class="bi bi-arrow-right rbr-arrow" aria-hidden="true"></i></a>
		</div>
	</div>
</section>

<!-- ═══ PUBLIKASAUN ════════════════════════════════════════════════════ -->
<section id="publikasaun" class="rbr-sec" aria-labelledby="pub-title">
	<div class="container">
		<header class="rbr-sechead" data-aos="fade-up">
			<p class="rbr-eyebrow" data-i18n="pub_eyebrow">Rekursu &amp; publikasaun</p>
			<h2 id="pub-title" class="rbr-title rbr-title--bar rbr-title--center" data-i18n="pub_title">Download relatóriu no matadalan</h2>
			<p data-i18n="pub_lede">Materiál gratuitu ba komunidade, advogadu, jornalista no desizór polítika.</p>
		</header>
		<div class="rbr-chips rbr-chips--center mb-4" role="group" aria-label="Tipu" data-aos="fade-up">
			<button type="button" class="rbr-chip is-active" data-doc-cat="all" aria-pressed="true" data-i18n="all_types">Tipu hotu</button>
			<button type="button" class="rbr-chip" data-doc-cat="lei" aria-pressed="false" data-i18n="doc_law">Rezumu lei</button>
			<button type="button" class="rbr-chip" data-doc-cat="submisaun" aria-pressed="false">Submisaun Komisaun C / OJE</button>
			<button type="button" class="rbr-chip" data-doc-cat="cedaw" aria-pressed="false">Relatóriu UN CEDAW</button>
			<button type="button" class="rbr-chip" data-doc-cat="peskiza" aria-pressed="false">Info Sheet / Peskiza</button>
		</div>
		<div class="rbr-docgrid" data-doc-list>
			<?php $law = rbr_data( 'land_law' ); ?>
			<article class="rbr-dcard" data-cat="lei" data-aos="fade-up">
				<span class="rbr-dcard__icon" aria-hidden="true"><i class="bi bi-file-earmark-text"></i><small>PDF</small></span>
				<div class="rbr-dcard__body">
					<p class="rbr-dcard__meta"><span data-i18n="doc_law">Rezumu lei</span> <span class="rbr-langtag">TET</span></p>
					<h3><?php echo esc_html( $law['number'] . ': ' . $law['title_tet'] ); ?></h3>
					<p data-i18n="law_p">Lei Rai ne'e define sé mak na'in ba rai liuhusi levantamentu kadastrál, rekoñese no atribui direitu propriedade iha kazu ne'ebé disputa ka la disputa, no regula kompensasaun bainhira iha direitu duplikadu.</p>
					<div class="rbr-dcard__foot">
						<span><?php echo esc_html( $law['date'] ); ?></span>
						<a class="btn rbr-btn-accent rbr-btn-sm" href="<?php echo esc_url( $law['url'] ); ?>" target="_blank" rel="noopener"><i class="bi bi-download" aria-hidden="true"></i> <span data-i18n="download">Download PDF</span></a>
					</div>
				</div>
			</article>
			<?php
			foreach ( $rbr_docs as $i => $d ) :
				$k   = rbr_doc_kind( $d->post_title );
				$pdf = rbr_post_pdf( $d );
				?>
				<article class="rbr-dcard" data-cat="<?php echo esc_attr( $k[0] ); ?>" data-aos="fade-up" data-aos-delay="<?php echo (int) ( ( ( $i + 1 ) % 2 ) * 100 ); ?>">
					<span class="rbr-dcard__icon" aria-hidden="true"><i class="bi bi-file-earmark-text"></i><small>PDF</small></span>
					<div class="rbr-dcard__body">
						<p class="rbr-dcard__meta"><span><?php echo esc_html( $k[1] ); ?></span> <?php foreach ( rbr_post_langs( $d ) as $l ) : ?><span class="rbr-langtag"><?php echo esc_html( $l ); ?></span><?php endforeach; ?></p>
						<h3><a href="<?php echo esc_url( get_permalink( $d ) ); ?>"><?php echo esc_html( get_the_title( $d ) ); ?></a></h3>
						<p><?php echo esc_html( has_excerpt( $d ) ? $d->post_excerpt : rbr_plain( $d->post_content, 22 ) ); ?></p>
						<div class="rbr-dcard__foot">
							<span><?php echo esc_html( get_the_date( 'Y', $d ) ); ?></span>
							<?php if ( $pdf ) : ?>
								<a class="btn rbr-btn-accent rbr-btn-sm" href="<?php echo esc_url( $pdf ); ?>" target="_blank" rel="noopener"><i class="bi bi-download" aria-hidden="true"></i> <span data-i18n="download">Download PDF</span></a>
							<?php else : ?>
								<a class="btn rbr-btn-accent rbr-btn-sm" href="mailto:<?php echo esc_attr( antispambot( rbr_opt( 'email' ) ) ); ?>?subject=<?php echo rawurlencode( 'Pedidu dokumentu: ' . get_the_title( $d ) ); ?>"><i class="bi bi-envelope" aria-hidden="true"></i> <span data-i18n="request_email">Husu liuhusi email</span></a>
							<?php endif; ?>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
		<p class="rbr-empty text-center" data-doc-empty hidden data-i18n="doc_empty">Seidauk iha publikasaun iha kategoria ne'e.</p>
	</div>
</section>

<!-- ═══ PARSEIRU & DOADÓR (logo) ═══════════════════════════════════════ -->
<?php
$rbr_logo_items = array_merge( $rbr_partners['doador'], $rbr_partners['parseiru'], $rbr_partners['rede'] );
if ( ! $rbr_logo_items ) {
	foreach ( rbr_data( 'known_members' ) as $n ) {
		$rbr_logo_items[] = array( 'name' => $n, 'url' => '', 'logo' => '' );
	}
}
?>
<section id="parseiru" class="rbr-sec rbr-sec--sand rbr-partners" aria-labelledby="partners-title">
	<div class="container">
		<header class="rbr-sechead" data-aos="fade-up">
			<p class="rbr-eyebrow" data-i18n="partners_eyebrow">Parseiru &amp; doadór</p>
			<h2 id="partners-title" class="rbr-title rbr-title--bar rbr-title--center" data-i18n="partners_title">Hamutuk ho sira ne'ebé apoia ami</h2>
			<p data-i18n="partners_lede">Doadór, parseiru implementasaun no rede ne'ebé halo ami-nia servisu posivel.</p>
		</header>
	</div>
	<div class="rbr-marquee" data-aos="fade-up" aria-label="Logo parseiru no doadór">
		<div class="rbr-marquee__track">
			<?php for ( $loop = 0; $loop < 2; $loop++ ) : ?>
				<ul<?php echo $loop ? ' aria-hidden="true"' : ''; ?>>
					<?php foreach ( $rbr_logo_items as $it ) : ?>
						<li>
							<?php if ( $it['url'] && ! $loop ) : ?><a href="<?php echo esc_url( $it['url'] ); ?>" target="_blank" rel="noopener" title="<?php echo esc_attr( $it['name'] ); ?>"><?php endif; ?>
							<?php if ( $it['logo'] ) : ?>
								<img src="<?php echo esc_url( $it['logo'] ); ?>" alt="<?php echo $loop ? '' : esc_attr( $it['name'] ); ?>" loading="lazy">
							<?php else : ?>
								<span class="rbr-wordmark"><?php echo esc_html( $it['name'] ); ?></span>
							<?php endif; ?>
							<?php if ( $it['url'] && ! $loop ) : ?></a><?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endfor; ?>
		</div>
	</div>
	<div class="container">
		<?php foreach ( array( 'doador' => array( 'donors', 'Doadór' ), 'parseiru' => array( 'partners', 'Parseiru' ), 'rede' => array( 'networks', 'Rede' ) ) as $kind => $lab ) : ?>
			<?php if ( $rbr_partners[ $kind ] ) : ?>
				<h3 class="rbr-subtitle rbr-subtitle--sm" data-i18n="<?php echo esc_attr( $lab[0] ); ?>"><?php echo esc_html( $lab[1] ); ?></h3>
				<ul class="rbr-logogrid">
					<?php foreach ( $rbr_partners[ $kind ] as $i => $it ) : ?>
						<li data-aos="zoom-in" data-aos-delay="<?php echo (int) ( ( $i % 6 ) * 50 ); ?>">
							<?php if ( $it['url'] ) : ?><a href="<?php echo esc_url( $it['url'] ); ?>" target="_blank" rel="noopener" title="<?php echo esc_attr( $it['name'] ); ?>"><?php else : ?><span title="<?php echo esc_attr( $it['name'] ); ?>"><?php endif; ?>
								<?php if ( $it['logo'] ) : ?><img src="<?php echo esc_url( $it['logo'] ); ?>" alt="<?php echo esc_attr( $it['name'] ); ?>" loading="lazy"><?php else : ?><span class="rbr-wordmark"><?php echo esc_html( $it['name'] ); ?></span><?php endif; ?>
							<?php echo $it['url'] ? '</a>' : '</span>'; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		<?php endforeach; ?>
		<p class="text-center mt-4" data-aos="fade-up"><a class="btn rbr-btn-outline" href="#kontaktu"><span data-i18n="become_partner">Sai parseiru ka doadór</span> <i class="bi bi-arrow-right rbr-arrow" aria-hidden="true"></i></a></p>
	</div>
</section>

<!-- ═══ ISTÓRIA IMPAKTU ════════════════════════════════════════════════ -->
<?php if ( $rbr_impact ) : ?>
	<?php
	$imp_ph    = rbr_post_photos( $rbr_impact, 1 );
	$imp_quote = get_post_meta( $rbr_impact->ID, 'rbr_quote', true );
	$imp_who   = get_post_meta( $rbr_impact->ID, 'rbr_quote_who', true );
	?>
	<section id="istoria" class="rbr-impact" aria-labelledby="impact-title">
		<div class="container">
			<div class="row g-4 g-lg-5 align-items-center">
				<div class="col-lg-6" data-aos="fade-right">
					<p class="rbr-eyebrow rbr-eyebrow--light" data-i18n="impact_eyebrow">Istória impaktu</p>
					<h2 id="impact-title" class="rbr-title rbr-title--bar rbr-title--light"><?php echo esc_html( get_the_title( $rbr_impact ) ); ?></h2>
					<p><?php echo esc_html( has_excerpt( $rbr_impact ) ? $rbr_impact->post_excerpt : rbr_plain( $rbr_impact->post_content, 70 ) ); ?></p>
					<a class="btn rbr-btn-accent mt-2" href="<?php echo esc_url( get_permalink( $rbr_impact ) ); ?>"><span data-i18n="read_story">Lee istória tomak</span> <i class="bi bi-arrow-right rbr-arrow" aria-hidden="true"></i></a>
				</div>
				<div class="col-lg-6" data-aos="fade-left">
					<figure class="rbr-impact__media">
						<img src="<?php echo esc_url( $imp_ph ? $imp_ph[0]['src'] : rbr_img( 'placeholder-4.svg' ) ); ?>" alt="" loading="lazy">
						<?php if ( $imp_quote ) : ?>
							<figcaption class="rbr-impact__quote">
								<i class="bi bi-quote" aria-hidden="true"></i>
								<blockquote><?php echo esc_html( $imp_quote ); ?></blockquote>
								<?php if ( $imp_who ) : ?><cite>— <?php echo esc_html( $imp_who ); ?></cite><?php endif; ?>
							</figcaption>
						<?php endif; ?>
					</figure>
				</div>
			</div>
		</div>
	</section>
<?php endif; ?>

<!-- ═══ SEKRETARIADU ═══════════════════════════════════════════════════ -->
<section id="sekretariadu" class="rbr-sec" aria-labelledby="sek-title">
	<div class="container">
		<header class="rbr-sechead" data-aos="fade-up">
			<p class="rbr-eyebrow" data-i18n="sek_eyebrow">Ekipa</p>
			<h2 id="sek-title" class="rbr-title rbr-title--bar rbr-title--center" data-i18n="sek_title">Sekretariadu Rede ba Rai</h2>
		</header>
		<ul class="rbr-team">
			<?php foreach ( rbr_data( 'secretariat' ) as $i => $p ) : ?>
				<li class="rbr-person" data-aos="zoom-in-up" data-aos-delay="<?php echo (int) ( $i * 80 ); ?>">
					<span class="rbr-person__mark" aria-hidden="true"><?php echo esc_html( mb_substr( $p[0], 0, 1 ) ); ?></span>
					<h3 class="rbr-person__name"><?php echo esc_html( $p[0] ); ?></h3>
					<p class="rbr-person__role"><?php echo esc_html( $p[1] ); ?><br><span lang="en"><?php echo esc_html( $p[2] ); ?></span></p>
					<?php if ( $p[3] || $p[4] ) : ?>
						<div class="rbr-person__actions">
							<?php if ( $p[3] ) : ?>
								<a href="<?php echo esc_url( rbr_wa( $p[3] ) ); ?>" target="_blank" rel="noopener" aria-label="WhatsApp <?php echo esc_attr( $p[0] ); ?>"><i class="bi bi-whatsapp" aria-hidden="true"></i></a>
								<a href="tel:+670<?php echo esc_attr( $p[3] ); ?>" aria-label="Telefone <?php echo esc_attr( $p[0] ); ?>"><i class="bi bi-telephone-fill" aria-hidden="true"></i></a>
							<?php endif; ?>
							<?php if ( $p[4] ) : ?><a href="mailto:<?php echo esc_attr( antispambot( $p[4] ) ); ?>" aria-label="Email <?php echo esc_attr( $p[0] ); ?>"><i class="bi bi-envelope-fill" aria-hidden="true"></i></a><?php endif; ?>
						</div>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<!-- ═══ KONTAKTU & MAPA ════════════════════════════════════════════════ -->
<section id="kontaktu" class="rbr-sec rbr-sec--cream" aria-labelledby="contact-title">
	<div class="container">
		<header class="rbr-sechead" data-aos="fade-up">
			<p class="rbr-eyebrow" data-i18n="contact_eyebrow">Kontaktu &amp; partisipa</p>
			<h2 id="contact-title" class="rbr-title rbr-title--bar rbr-title--center" data-i18n="contact_title">Tama ba movimentu justisa rai</h2>
			<p data-i18n="join_p">Komunidade, ONG, doadór ka voluntáriu — ami hakarak rona husi ita.</p>
		</header>
		<div class="row g-4">
			<div class="col-lg-7" data-aos="fade-right">
				<form class="rbr-formcard" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="rbr_contact">
					<?php wp_nonce_field( 'rbr_contact', 'rbr_contact_nonce' ); ?>
					<input type="text" name="website" value="" tabindex="-1" autocomplete="off" class="d-none" aria-hidden="true">
					<div class="row g-3">
						<div class="col-sm-6">
							<label class="form-label" for="c_name"><span data-i18n="f_name">Naran</span> <span class="text-danger">*</span></label>
							<input class="form-control" id="c_name" name="rbr_name" required autocomplete="name">
						</div>
						<div class="col-sm-6">
							<label class="form-label" for="c_email">Email <span class="text-danger">*</span></label>
							<input class="form-control" id="c_email" type="email" name="rbr_email" required autocomplete="email">
						</div>
						<div class="col-12">
							<label class="form-label" for="c_org" data-i18n="f_org">Organizasaun</label>
							<input class="form-control" id="c_org" name="rbr_org" autocomplete="organization">
						</div>
						<div class="col-12">
							<label class="form-label" for="c_msg"><span data-i18n="f_msg">Mensajen</span> <span class="text-danger">*</span></label>
							<textarea class="form-control" id="c_msg" name="rbr_msg" rows="5" required></textarea>
						</div>
					</div>
					<button type="submit" class="btn rbr-btn-accent mt-4"><span data-i18n="send_msg">Haruka mensajen</span> <i class="bi bi-arrow-right rbr-arrow" aria-hidden="true"></i></button>
				</form>
			</div>
			<div class="col-lg-5" data-aos="fade-left">
				<div class="rbr-infocard">
					<ul class="rbr-infocard__list">
						<li><i class="bi bi-geo-alt" aria-hidden="true"></i><div><strong data-i18n="address">Enderesu</strong><span><?php echo nl2br( esc_html( rbr_opt( 'address' ) ) ); ?></span><a href="<?php echo esc_url( rbr_opt( 'maps_link' ) ); ?>" target="_blank" rel="noopener" data-i18n="open_maps">Loke iha Google Maps</a></div></li>
						<li><i class="bi bi-envelope" aria-hidden="true"></i><div><strong>Email</strong><a href="mailto:<?php echo esc_attr( antispambot( rbr_opt( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( rbr_opt( 'email' ) ) ); ?></a></div></li>
						<li><i class="bi bi-whatsapp" aria-hidden="true"></i><div><strong>WhatsApp</strong><a href="<?php echo esc_url( rbr_wa( rbr_opt( 'whatsapp_1' ) ) ); ?>" target="_blank" rel="noopener">+670 <?php echo esc_html( rbr_opt( 'whatsapp_1' ) ); ?></a><?php if ( rbr_opt( 'whatsapp_2' ) ) : ?><a href="<?php echo esc_url( rbr_wa( rbr_opt( 'whatsapp_2' ) ) ); ?>" target="_blank" rel="noopener">+670 <?php echo esc_html( rbr_opt( 'whatsapp_2' ) ); ?></a><?php endif; ?></div></li>
						<li><i class="bi bi-clock" aria-hidden="true"></i><div><strong data-i18n="hours">Oras servisu</strong><span><?php echo esc_html( rbr_opt( 'hours' ) ); ?></span></div></li>
					</ul>
					<?php if ( rbr_socials() ) : ?>
						<p class="rbr-infocard__follow" data-i18n="follow">Tuir ami</p>
						<div class="rbr-social">
							<?php foreach ( rbr_socials() as $s ) : ?><a href="<?php echo esc_url( $s['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $s['label'] ); ?>"><i class="bi <?php echo esc_attr( $s['icon'] ); ?>" aria-hidden="true"></i></a><?php endforeach; ?>
						</div>
					<?php endif; ?>
					<button type="button" class="btn rbr-btn-accent w-100 mt-3" data-bs-toggle="modal" data-bs-target="#rbrCaseModal"><i class="bi bi-megaphone-fill" aria-hidden="true"></i> <span data-i18n="cta_case">Hato'o Kazu</span></button>
				</div>
				<form class="rbr-newsletter" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="rbr_newsletter">
					<?php wp_nonce_field( 'rbr_newsletter', 'rbr_news_nonce' ); ?>
					<input type="text" name="website" value="" tabindex="-1" autocomplete="off" class="d-none" aria-hidden="true">
					<h3 data-i18n="newsletter">Newsletter</h3>
					<p data-i18n="newsletter_p">Simu notísia no publikasaun foun iha ita-nia email.</p>
					<div class="rbr-newsletter__row">
						<label class="visually-hidden" for="n_email">Email</label>
						<input class="form-control" id="n_email" type="email" name="rbr_email" placeholder="naran@email.com" required autocomplete="email">
						<button type="submit" class="btn rbr-btn-green" data-i18n="subscribe">Subskreve</button>
					</div>
				</form>
			</div>
		</div>

		<div class="rbr-map" data-aos="fade-up">
			<a class="rbr-map__open" href="<?php echo esc_url( rbr_opt( 'maps_link' ) ); ?>" target="_blank" rel="noopener"><span data-i18n="open_maps">Loke iha Google Maps</span> <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i></a>
			<iframe src="<?php echo esc_url( rbr_map_src() ); ?>" title="Mapa: Sekretariadu Rede ba Rai iha Fundasaun Haburas, Farol, Díli" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
		</div>
	</div>
</section>

<?php
get_footer();
