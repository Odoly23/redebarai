<?php
/**
 * Lightbox global (Modal + Carousel). rbr-app.js prenche slide sira.
 *
 * @package rede-ba-rai
 */
defined( 'ABSPATH' ) || exit;
?>
<div class="modal fade rbr-lightbox" id="rbrLightbox" tabindex="-1" aria-labelledby="rbrLightboxTitle" aria-hidden="true">
	<div class="modal-dialog modal-xl modal-dialog-centered modal-fullscreen-lg-down">
		<div class="modal-content">
			<div class="rbr-lightbox__bar">
				<p class="rbr-lightbox__title" id="rbrLightboxTitle" data-lb-title></p>
				<span class="rbr-lightbox__count" data-lb-count aria-live="polite">1 / 5</span>
				<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Taka"></button>
			</div>
			<div id="rbrLightboxCarousel" class="carousel slide" data-bs-touch="true" data-bs-interval="false">
				<div class="carousel-inner" data-lb-slides></div>
				<button class="carousel-control-prev" type="button" data-bs-target="#rbrLightboxCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="visually-hidden">Molok</span></button>
				<button class="carousel-control-next" type="button" data-bs-target="#rbrLightboxCarousel" data-bs-slide="next"><span class="carousel-control-next-icon" aria-hidden="true"></span><span class="visually-hidden">Tuir mai</span></button>
			</div>
		</div>
	</div>
</div>
