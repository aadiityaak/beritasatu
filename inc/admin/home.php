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
		$out[$key] = $raw === '' ? '' : esc_url_raw($raw);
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

	$social_defaults = array(
		'facebook' => 'https://facebook.com/',
		'instagram' => 'https://instagram.com/',
		'twitter' => 'https://x.com/',
		'youtube' => 'https://youtube.com/',
		'tiktok' => 'https://tiktok.com/',
		'whatsapp' => 'https://wa.me/',
		'linkedin' => 'https://linkedin.com/',
	);

	$social = get_option('beritasatu_footer_social', $social_defaults);
	if (!is_array($social)) {
		$social = array();
	}
	$social = wp_parse_args($social, $social_defaults);

	?>
	<div class="wrap">
		<h1>Berita - Home</h1>

		<form method="post" action="options.php">
			<?php settings_fields('beritasatu_home'); ?>

			<div class="card" style="max-width: 980px; padding: 12px 16px;">
				<h2 style="margin: 0 0 10px;">Kategori di Home</h2>
				<p class="description" style="margin: 0 0 10px;">Pilih kategori yang akan ditampilkan sebagai section/card di halaman Home.</p>

				<?php if (is_wp_error($categories) || empty($categories)) : ?>
					<p>Tidak ada kategori.</p>
				<?php else : ?>
					<div style="columns: 2; column-gap: 24px; max-width: 820px;">
						<?php foreach ($categories as $cat) : ?>
							<label style="display:block; break-inside: avoid; margin: 6px 0;">
								<input
									type="checkbox"
									name="beritasatu_home_categories[]"
									value="<?php echo esc_attr($cat->term_id); ?>"
									<?php checked(in_array((int) $cat->term_id, $selected, true)); ?>
								/>
								<?php echo esc_html($cat->name); ?>
							</label>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="card" style="max-width: 980px; padding: 12px 16px; margin-top: 14px;">
				<h2 style="margin: 0 0 10px;">Sosial Media Footer</h2>
				<p class="description" style="margin: 0 0 14px;">Default diisi ke halaman utama masing-masing platform. Ubah ke akun kamu, atau kosongkan untuk menyembunyikan.</p>

				<table class="form-table" role="presentation" style="margin-top: 0;">
					<tr>
						<th scope="row"><label for="bsu-social-facebook">Facebook</label></th>
						<td><input id="bsu-social-facebook" class="regular-text ltr" type="url" name="beritasatu_footer_social[facebook]" value="<?php echo esc_attr($social['facebook']); ?>" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="bsu-social-instagram">Instagram</label></th>
						<td><input id="bsu-social-instagram" class="regular-text ltr" type="url" name="beritasatu_footer_social[instagram]" value="<?php echo esc_attr($social['instagram']); ?>" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="bsu-social-twitter">Twitter / X</label></th>
						<td><input id="bsu-social-twitter" class="regular-text ltr" type="url" name="beritasatu_footer_social[twitter]" value="<?php echo esc_attr($social['twitter']); ?>" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="bsu-social-youtube">YouTube</label></th>
						<td><input id="bsu-social-youtube" class="regular-text ltr" type="url" name="beritasatu_footer_social[youtube]" value="<?php echo esc_attr($social['youtube']); ?>" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="bsu-social-tiktok">TikTok</label></th>
						<td><input id="bsu-social-tiktok" class="regular-text ltr" type="url" name="beritasatu_footer_social[tiktok]" value="<?php echo esc_attr($social['tiktok']); ?>" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="bsu-social-whatsapp">WhatsApp</label></th>
						<td><input id="bsu-social-whatsapp" class="regular-text ltr" type="url" name="beritasatu_footer_social[whatsapp]" value="<?php echo esc_attr($social['whatsapp']); ?>" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="bsu-social-linkedin">LinkedIn</label></th>
						<td><input id="bsu-social-linkedin" class="regular-text ltr" type="url" name="beritasatu_footer_social[linkedin]" value="<?php echo esc_attr($social['linkedin']); ?>" /></td>
					</tr>
				</table>
			</div>

			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
