<?php

defined('ABSPATH') || exit;

add_action('after_setup_theme', function () {
	remove_action('wsbase_header', 'wsbase_add_navbar');
	add_action('wsbase_header', 'beritasatu_custom_header', 5);
}, 20);

function beritasatu_custom_header()
{
	if (class_exists('FLBuilder') && class_exists('FLThemeBuilderLoader')) {
		return;
	}

	if (function_exists('elementor_theme_do_location')) {
		if (elementor_theme_do_location('header')) {
			return;
		}
	}

	$container = get_theme_mod('wsbase_container_type', 'container');

	$menu_args = array(
		'theme_location' => 'primary',
		'container' => false,
		'menu_class' => 'navbar-nav bs-nav-menu',
		'fallback_cb' => '',
		'menu_id' => 'main-menu',
		'depth' => 2,
	);

	if (class_exists('wsbase_WP_Bootstrap_Navwalker')) {
		$menu_args['walker'] = new wsbase_WP_Bootstrap_Navwalker();
	}
?>
	<header id="wrapper-navbar" class="bs-header bg-white">
		<a class="visually-hidden-focusable" href="#content"><?php esc_html_e('Skip to content', 'wsbase'); ?></a>

		<div class="bs-header-top">
			<div class="<?php echo esc_attr($container); ?>">
				<div class="bs-header-top-inner">
					<div class="bs-brand">
						<button
							class="navbar-toggler bs-menu-toggle"
							type="button"
							data-bs-toggle="offcanvas"
							data-bs-target="#bsuOffcanvasNav"
							aria-controls="bsuOffcanvasNav"
							aria-label="<?php esc_attr_e('Toggle navigation', 'wsbase'); ?>">
							<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
								<path d="M4 5h16" />
								<path d="M4 12h16" />
								<path d="M4 19h16" />
							</svg>
						</button>

						<?php if (!has_custom_logo()) : ?>
							<a class="bs-brand-link" href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a>
						<?php else : ?>
							<?php the_custom_logo(); ?>
						<?php endif; ?>
					</div>

					<form class="bs-search bs-search--desktop" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
						<label class="visually-hidden" for="bs-search-input-desktop"><?php esc_html_e('Search', 'wsbase'); ?></label>
						<input
							id="bs-search-input-desktop"
							class="bs-search-input"
							type="search"
							name="s"
							placeholder="Berita apa yang ingin anda baca hari ini?"
							value="<?php echo esc_attr(get_search_query()); ?>"
							autocomplete="off" />
						<button class="bs-search-btn" type="submit">CARI</button>
					</form>

					<div class="bs-actions">
						<button
							class="bs-icon-btn bs-search-toggle"
							type="button"
							data-bs-toggle="collapse"
							data-bs-target="#bsuSearchCollapse"
							aria-controls="bsuSearchCollapse"
							aria-expanded="false"
							aria-label="<?php esc_attr_e('Search', 'wsbase'); ?>">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
								<path d="M11 19a8 8 0 1 1 0-16 8 8 0 0 1 0 16Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
								<path d="M21 21l-4.35-4.35" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
							</svg>
						</button>

						<a class="bs-login-btn" href="<?php echo esc_url(wp_login_url()); ?>">
							<svg class="bs-login-ico" width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
								<path d="M20 21a8 8 0 1 0-16 0" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
								<path d="M12 13a4 4 0 1 0-4-4 4 4 0 0 0 4 4Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
							</svg>
							<span class="bs-login-text">Masuk</span>
						</a>
					</div>
				</div>
			</div>
		</div>

		<div class="collapse bs-search-collapse" id="bsuSearchCollapse">
			<div class="<?php echo esc_attr($container); ?> pb-3">
				<form class="bs-search bs-search--mobile" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
					<label class="visually-hidden" for="bs-search-input-mobile"><?php esc_html_e('Search', 'wsbase'); ?></label>
					<input
						id="bs-search-input-mobile"
						class="bs-search-input"
						type="search"
						name="s"
						placeholder="Berita apa yang ingin anda baca hari ini?"
						value="<?php echo esc_attr(get_search_query()); ?>"
						autocomplete="off" />
					<button class="bs-search-btn" type="submit">CARI</button>
				</form>
			</div>
		</div>

		<div class="offcanvas offcanvas-end bs-offcanvas" tabindex="-1" id="bsuOffcanvasNav" aria-labelledby="bsuOffcanvasNavLabel">
			<div class="offcanvas-header">
				<div id="bsuOffcanvasNavLabel" class="bs-offcanvas-title">
					<?php if (!has_custom_logo()) : ?>
						<span class="bs-brand-link"><?php bloginfo('name'); ?></span>
					<?php else : ?>
						<?php the_custom_logo(); ?>
					<?php endif; ?>
				</div>
				<button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="<?php esc_attr_e('Close', 'wsbase'); ?>"></button>
			</div>
			<div class="offcanvas-body">
				<?php
				$offcanvas_menu_args = $menu_args;
				$offcanvas_menu_args['menu_class'] = 'navbar-nav bs-offcanvas-menu';
				$offcanvas_menu_args['menu_id'] = 'bsu-offcanvas-menu';
				wp_nav_menu($offcanvas_menu_args);
				?>
			</div>
		</div>

		<div class="bs-header-bottom">
			<div class="<?php echo esc_attr($container); ?>">
				<nav class="navbar navbar-expand-lg bs-nav" aria-label="<?php esc_attr_e('Primary Menu', 'wsbase'); ?>">
					<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#bsuPrimaryNav" aria-controls="bsuPrimaryNav" aria-expanded="false" aria-label="<?php esc_attr_e('Toggle navigation', 'wsbase'); ?>">
						<span class="navbar-toggler-icon"></span>
					</button>

					<div class="collapse navbar-collapse" id="bsuPrimaryNav">
						<?php wp_nav_menu($menu_args); ?>
					</div>
				</nav>
			</div>
		</div>
	</header>
<?php
}
