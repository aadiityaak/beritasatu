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
										<a class="bs-social-link" href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr(ucfirst($platform)); ?>">
											<span class="visually-hidden"><?php echo esc_html(ucfirst($platform)); ?></span>
											<?php if ($platform === 'facebook') : ?>
												<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
													<path d="M14 9h3V6h-3c-2.2 0-4 1.8-4 4v3H7v3h3v6h3v-6h3l1-3h-4v-3c0-.55.45-1 1-1Z" fill="currentColor" />
												</svg>
											<?php elseif ($platform === 'instagram') : ?>
												<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
													<path d="M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5Z" stroke="currentColor" stroke-width="2" />
													<path d="M12 16a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z" stroke="currentColor" stroke-width="2" />
													<path d="M17.5 6.5h.01" stroke="currentColor" stroke-width="3" stroke-linecap="round" />
												</svg>
											<?php elseif ($platform === 'twitter') : ?>
												<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
													<path d="M18 2h3l-7.5 8.6L22 22h-6l-5-6.6L5 22H2l8.1-9.3L2 2h6l4.6 6L18 2Z" fill="currentColor" />
												</svg>
											<?php elseif ($platform === 'youtube') : ?>
												<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
													<path d="M21.6 7.2a3 3 0 0 0-2.1-2.1C17.9 4.7 12 4.7 12 4.7s-5.9 0-7.5.4A3 3 0 0 0 2.4 7.2 31.2 31.2 0 0 0 2 12a31.2 31.2 0 0 0 .4 4.8 3 3 0 0 0 2.1 2.1c1.6.4 7.5.4 7.5.4s5.9 0 7.5-.4a3 3 0 0 0 2.1-2.1A31.2 31.2 0 0 0 22 12a31.2 31.2 0 0 0-.4-4.8Z" fill="currentColor" opacity="0.18" />
													<path d="M10 9.5v5l5-2.5-5-2.5Z" fill="currentColor" />
													<path d="M21.6 7.2a3 3 0 0 0-2.1-2.1C17.9 4.7 12 4.7 12 4.7s-5.9 0-7.5.4A3 3 0 0 0 2.4 7.2 31.2 31.2 0 0 0 2 12a31.2 31.2 0 0 0 .4 4.8 3 3 0 0 0 2.1 2.1c1.6.4 7.5.4 7.5.4s5.9 0 7.5-.4a3 3 0 0 0 2.1-2.1A31.2 31.2 0 0 0 22 12a31.2 31.2 0 0 0-.4-4.8Z" stroke="currentColor" stroke-width="1.4" />
												</svg>
											<?php elseif ($platform === 'tiktok') : ?>
												<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
													<path d="M14 3v10.2a3.8 3.8 0 1 1-3.3-3.8V6.2A7 7 0 1 0 17 13V8.1c1.3.9 2.8 1.4 4 1.5V6.6c-2.1-.3-4.2-1.8-5-3.6H14Z" fill="currentColor" />
												</svg>
											<?php elseif ($platform === 'whatsapp') : ?>
												<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
													<path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Z" fill="currentColor" opacity="0.18" />
													<path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Z" stroke="currentColor" stroke-width="1.4" />
													<path d="M9.4 7.8c.2-.4.4-.4.7-.4h.6c.2 0 .4 0 .6.4l.8 1.9c.1.3.1.5 0 .7l-.5.6c-.2.2-.1.5 0 .7a7.9 7.9 0 0 0 3.6 3.2c.3.1.5.1.7-.1l.8-.9c.2-.2.4-.2.6-.1l2 .9c.2.1.3.3.3.5 0 1.1-.6 2.1-1.7 2.5-1 .4-2.7.3-4.9-1-2.6-1.6-4.6-4.1-5.3-6.4-.6-1.9-.2-3.2.3-4Z" fill="currentColor" />
												</svg>
											<?php elseif ($platform === 'linkedin') : ?>
												<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
													<path d="M4 3.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5ZM3 9h2.2c.4 0 .8.3.8.8V21H3V9Zm6 0h2.1c.4 0 .8.3.8.8v1c.6-1 1.7-2 3.7-2 2.8 0 4.4 1.7 4.4 5.3V21H17v-6.1c0-1.9-.7-3-2.2-3-1.2 0-2 .8-2.3 1.6-.1.3-.1.7-.1 1.1V21H9V9Z" fill="currentColor" />
												</svg>
											<?php endif; ?>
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
