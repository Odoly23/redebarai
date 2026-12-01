<?php
/**
 * Uma pájina: 8 seksaun Rede ba Rai.
 * (Ativu bainhira Configurações → Leitura → "Página inicial" ka ho post foun — tema uza fail ne'e nafatin.)
 *
 * @package rede-ba-rai
 */

defined( 'ABSPATH' ) || exit;
get_header();

/* Imajen fundu hero: ID husi Customizer, ka foto husi atividade foun, ka ezemplu. */
$rbr_hero = array();
foreach ( array_filter( array_map( 'absint', explode( ',', (string) rbr_opt( 'hero_images' ) ) ) ) as $rbr_id ) {
	$u = wp_get_attachment_image_url( $rbr_id, 'full' );
	if ( $u ) {
		$rbr_hero[] = $u;
	}
}
$rbr_activities = rbr_activity_query( 3 );
if ( ! $rbr_hero ) {
	foreach ( $rbr_activities as $p ) {
		$ph = rbr_post_photos( $p, 1 );
		if ( $ph ) {
			$rbr_hero[] = $ph[0]['src'];
		}
	}
}
if ( ! $rbr_hero ) {
	$rbr_hero = array( rbr_img( 'placeholder-1.svg' ), rbr_img( 'placeholder-2.svg' ), rbr_img( 'placeholder-3.svg' ) );
}
$rbr_stats = array(
	array( rbr_opt( 'stat_members' ), '', 'stat_members', 'Organizasaun Membru' ),
	array( rbr_opt( 'stat_munis' ), '', 'stat_munis', 'Munisípiu' ),
	array( rbr_opt( 'stat_cases' ), '+', 'stat_cases', 'Kazu Rai Dokumentadu' ),
	array( rbr_opt( 'stat_year' ), '', 'stat_year', "Tinan Hari'i (12 Marsu 2001)" ),
);
list( $rbr_members, $rbr_members_real ) = rbr_members();
$rbr_munis = array_values( array_unique( array_filter( wp_list_pluck( $rbr_members, 'muni' ) ) ) );
sort( $rbr_munis );
$rbr_focus_labels = array( 'kazu' => array( 'focus_kazu', 'Kazu' ), 'lei' => array( 'focus_lei', 'Lei & polítika' ), 'edukasaun' => array( 'focus_edu', 'Edukasaun' ) );
?>

<!-- 1. HERO + 6 SLOGAN -->
<section id="uma" class="rbr-hero" aria-labelledby="hero-title">
	<div id="rbrHeroBg" class="carousel slide carousel-fade rbr-hero__bg" data-bs-ride="carousel" data-bs-interval="6500" data-bs-pause="false" aria-hidden="true">
		<div class="carousel-inner">
			<?php foreach ( $rbr_hero as $i => $src ) : ?>
				<div class="carousel-item<?php echo 0 === $i ? ' active' : ''; ?>"><img src="<?php echo esc_url( $src ); ?>" alt=""<?php echo $i ? ' loading="lazy"' : ''; ?>></div>
			<?php endforeach; ?>
		</div>
	</div>
	<div class="rbr-hero__grid" aria-hidden="true"></div>

	<div class="container rbr-hero__inner">
		<div class="row align-items-center g-4">
			<div class="col-lg-7" data-aos="fade-up">
				<p class="rbr-hero__eyebrow"><span class="rbr-dot" aria-hidden="true"></span> <span data-i18n="hero_eyebrow">Vizaun Rede ba Rai</span></p>
				<h1 id="hero-title" class="rbr-hero__title" data-i18n="vision">Povu Timor-Leste ne’ebé moris nafatin ho direitu no asesu ba rai no hela fatin ne’ebé maka justu no sustentavel.</h1>
				<p class="rbr-hero__lead" data-i18n="hero_lead">Koligasaun sosiedade sivíl ne'ebé dezde 12 Marsu 2001 hakat hamutuk ho komunidade iha munisípiu 13 atu defende direitu ba rai no hela fatin.</p>
				<div class="rbr-hero__cta">
					<button type="button" class="btn rbr-btn-accent btn-lg" data-bs-toggle="modal" data-bs-target="#rbrCaseModal"><i class="bi bi-megaphone-fill" aria-hidden="true"></i> <span data-i18n="cta_case">Hato'o Kazu</span></button>
					<a class="btn rbr-btn-glass btn-lg" href="#kona-ba-ami"><span data-i18n="cta_about">Hatene liu kona-ba ami</span></a>
				</div>
			</div>
			<div class="col-lg-5 d-none d-lg-block">
				<div class="rbr-orbit" aria-hidden="true">
					<div class="rbr-orbit__ring"><?php for ( $i = 0; $i < 13; $i++ ) : ?><span style="--i: <?php echo (int) $i; ?>"></span><?php endfor; ?></div>
					<img src="<?php echo esc_url( rbr_img( 'logo-rbr.png' ) ); ?>" alt="" width="512" height="512" class="rbr-orbit__logo">
				</div>
			</div>
		</div>
	</div>

	<div class="rbr-ticker" data-aos="fade-up" data-aos-offset="0" aria-label="Slogan Rede ba Rai">
		<div class="rbr-ticker__track">
			<ul><?php foreach ( rbr_data( 'slogans' ) as $s ) : ?><li><?php echo esc_html( $s ); ?></li><?php endforeach; ?></ul>
			<ul aria-hidden="true"><?php foreach ( rbr_data( 'slogans' ) as $s ) : ?><li><?php echo esc_html( $s ); ?></li><?php endforeach; ?></ul>
		</div>
	</div>
</section>

<!-- 2. STATS -->
<section class="rbr-stats" aria-label="Estatístika">
	<div class="container">
		<ul class="rbr-stats__grid">
			<?php foreach ( $rbr_stats as $i => $s ) : ?>
				<li class="rbr-stat" data-aos="zoom-in" data-aos-delay="<?php echo (int) ( $i * 100 ); ?>">
					<span class="rbr-stat__num"><span data-count="<?php echo esc_attr( $s[0] ); ?>"><?php echo esc_html( $s[0] ); ?></span><?php echo esc_html( $s[1] ); ?></span>
					<span class="rbr-stat__label" data-i18n="<?php echo esc_attr( $s[2] ); ?>"><?php echo esc_html( $s[3] ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<!-- 3. KONA-BA AMI -->
<section id="kona-ba-ami" class="rbr-section" aria-labelledby="about-title">
	<div class="container">
		<div class="rbr-head">
			<h2 id="about-title" class="rbr-h2" data-i18n="about_title">Kona-ba Rede ba Rai</h2>
			<p class="rbr-lede" data-i18n="about_lede">Rede ba Rai moris iha 12 Marsu 2001, bainhira organizasaun sosiedade sivíl sira deside atu servisu hamutuk tanba kazu rai no despeju barak iha nasaun foun ida-ne'e.</p>
		</div>
		<div class="row g-4 g-lg-5 align-items-start">
			<div class="col-lg-6" data-aos="fade-right">
				<div class="rbr-symbol">
					<div class="rbr-symbol__stage" data-symbol-stage data-focus="all">
						<img src="<?php echo esc_url( rbr_img( 'logo-rbr.png' ) ); ?>" width="512" height="512" class="rbr-emblem" loading="lazy" alt="Simbolu Rede ba Rai: ai-to'os iha klaran, haleu husi ema sanulu-resin-tolu kaer liman malu.">
					</div>
					<div class="rbr-symbol__controls" role="group" aria-label="Simbolu">
						<button type="button" class="rbr-chip is-active" data-symbol="all" aria-pressed="true" data-i18n="sym_all">Simbolu tomak</button>
						<button type="button" class="rbr-chip" data-symbol="tree" aria-pressed="false">Ai-to'os</button>
						<button type="button" class="rbr-chip" data-symbol="ring" aria-pressed="false" data-i18n="sym_ring">Ema 13</button>
						<button type="button" class="rbr-chip" data-symbol="gender" aria-pressed="false" data-i18n="sym_gender">Feto 7 • Mane 6</button>
					</div>
					<div class="rbr-symbol__panel" aria-live="polite">
						<div data-symbol-text="all"><h3 data-i18n="sym_all_t">Simbolu ida, istória ida</h3><p data-i18n="sym_all_p">Ai-to'os iha klaran haleu husi ema 13 ne'ebé kaer liman malu. Hili parte ida atu lee nia signifikadu.</p></div>
						<div data-symbol-text="tree" hidden><h3 data-i18n="sym_tree_t">Ai-to'os: identidade kesi ba rai</h3><p data-i18n="sym_tree_p">Identidade nasionál no kultura Timor nian kesi metin ba rai. Ita la bele moris se abut la iha rai.</p></div>
						<div data-symbol-text="ring" hidden><h3 data-i18n="sym_ring_t">Ema 13: munisípiu 13</h3><p data-i18n="sym_ring_p">Ema 13 kaer liman malu reprezenta munisípiu 13 Timor-Leste — solidariedade rede husi Oé-Kusi to'o Lautein.</p></div>
						<div data-symbol-text="gender" hidden><h3 data-i18n="sym_gender_t">Feto 7, mane 6: igualidade</h3><p data-i18n="sym_gender_p">Feto hitu no mane neen hatudu prinsípiu igualidade jéneru. Feto-nia direitu ba rai mak sentrál ba ami-nia servisu.</p></div>
					</div>
				</div>
			</div>
			<div class="col-lg-6" data-aos="fade-left">
				<div id="vizaun-misaun" class="rbr-vm">
					<div class="rbr-vm__item rbr-vm__item--vision">
						<h3 data-i18n="vision_label">Vizaun</h3>
						<p class="rbr-vm__quote" data-i18n="vision">Povu Timor-Leste ne’ebé moris nafatin ho direitu no asesu ba rai no hela fatin ne’ebé maka justu no sustentavel.</p>
					</div>
					<div class="rbr-vm__item">
						<h3 data-i18n="mission_label">Misaun</h3>
						<p data-i18n="mission">Hametin komunidade sira, liuliu ema kiak no vulneravel, atu asesu no defende sira-nia direitu ba rai no hela fatin liuhusi akompañamentu kazu, monitorizasaun lei no polítika, no edukasaun legál.</p>
					</div>
				</div>
			</div>
		</div>
		<div id="valor" class="rbr-values">
			<h3 class="rbr-h3" data-i18n="values_title">Valor 9 ne'ebé matadalan ami</h3>
			<ul class="rbr-values__grid">
				<?php foreach ( rbr_data( 'values' ) as $i => $v ) : ?>
					<li class="rbr-value">
						<span class="rbr-value__name" data-i18n="value<?php echo (int) ( $i + 1 ); ?>"><?php echo esc_html( $v[0] ); ?></span>
						<span class="rbr-value__text" data-i18n="value<?php echo (int) ( $i + 1 ); ?>_t"><?php echo esc_html( $v[1] ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>

<!-- 4. PROGRAMA -->
<section id="programa" class="rbr-section rbr-section--green" aria-labelledby="prog-title">
	<div class="container">
		<div class="rbr-head">
			<h2 id="prog-title" class="rbr-h2" data-i18n="prog_title">Programa prioridade</h2>
			<p class="rbr-lede" data-i18n="prog_lede">Ekipa servisu tolu, kada ida lidera husi koordenadór sekretariadu no organizasaun membru ne'ebé servisu iha terenu.</p>
		</div>
		<div class="row g-3 g-lg-4">
			<?php foreach ( rbr_data( 'programs' ) as $i => $p ) : ?>
				<div class="col-md-6 col-lg-4">
					<article class="rbr-prog h-100" data-aos="fade-up" data-aos-delay="<?php echo (int) ( $i * 100 ); ?>">
						<i class="bi <?php echo esc_attr( $p['icon'] ); ?> rbr-prog__icon" aria-hidden="true"></i>
						<h3 class="rbr-prog__title" data-i18n="prog_<?php echo esc_attr( $p['id'] ); ?>"><?php echo esc_html( $p['title'] ); ?></h3>
						<p class="rbr-prog__sum" data-i18n="prog_<?php echo esc_attr( $p['id'] ); ?>_s"><?php echo esc_html( $p['summary'] ); ?></p>
						<p class="rbr-prog__lead"><span data-i18n="coordinator">Koordenadór</span>: <strong><?php echo esc_html( $p['lead'] ); ?></strong></p>
						<ul class="rbr-prog__team"><?php foreach ( $p['team'] as $org ) : ?><li><?php echo esc_html( $org ); ?></li><?php endforeach; ?></ul>
					</article>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- 5. MEMBRU & GOVERNANSA -->
<section id="membru" class="rbr-section" aria-labelledby="mem-title">
	<div class="container">
		<div class="rbr-head">
			<h2 id="mem-title" class="rbr-h2" data-i18n="mem_title">Diretóriu membru no governansa</h2>
			<p class="rbr-lede" data-i18n="mem_lede">Organizasaun membru 24 no membru individuál sira mak rede ne'e. Filtra tuir fokus servisu ka munisípiu.</p>
		</div>
		<div class="rbr-dir" data-directory>
			<div class="rbr-dir__filters">
				<div class="rbr-chips" role="group" aria-label="Fokus">
					<button type="button" class="rbr-chip is-active" data-dir-focus="all" aria-pressed="true" data-i18n="all">Hotu</button>
					<?php foreach ( $rbr_focus_labels as $k => $l ) : ?>
						<button type="button" class="rbr-chip" data-dir-focus="<?php echo esc_attr( $k ); ?>" aria-pressed="false" data-i18n="<?php echo esc_attr( $l[0] ); ?>"><?php echo esc_html( $l[1] ); ?></button>
					<?php endforeach; ?>
				</div>
				<?php if ( $rbr_munis ) : ?>
					<label class="rbr-select"><span class="visually-hidden" data-i18n="municipality">Munisípiu</span>
						<select class="form-select" data-dir-muni>
							<option value="all" data-i18n="all_munis">Munisípiu hotu</option>
							<?php foreach ( $rbr_munis as $m ) : ?><option value="<?php echo esc_attr( $m ); ?>"><?php echo esc_html( $m ); ?></option><?php endforeach; ?>
						</select>
					</label>
				<?php endif; ?>
				<p class="rbr-dir__count" aria-live="polite"><span data-dir-count><?php echo count( $rbr_members ); ?></span> <span data-i18n="members_shown">membru</span></p>
			</div>
			<ul class="rbr-dir__list">
				<?php foreach ( $rbr_members as $m ) : ?>
					<li class="rbr-member" data-focus="<?php echo esc_attr( implode( ' ', $m['focus'] ) ); ?>" data-muni="<?php echo esc_attr( $m['muni'] ); ?>">
						<?php if ( $m['logo'] ) : ?><img src="<?php echo esc_url( $m['logo'] ); ?>" alt="" class="rbr-member__logo" loading="lazy"><?php else : ?><span class="rbr-member__mark" aria-hidden="true"><?php echo esc_html( mb_substr( $m['name'], 0, 2 ) ); ?></span><?php endif; ?>
						<div>
							<h3 class="rbr-member__name"><?php if ( $m['url'] ) : ?><a href="<?php echo esc_url( $m['url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $m['name'] ); ?></a><?php else : echo esc_html( $m['name'] ); endif; ?></h3>
							<?php if ( $m['kind'] || $m['muni'] ) : ?><p class="rbr-member__meta"><?php echo esc_html( trim( $m['kind'] . ( $m['kind'] && $m['muni'] ? ', ' : '' ) . $m['muni'] ) ); ?></p><?php endif; ?>
							<ul class="rbr-member__focus">
								<?php foreach ( $m['focus'] as $f ) : if ( isset( $rbr_focus_labels[ $f ] ) ) : ?>
									<li class="is-<?php echo esc_attr( $f ); ?>" data-i18n="<?php echo esc_attr( $rbr_focus_labels[ $f ][0] ); ?>"><?php echo esc_html( $rbr_focus_labels[ $f ][1] ); ?></li>
								<?php endif; endforeach; ?>
							</ul>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
			<p class="rbr-empty" data-dir-empty hidden data-i18n="dir_empty">La iha membru ne'ebé tuir filtru ne'e.</p>
		</div>

		<div class="row g-3 g-lg-4 mt-4">
			<?php foreach ( rbr_data( 'membership' ) as $t ) : ?>
				<div class="col-md-4">
					<article class="rbr-kind h-100 rbr-kind--<?php echo esc_attr( $t[0] ); ?>">
						<i class="bi <?php echo esc_attr( $t[1] ); ?>" aria-hidden="true"></i>
						<h3 data-i18n="kind_<?php echo esc_attr( $t[0] ); ?>"><?php echo esc_html( $t[2] ); ?></h3>
						<p data-i18n="kind_<?php echo esc_attr( $t[0] ); ?>_t"><?php echo esc_html( $t[3] ); ?></p>
					</article>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="rbr-kuota">
			<i class="bi bi-cash-coin" aria-hidden="true"></i>
			<div>
				<h3 data-i18n="kuota_title">Sistema kuota (kontribuisaun membru)</h3>
				<p data-i18n="kuota_text">Membru Permanente selu kuota tinan-tinan. Kuota ne'e apoia operasaun sekretariadu, hametin independénsia rede, no hatudu kompromisu membru ba misaun Rede ba Rai.</p>
			</div>
		</div>

		<div class="rbr-taumatan" data-aos="zoom-in-up">
			<div class="row g-4 align-items-start">
				<div class="col-lg-5">
					<i class="bi bi-eye rbr-taumatan__icon" aria-hidden="true"></i>
					<h3 class="rbr-taumatan__title">Ekipa Tau Matan</h3>
					<p data-i18n="taumatan_p">Órgaun fiskalizasaun independente ne'ebé la depende ba sekretariadu. Ekipa Tau Matan haree katak rede la'o tuir ninia prinsípiu, atu membru no komunidade bele fiar ami.</p>
				</div>
				<div class="col-lg-7">
					<ul class="rbr-taumatan__list">
						<?php foreach ( rbr_data( 'tau_matan' ) as $i => $d ) : ?>
							<li><strong data-i18n="tm<?php echo (int) ( $i + 1 ); ?>"><?php echo esc_html( $d[0] ); ?></strong><span data-i18n="tm<?php echo (int) ( $i + 1 ); ?>_t"><?php echo esc_html( $d[1] ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- 6. ATIVIDADE & DOKUMENTASAUN KAMPU -->
<section id="atividade" class="rbr-section rbr-section--tint" aria-labelledby="act-title">
	<div class="container">
		<div class="rbr-head rbr-head--split">
			<div>
				<h2 id="act-title" class="rbr-h2" data-i18n="act_title">Atividade &amp; dokumentasaun kampu</h2>
				<p class="rbr-lede" data-i18n="act_lede">Atividade ida, foto lima: haree saida mak ami halo ho komunidade no saida mak ami hetan iha kampu.</p>
			</div>
			<?php $rbr_blog = get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/?post_type=post' ); ?>
			<a class="rbr-more" href="<?php echo esc_url( $rbr_blog ); ?>"><span data-i18n="act_all">Atividade hotu</span> <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
		</div>
		<div class="rbr-acts">
			<?php
			if ( $rbr_activities ) {
				foreach ( $rbr_activities as $p ) {
					get_template_part( 'template-parts/activity-card', null, array( 'post' => $p ) );
				}
			} else {
				foreach ( rbr_fallback_activities() as $f ) {
					get_template_part( 'template-parts/activity-card', null, array( 'fallback' => $f ) );
				}
			}
			?>
		</div>

		<div class="rbr-social">
			<div class="row g-3 g-lg-4 align-items-stretch">
				<div class="col-lg-5">
					<div class="rbr-social__card h-100">
						<h3 data-i18n="social_title">Tuir ami no ko'alia ho ami</h3>
						<p data-i18n="social_p">Atualizasaun husi kampu, vídeu advokasia no foto atividade.</p>
						<?php if ( rbr_socials() ) : ?>
							<ul class="rbr-social__links">
								<?php foreach ( rbr_socials() as $s ) : ?><li><a href="<?php echo esc_url( $s['url'] ); ?>" target="_blank" rel="noopener"><i class="bi <?php echo esc_attr( $s['icon'] ); ?>" aria-hidden="true"></i> <?php echo esc_html( $s['label'] ); ?></a></li><?php endforeach; ?>
							</ul>
						<?php endif; ?>
						<p class="rbr-social__hot" data-i18n="hotline">WhatsApp hotline sekretariadu</p>
						<div class="d-grid gap-2">
							<a class="btn rbr-btn-wa" href="<?php echo esc_url( rbr_wa( rbr_opt( 'whatsapp_1' ) ) ); ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp" aria-hidden="true"></i> +670 <?php echo esc_html( rbr_opt( 'whatsapp_1' ) ); ?></a>
							<?php if ( rbr_opt( 'whatsapp_2' ) ) : ?>
								<a class="btn rbr-btn-wa rbr-btn-wa--outline" href="<?php echo esc_url( rbr_wa( rbr_opt( 'whatsapp_2' ) ) ); ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp" aria-hidden="true"></i> +670 <?php echo esc_html( rbr_opt( 'whatsapp_2' ) ); ?></a>
							<?php endif; ?>
						</div>
					</div>
				</div>
				<div class="col-lg-7">
					<div class="rbr-fb" data-fb-embed="<?php echo esc_url( rbr_opt( 'facebook' ) ); ?>">
						<div class="rbr-fb__fallback">
							<i class="bi bi-facebook" aria-hidden="true"></i>
							<p class="rbr-fb__title">Facebook Rede ba Rai</p>
							<p data-i18n="fb_p">Feed Facebook la karrega automátiku atu poupa ita-nia kuota internet.</p>
							<?php if ( rbr_opt( 'facebook' ) ) : ?>
								<div class="d-flex flex-wrap justify-content-center gap-2">
									<button type="button" class="btn rbr-btn-light" data-fb-load><span data-i18n="fb_load">Hatudu feed</span></button>
									<a class="btn rbr-btn-glass" href="<?php echo esc_url( rbr_opt( 'facebook' ) ); ?>" target="_blank" rel="noopener" data-i18n="fb_open">Loke iha Facebook</a>
								</div>
							<?php else : ?>
								<p class="small mb-0" data-i18n="fb_soon">Pájina Facebook sei liga iha ne'e.</p>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- 7. PUBLIKASAUN + LEI 13/2017 -->
<?php $rbr_docs = rbr_publication_posts( 6 ); ?>
<section id="publikasaun" class="rbr-section" aria-labelledby="pub-title">
	<div class="container">
		<div class="rbr-head rbr-head--split">
			<div>
				<h2 id="pub-title" class="rbr-h2" data-i18n="pub_title">Pustaka publikasaun</h2>
				<p class="rbr-lede" data-i18n="pub_lede">Submisaun, relatóriu no info sheet peskiza. Download PDF; lian dokumentu marka ho TET, PT ka EN.</p>
			</div>
		</div>
		<div class="row g-4">
			<div class="col-lg-8">
				<div class="rbr-chips mb-3" role="group" aria-label="Kategoria">
					<button type="button" class="rbr-chip is-active" data-doc-cat="all" aria-pressed="true" data-i18n="all">Hotu</button>
					<button type="button" class="rbr-chip" data-doc-cat="submisaun" aria-pressed="false">Submisaun Komisaun C / OJE</button>
					<button type="button" class="rbr-chip" data-doc-cat="cedaw" aria-pressed="false">Relatóriu UN CEDAW</button>
					<button type="button" class="rbr-chip" data-doc-cat="peskiza" aria-pressed="false">Info Sheet / Peskiza</button>
					<button type="button" class="rbr-chip" data-doc-cat="advokasia" aria-pressed="false">Advokasia</button>
				</div>
				<div class="rbr-docs" data-doc-list>
					<?php
					if ( $rbr_docs ) {
						foreach ( $rbr_docs as $d ) {
							$k = rbr_doc_kind( $d->post_title );
							get_template_part( 'template-parts/doc-card', null, array(
								'title'      => get_the_title( $d ),
								'kind'       => $k[0],
								'kind_label' => $k[1],
								'summary'    => has_excerpt( $d ) ? $d->post_excerpt : rbr_plain( $d->post_content, 30 ),
								'langs'      => rbr_post_langs( $d ),
								'url'        => rbr_post_pdf( $d ),
								'link'       => get_permalink( $d ),
								'year'       => get_the_date( 'Y', $d ),
							) );
						}
					} else {
						get_template_part( 'template-parts/doc-card', null, array( 'title' => 'Submisaun ba Komisaun C Parlamentu Nasionál kona-ba OJE', 'kind' => 'submisaun', 'kind_label' => 'Submisaun Komisaun C / OJE', 'langs' => array( 'TET' ) ) );
						get_template_part( 'template-parts/doc-card', null, array( 'title' => 'Relatóriu paralelu ba UN CEDAW: direitu feto ba rai', 'kind' => 'cedaw', 'kind_label' => 'Relatóriu UN CEDAW', 'langs' => array( 'EN', 'PT' ) ) );
						get_template_part( 'template-parts/doc-card', null, array( 'title' => 'Info sheet husi relatóriu peskiza', 'kind' => 'peskiza', 'kind_label' => 'Info Sheet / Peskiza', 'langs' => array( 'TET', 'EN' ) ) );
					}
					?>
				</div>
				<p class="rbr-empty" data-doc-empty hidden data-i18n="doc_empty">Seidauk iha publikasaun iha kategoria ne'e.</p>
			</div>
			<div class="col-lg-4"><?php get_template_part( 'template-parts/land-law' ); ?></div>
		</div>
	</div>
</section>

<!-- 8. SEKRETARIADU & SENTRU PENGADUAN -->
<section id="sekretariadu" class="rbr-section rbr-section--tint" aria-labelledby="sek-title">
	<div class="container">
		<div class="rbr-head">
			<h2 id="sek-title" class="rbr-h2" data-i18n="sek_title">Sekretariadu &amp; sentru pengaduan kazu</h2>
			<p class="rbr-lede" data-i18n="sek_lede">Ekipa ki'ik ne'ebé koordena rede loron-loron no simu pengaduan kazu rai husi komunidade.</p>
		</div>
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

		<div class="rbr-desk">
			<div class="rbr-desk__info">
				<h3 class="rbr-desk__title" data-i18n="desk_title">Iha problema rai ka hela fatin?</h3>
				<p data-i18n="desk_p">Hato'o kazu liuhusi formuláriu, WhatsApp ka mai diretamente ba sekretariadu. Ekipa Kazu sei akompaña ita.</p>
				<address class="rbr-desk__addr"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i><span><?php echo nl2br( esc_html( rbr_opt( 'address' ) ) ); ?></span></address>
				<p class="rbr-desk__hours"><i class="bi bi-clock" aria-hidden="true"></i> <?php echo esc_html( rbr_opt( 'hours' ) ); ?></p>
				<div class="d-grid d-sm-flex gap-2">
					<button type="button" class="btn rbr-btn-accent btn-lg" data-bs-toggle="modal" data-bs-target="#rbrCaseModal"><i class="bi bi-megaphone-fill" aria-hidden="true"></i> <span data-i18n="cta_case">Hato'o Kazu</span></button>
					<a class="btn rbr-btn-wa btn-lg" href="<?php echo esc_url( rbr_wa( rbr_opt( 'whatsapp_2' ) ? rbr_opt( 'whatsapp_2' ) : rbr_opt( 'whatsapp_1' ) ) ); ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp" aria-hidden="true"></i> WhatsApp</a>
				</div>
			</div>
			<div class="rbr-desk__map" data-map-src="<?php echo esc_url( rbr_map_embed() ); ?>">
				<button type="button" class="rbr-map-load" data-map-load><i class="bi bi-map" aria-hidden="true"></i><span data-i18n="map_load">Hatudu mapa</span><small>Farol, Díli</small></button>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
