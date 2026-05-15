<?php

defined('ABSPATH') || exit;

add_action('admin_menu', function () {
	add_menu_page(
		'Berita',
		'Berita',
		'manage_options',
		'beritasatu-berita',
		'beritasatu_render_home_settings',
		'dashicons-media-text',
		59
	);

	add_submenu_page(
		'beritasatu-berita',
		'Berita - Home',
		'Home',
		'manage_options',
		'beritasatu-berita',
		'beritasatu_render_home_settings'
	);
});

add_action('admin_init', function () {
	register_setting(
		'beritasatu_home',
		'beritasatu_home_categories',
		array(
			'type' => 'array',
			'sanitize_callback' => 'beritasatu_sanitize_category_ids',
			'default' => array(),
		)
	);

	register_setting(
		'beritasatu_home',
		'beritasatu_footer_social',
		array(
			'type' => 'array',
			'sanitize_callback' => 'beritasatu_sanitize_social_links',
			'default' => array(),
		)
	);
});

function beritasatu_sanitize_category_ids($value)
{
	if (!is_array($value)) {
		return array();
	}

	$ids = array_values(array_filter(array_map('absint', $value)));
	if (empty($ids)) {
		return array();
	}

	$terms = get_terms(
		array(
			'taxonomy' => 'category',
			'include' => $ids,
			'hide_empty' => false,
			'fields' => 'ids',
		)
	);

	if (is_wp_error($terms) || empty($terms)) {
		return array();
	}

	$valid = array_map('absint', $terms);
	$valid_map = array_fill_keys($valid, true);

	$ordered = array();
	foreach ($ids as $id) {
		if (isset($valid_map[$id])) {
			$ordered[] = $id;
		}
	}

	return array_values(array_unique($ordered));
}

function beritasatu_sanitize_social_links($value)
{
	if (!is_array($value)) {
		return array();
	}

	$allowed = array('facebook', 'twitter', 'instagram', 'youtube', 'tiktok', 'whatsapp', 'linkedin');

	$out = array();
	foreach ($allowed as $key) {
		$raw = isset($value[$key]) ? $value[$key] : '';
		$raw = is_string($raw) ? trim($raw) : '';
		if ($raw === '') {
			continue;
		}
		$out[$key] = esc_url_raw($raw);
	}

	return $out;
}

function beritasatu_render_home_settings()
{
	if (!current_user_can('manage_options')) {
		return;
	}

	$selected = get_option('beritasatu_home_categories', array());
	if (!is_array($selected)) {
		$selected = array();
	}
	$selected = array_values(array_filter(array_map('absint', $selected)));

	$categories = get_terms(
		array(
			'taxonomy' => 'category',
			'hide_empty' => false,
			'orderby' => 'name',
			'order' => 'ASC',
		)
	);

	$social = get_option('beritasatu_footer_social', array());
	if (!is_array($social)) {
		$social = array();
	}

	?>
	<div class="wrap">
		<h1>Berita - Home</h1>

		<form method="post" action="options.php">
			<?php settings_fields('beritasatu_home'); ?>

			<table class="form-table" role="presentation">
				<tr>
					<th scope="row">Kategori di Home</th>
					<td>
						<fieldset>
							<legend class="screen-reader-text">Kategori di Home</legend>
							<p class="description">Pilih kategori yang akan ditampilkan sebagai section/card di halaman Home.</p>

							<?php if (is_wp_error($categories) || empty($categories)) : ?>
								<p>Tidak ada kategori.</p>
							<?php else : ?>
								<?php foreach ($categories as $cat) : ?>
									<label style="display:block; margin: 6px 0;">
										<input
											type="checkbox"
											name="beritasatu_home_categories[]"
											value="<?php echo esc_attr($cat->term_id); ?>"
											<?php checked(in_array((int) $cat->term_id, $selected, true)); ?>
										/>
										<?php echo esc_html($cat->name); ?>
									</label>
								<?php endforeach; ?>
							<?php endif; ?>
						</fieldset>
					</td>
				</tr>

				<tr>
					<th scope="row">Sosial Media Footer</th>
					<td>
						<p class="description">Isi link sosial media yang ingin ditampilkan di footer. Kosongkan jika tidak dipakai.</p>
						<table class="widefat striped" style="max-width: 820px;">
							<tbody>
								<tr>
									<td style="width: 180px;"><strong>Facebook</strong></td>
									<td><input class="regular-text" type="url" name="beritasatu_footer_social[facebook]" value="<?php echo esc_attr($social['facebook'] ?? ''); ?>" placeholder="https://facebook.com/..." /></td>
								</tr>
								<tr>
									<td><strong>Instagram</strong></td>
									<td><input class="regular-text" type="url" name="beritasatu_footer_social[instagram]" value="<?php echo esc_attr($social['instagram'] ?? ''); ?>" placeholder="https://instagram.com/..." /></td>
								</tr>
								<tr>
									<td><strong>Twitter / X</strong></td>
									<td><input class="regular-text" type="url" name="beritasatu_footer_social[twitter]" value="<?php echo esc_attr($social['twitter'] ?? ''); ?>" placeholder="https://x.com/..." /></td>
								</tr>
								<tr>
									<td><strong>YouTube</strong></td>
									<td><input class="regular-text" type="url" name="beritasatu_footer_social[youtube]" value="<?php echo esc_attr($social['youtube'] ?? ''); ?>" placeholder="https://youtube.com/..." /></td>
								</tr>
								<tr>
									<td><strong>TikTok</strong></td>
									<td><input class="regular-text" type="url" name="beritasatu_footer_social[tiktok]" value="<?php echo esc_attr($social['tiktok'] ?? ''); ?>" placeholder="https://tiktok.com/@..." /></td>
								</tr>
								<tr>
									<td><strong>WhatsApp</strong></td>
									<td><input class="regular-text" type="url" name="beritasatu_footer_social[whatsapp]" value="<?php echo esc_attr($social['whatsapp'] ?? ''); ?>" placeholder="https://wa.me/..." /></td>
								</tr>
								<tr>
									<td><strong>LinkedIn</strong></td>
									<td><input class="regular-text" type="url" name="beritasatu_footer_social[linkedin]" value="<?php echo esc_attr($social['linkedin'] ?? ''); ?>" placeholder="https://linkedin.com/..." /></td>
								</tr>
							</tbody>
						</table>
					</td>
				</tr>
			</table>

			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
