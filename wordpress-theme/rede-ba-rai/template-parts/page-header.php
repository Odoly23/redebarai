<?php
/**
 * Kabesallu pájina laran. $args: title, intro, crumbs (array [label, url]).
 *
 * @package rede-ba-rai
 */
defined( 'ABSPATH' ) || exit;
$a = wp_parse_args( $args, array( 'title' => '', 'intro' => '', 'crumbs' => array() ) );
?>
<header class="rbr-pagehead">
	<div class="container">
		<nav aria-label="Dalan">
			<ol class="breadcrumb rbr-breadcrumb">
				<li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" data-i18n="nav_home">Uma Pájina</a></li>
				<?php foreach ( $a['crumbs'] as $c ) : ?>
					<li class="breadcrumb-item"><a href="<?php echo esc_url( $c[1] ); ?>"><?php echo esc_html( $c[0] ); ?></a></li>
				<?php endforeach; ?>
				<li class="breadcrumb-item active" aria-current="page"><?php echo esc_html( wp_trim_words( $a['title'], 8 ) ); ?></li>
			</ol>
		</nav>
		<h1 class="rbr-pagehead__title"><?php echo esc_html( $a['title'] ); ?></h1>
		<?php if ( $a['intro'] ) : ?><p class="rbr-pagehead__intro"><?php echo esc_html( $a['intro'] ); ?></p><?php endif; ?>
	</div>
</header>
