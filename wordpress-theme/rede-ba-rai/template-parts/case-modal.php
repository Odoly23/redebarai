<?php
/**
 * Modal pengaduan kazu rai → admin-post.php?action=rbr_case.
 *
 * @package rede-ba-rai
 */
defined( 'ABSPATH' ) || exit;
$rbr_wa_case = rbr_opt( 'whatsapp_2' ) ? rbr_opt( 'whatsapp_2' ) : rbr_opt( 'whatsapp_1' );
?>
<div class="modal fade rbr-modal" id="rbrCaseModal" tabindex="-1" aria-labelledby="rbrCaseModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg modal-dialog-scrollable modal-fullscreen-sm-down">
		<form class="modal-content" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="rbr_case">
			<?php wp_nonce_field( 'rbr_case', 'rbr_case_nonce' ); ?>
			<input type="text" name="website" value="" tabindex="-1" autocomplete="off" class="d-none" aria-hidden="true">
			<div class="modal-header">
				<div>
					<h2 class="modal-title" id="rbrCaseModalLabel" data-i18n="case_title">Hato'o kazu rai ka hela fatin</h2>
					<p class="mb-0 small" data-i18n="case_intro">Ekipa Kazu sei lee no kontaktu fila fali ita. Informasaun ne'e konfidensiál.</p>
				</div>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Taka"></button>
			</div>
			<div class="modal-body">
				<div class="row g-3">
					<div class="col-md-6">
						<label class="form-label" for="rbr_name" data-i18n="case_f_name">Ita-nia naran (bele la hakerek)</label>
						<input class="form-control" type="text" id="rbr_name" name="rbr_name" autocomplete="name">
					</div>
					<div class="col-md-6">
						<label class="form-label" for="rbr_tel" data-i18n="case_f_phone">Telefone / WhatsApp</label>
						<input class="form-control" type="tel" id="rbr_tel" name="rbr_tel" inputmode="tel" autocomplete="tel" placeholder="77xx xxxx" required>
					</div>
					<div class="col-md-6">
						<label class="form-label" for="rbr_muni" data-i18n="case_f_municipality">Munisípiu</label>
						<select class="form-select" id="rbr_muni" name="rbr_muni" required>
							<option value="">—</option>
							<?php foreach ( array_merge( rbr_data( 'municipalities' ), array( 'Ataúru' ) ) as $m ) : ?>
								<option value="<?php echo esc_attr( $m ); ?>"><?php echo esc_html( $m ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="col-md-6">
						<label class="form-label" for="rbr_suku" data-i18n="case_f_suku">Suku / aldeia</label>
						<input class="form-control" type="text" id="rbr_suku" name="rbr_suku">
					</div>
					<div class="col-12">
						<label class="form-label" for="rbr_type" data-i18n="case_f_case_type">Kazu saida</label>
						<select class="form-select" id="rbr_type" name="rbr_type" required>
							<option value="">—</option>
							<?php foreach ( rbr_data( 'case_types' ) as $k => $label ) : ?>
								<option value="<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $label ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="col-12">
						<label class="form-label" for="rbr_desc" data-i18n="case_f_description">Konta badak kona-ba kazu</label>
						<textarea class="form-control" id="rbr_desc" name="rbr_desc" rows="4" minlength="10" required placeholder="Família hira afetadu, sé mak involve, no buat saida mak akontese."></textarea>
					</div>
					<div class="col-12">
						<div class="form-check rbr-check">
							<input class="form-check-input" type="checkbox" id="rbr_consent" name="rbr_consent" value="1" required>
							<label class="form-check-label" for="rbr_consent" data-i18n="case_f_consent">Ha'u konkorda Ekipa Kazu Rede ba Rai kontaktu ha'u kona-ba kazu ne'e.</label>
						</div>
					</div>
				</div>
				<aside class="rbr-modal__direct">
					<i class="bi bi-whatsapp" aria-hidden="true"></i>
					<p class="mb-0"><span data-i18n="case_direct">Prefere ko'alia diretamente? WhatsApp Ekipa Kazu:</span>
						<a href="<?php echo esc_url( rbr_wa( $rbr_wa_case ) ); ?>" target="_blank" rel="noopener">+670 <?php echo esc_html( $rbr_wa_case ); ?></a></p>
				</aside>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn rbr-btn-ghost" data-bs-dismiss="modal" data-i18n="cancel">Kansela</button>
				<button type="submit" class="btn rbr-btn-accent"><i class="bi bi-send-fill" aria-hidden="true"></i> <span data-i18n="case_submit">Haruka kazu</span></button>
			</div>
		</form>
	</div>
</div>
