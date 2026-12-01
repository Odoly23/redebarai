<?php
/**
 * Kartaun publikasaun. $args: title, kind (key), kind_label, summary, langs, url, link (post), year, sample.
 *
 * @package rede-ba-rai
 */
defined( 'ABSPATH' ) || exit;
$a = wp_parse_args( $args, array( 'title' => '', 'kind' => 'advokasia', 'kind_label' => '', 'summary' => '', 'langs' => array( 'TET' ), 'url' => '', 'link' => '', 'year' => '' ) );
?>
<article class="rbr-doc" data-cat="<?php echo esc_attr( $a['kind'] ); ?>">
	<div class="rbr-doc__icon" aria-hidden="true"><i class="bi bi-file-earmark-pdf-fill"></i></div>
	<div class="rbr-doc__body">
		<p class="rbr-doc__cat"><?php echo esc_html( $a['kind_label'] ); ?><?php echo $a['year'] ? ', ' . esc_html( $a['year'] ) : ''; ?></p>
		<h3 class="rbr-doc__title"><?php if ( $a['link'] ) : ?><a href="<?php echo esc_url( $a['link'] ); ?>"><?php echo esc_html( $a['title'] ); ?></a><?php else : echo esc_html( $a['title'] ); endif; ?></h3>
		<?php if ( $a['summary'] ) : ?><p class="rbr-doc__sum"><?php echo esc_html( wp_trim_words( $a['summary'], 26 ) ); ?></p><?php endif; ?>
		<div class="rbr-doc__foot">
			<ul class="rbr-doc__langs" aria-label="Lian dokumentu"><?php foreach ( $a['langs'] as $l ) : ?><li><?php echo esc_html( $l ); ?></li><?php endforeach; ?></ul>
			<?php if ( $a['url'] ) : ?>
				<a class="rbr-doc__dl" href="<?php echo esc_url( $a['url'] ); ?>" target="_blank" rel="noopener"><i class="bi bi-download" aria-hidden="true"></i> <span data-i18n="download">Download PDF</span></a>
			<?php elseif ( $a['link'] ) : ?>
				<a class="rbr-doc__dl" href="<?php echo esc_url( $a['link'] ); ?>"><i class="bi bi-arrow-right" aria-hidden="true"></i> <span data-i18n="read_more">Lee kompletu</span></a>
			<?php else : ?>
				<span class="rbr-doc__soon" data-i18n="soon">Sei publika</span>
			<?php endif; ?>
		</div>
	</div>
</article>
