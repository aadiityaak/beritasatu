<?php

defined('ABSPATH') || exit;

add_action('after_setup_theme', function () {
	remove_action('wsbase_footer', 'wsbase_add_footer');
	add_action('wsbase_footer', 'beritasatu_custom_footer', 5);
}, 20);

function beritasatu_custom_footer()
{
	if (class_exists('FLBuilder') && class_exists('FLThemeBuilderLoader')) {
		return;
	}

	if (function_exists('elementor_theme_do_location')) {
		if (elementor_theme_do_location('footer')) {
			return;
		}
	}

	$container = get_theme_mod('wsbase_container_type', 'container');

	$custom_social = get_option('beritasatu_footer_social', array());
	if (!is_array($custom_social)) {
		$custom_social = array();
	}

	$social_links = array(
		'facebook' => $custom_social['facebook'] ?? get_theme_mod('wsbase_facebook', ''),
		'instagram' => $custom_social['instagram'] ?? get_theme_mod('wsbase_instagram', ''),
		'twitter' => $custom_social['twitter'] ?? get_theme_mod('wsbase_twitter', ''),
		'youtube' => $custom_social['youtube'] ?? '',
		'tiktok' => $custom_social['tiktok'] ?? '',
		'whatsapp' => $custom_social['whatsapp'] ?? '',
		'linkedin' => $custom_social['linkedin'] ?? get_theme_mod('wsbase_linkedin', ''),
	);

	$categories = get_terms(
		array(
			'taxonomy' => 'category',
			'hide_empty' => true,
			'number' => 6,
			'orderby' => 'count',
			'order' => 'DESC',
		)
	);
	?>
	<div class="wrapper-footer bs-footer" id="wrapper-footer">
		<footer class="site-footer" id="colophon">
			<div class="bs-footer-top">
				<div class="<?php echo esc_attr($container); ?>">
					<div class="bs-footer-newsletter">
						<div class="bs-footer-newsletter-text">
							<div class="bs-footer-newsletter-title">Dapatkan update berita terbaru</div>
							<div class="bs-footer-newsletter-desc">Berlangganan untuk menerima ringkasan berita pilihan.</div>
						</div>
						<form class="bs-footer-form" action="<?php echo esc_url(home_url('/')); ?>" method="get">
							<label class="visually-hidden" for="bsu-footer-email">Email</label>
							<input id="bsu-footer-email" class="bs-footer-input" type="email" name="email" placeholder="Masukkan email" />
							<button class="bs-footer-btn" type="submit">Subscribe</button>
						</form>
					</div>
				</div>
			</div>

			<div class="bs-footer-main">
				<div class="<?php echo esc_attr($container); ?>">
					<div class="bs-footer-grid">
						<div class="bs-footer-col bs-footer-brand">
							<div class="bs-footer-logo">
								<?php if (!has_custom_logo()) : ?>
									<a class="bs-footer-brand-link" href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a>
								<?php else : ?>
									<?php the_custom_logo(); ?>
								<?php endif; ?>
							</div>
							<p class="bs-footer-desc"><?php echo esc_html(get_bloginfo('description')); ?></p>

							<?php if (!empty(array_filter($social_links))) : ?>
								<div class="bs-footer-social">
									<?php foreach ($social_links as $platform => $url) : ?>
										<?php if (!$url) : ?>
											<?php continue; ?>
										<?php endif; ?>
										<a class="bs-social-link" href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener noreferrer">
											<span class="bs-social-label"><?php echo esc_html(ucfirst($platform)); ?></span>
										</a>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>

						<div class="bs-footer-col">
							<div class="bs-footer-title">Menu</div>
							<?php
							wp_nav_menu(
								array(
									'theme_location' => 'footer',
									'container' => false,
									'menu_class' => 'bs-footer-menu',
									'depth' => 1,
									'fallback_cb' => false,
								)
							);
							?>
						</div>

						<div class="bs-footer-col">
							<div class="bs-footer-title">Kategori</div>
							<?php if (!is_wp_error($categories) && !empty($categories)) : ?>
								<ul class="bs-footer-menu">
									<?php foreach ($categories as $cat) : ?>
										<li>
											<a href="<?php echo esc_url(get_category_link($cat->term_id)); ?>"><?php echo esc_html($cat->name); ?></a>
										</li>
									<?php endforeach; ?>
								</ul>
							<?php else : ?>
								<ul class="bs-footer-menu">
									<li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
								</ul>
							<?php endif; ?>
						</div>

						<div class="bs-footer-col">
							<div class="bs-footer-title">Kontak</div>
							<ul class="bs-footer-menu">
								<li><a href="mailto:<?php echo esc_attr(get_option('admin_email')); ?>"><?php echo esc_html(get_option('admin_email')); ?></a></li>
								<li><a href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html(home_url('/')); ?></a></li>
							</ul>
						</div>
					</div>
				</div>
			</div>

			<div class="bs-footer-bottom">
				<div class="<?php echo esc_attr($container); ?>">
					<div class="bs-footer-bottom-inner">
						<div class="bs-footer-copy">
							<?php
							if (function_exists('wsbase_site_info')) {
								wsbase_site_info();
							} else {
								$year = date('Y');
								echo esc_html('Copyright ' . $year . ' © ' . get_bloginfo('name') . '.');
							}
							?>
						</div>
						<div class="bs-footer-bottom-links">
							<?php
							wp_nav_menu(
								array(
									'theme_location' => 'footer-bottom',
									'container' => false,
									'menu_class' => 'bs-footer-bottom-menu',
									'depth' => 1,
									'fallback_cb' => false,
								)
							);
							?>
						</div>
					</div>
				</div>
			</div>
		</footer>
	</div>
	<?php
}
