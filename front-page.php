<?php

defined('ABSPATH') || exit;

get_header();

$container = get_theme_mod('wsbase_container_type', 'container');

$used_ids = array();

$sticky = get_option('sticky_posts');
$featured_args = array(
	'post_type' => 'post',
	'posts_per_page' => 1,
	'ignore_sticky_posts' => 1,
);

if (!empty($sticky) && is_array($sticky)) {
	$featured_args['post__in'] = array_slice($sticky, 0, 1);
	$featured_args['orderby'] = 'post__in';
}

$featured_query = new WP_Query($featured_args);
$featured_post = null;

if ($featured_query->have_posts()) {
	$featured_query->the_post();
	$featured_post = get_post();
	if ($featured_post) {
		$used_ids[] = $featured_post->ID;
	}
}

wp_reset_postdata();

$side_query = new WP_Query(
	array(
		'post_type' => 'post',
		'posts_per_page' => 4,
		'ignore_sticky_posts' => 1,
		'post__not_in' => $used_ids,
	)
);

$side_posts = array();
if ($side_query->have_posts()) {
	while ($side_query->have_posts()) {
		$side_query->the_post();
		$side_posts[] = get_post();
		if (get_the_ID()) {
			$used_ids[] = get_the_ID();
		}
	}
}
wp_reset_postdata();

function beritasatu_first_category_tag($post_id)
{
	$cats = get_the_category($post_id);
	if (!$cats || !is_array($cats)) {
		return '';
	}
	$cat = $cats[0];
	if (!$cat) {
		return '';
	}
	$url = get_category_link($cat->term_id);
	return '<a class="bs-tag" href="' . esc_url($url) . '">' . esc_html($cat->name) . '</a>';
}

function beritasatu_post_meta_line($post_id)
{
	$author_id = (int) get_post_field('post_author', $post_id);
	$author = get_the_author_meta('display_name', $author_id);
	$date = get_the_date('j M Y', $post_id);
	return '<span>' . esc_html($author) . '</span><span class="bs-dot"></span><span>' . esc_html($date) . '</span>';
}

function beritasatu_time_ago($post_id)
{
	$time = get_post_time('U', true, $post_id);
	$diff = human_time_diff($time, current_time('timestamp'));
	return $diff . ' lalu';
}

function beritasatu_render_card($post_obj, $image_size, $media_class, $show_excerpt)
{
	if (!$post_obj) {
		return;
	}
	$post_id = $post_obj->ID;
	$title = get_the_title($post_id);
	$permalink = get_permalink($post_id);
	$excerpt = wp_strip_all_tags(get_the_excerpt($post_id));
	if ($show_excerpt && empty($excerpt)) {
		$excerpt = wp_trim_words(wp_strip_all_tags(get_post_field('post_content', $post_id)), 20, '...');
	}
?>
	<article class="bs-card">
		<a class="bs-card-media <?php echo esc_attr($media_class); ?>" href="<?php echo esc_url($permalink); ?>">
			<?php
			if (has_post_thumbnail($post_id)) {
				echo get_the_post_thumbnail($post_id, $image_size);
			}
			?>
		</a>
		<div class="bs-card-body">
			<div class="bs-card-meta">
				<?php echo beritasatu_first_category_tag($post_id); ?>
				<span class="ms-1"><?php echo beritasatu_post_meta_line($post_id); ?></span>
			</div>
			<h3 class="bs-card-title">
				<a href="<?php echo esc_url($permalink); ?>"><?php echo esc_html($title); ?></a>
			</h3>
			<?php if ($show_excerpt) : ?>
				<p class="bs-card-excerpt"><?php echo esc_html($excerpt); ?></p>
			<?php endif; ?>
		</div>
	</article>
<?php
}

?>

<div class="wrapper bs-home" id="bs-home">
	<div class="<?php echo esc_attr($container); ?> py-4">

		<?php if ($featured_post) : ?>
			<section class="bs-hero">
				<div class="bs-hero-grid">
					<div class="bs-hero-main">
						<?php
						if (has_post_thumbnail($featured_post->ID)) {
							echo get_the_post_thumbnail($featured_post->ID, 'large');
						}
						?>
						<div class="bs-hero-main-content">
							<div class="bs-card-meta">
								<?php echo beritasatu_first_category_tag($featured_post->ID); ?>
								<span class="ms-1"><?php echo beritasatu_post_meta_line($featured_post->ID); ?></span>
							</div>
							<h2 class="bs-hero-main-title">
								<a href="<?php echo esc_url(get_permalink($featured_post->ID)); ?>"><?php echo esc_html(get_the_title($featured_post->ID)); ?></a>
							</h2>
							<p class="bs-card-excerpt text-white-50 mb-0">
								<?php echo esc_html(wp_trim_words(wp_strip_all_tags(get_the_excerpt($featured_post->ID)), 28, '...')); ?>
							</p>
						</div>
					</div>

					<?php if (!empty($side_posts)) : ?>
						<div class="bs-hero-side">
							<?php foreach ($side_posts as $p) : ?>
								<?php
								if (!$p) {
									continue;
								}
								$post_id = $p->ID;
								?>
								<article class="bs-mini">
									<a class="bs-mini-thumb" href="<?php echo esc_url(get_permalink($post_id)); ?>">
										<?php
										if (has_post_thumbnail($post_id)) {
											echo get_the_post_thumbnail($post_id, 'medium');
										}
										?>
									</a>
									<div>
										<div class="bs-card-meta mb-1">
											<?php echo beritasatu_first_category_tag($post_id); ?>
										</div>
										<h3 class="bs-mini-title">
											<a href="<?php echo esc_url(get_permalink($post_id)); ?>"><?php echo esc_html(get_the_title($post_id)); ?></a>
										</h3>
									</div>
								</article>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php
		$latest_query = new WP_Query(
			array(
				'post_type' => 'post',
				'posts_per_page' => 8,
				'ignore_sticky_posts' => 1,
				'post__not_in' => $used_ids,
			)
		);
		?>

		<?php if ($latest_query->have_posts()) : ?>
			<section class="bs-section">
				<div class="bs-section-header">
					<h2 class="bs-section-title">Latest News</h2>
					<div class="bs-section-actions">
						<?php if (count((array) $latest_query->posts) > 4) : ?>
							<button class="bs-carousel-btn" type="button" data-bs-target="#bsLatestCarousel" data-bs-slide="prev" aria-label="Previous">
								<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
									<path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								</svg>
							</button>
							<button class="bs-carousel-btn" type="button" data-bs-target="#bsLatestCarousel" data-bs-slide="next" aria-label="Next">
								<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
									<path d="M9 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								</svg>
							</button>
						<?php endif; ?>
						<a class="bs-section-link" href="<?php echo esc_url(get_permalink(get_option('page_for_posts')) ?: home_url('/')); ?>">See all</a>
					</div>
				</div>

				<?php
				$latest_posts = (array) $latest_query->posts;
				$latest_chunks = array_chunk($latest_posts, 4);
				?>

				<?php if (count($latest_posts) > 4) : ?>
					<div id="bsLatestCarousel" class="carousel slide bs-latest-carousel" data-bs-touch="true">
						<div class="carousel-inner">
							<?php foreach ($latest_chunks as $i => $chunk) : ?>
								<div class="carousel-item <?php echo $i === 0 ? 'active' : ''; ?>">
									<div class="row g-3">
										<?php foreach ($chunk as $p) : ?>
											<div class="col-12 col-md-6 col-lg-3">
												<?php beritasatu_render_card($p, 'medium_large', 'bs-card-media--sm', false); ?>
											</div>
										<?php endforeach; ?>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				<?php else : ?>
					<div class="row g-3">
						<?php foreach ($latest_posts as $p) : ?>
							<div class="col-12 col-md-6 col-lg-3">
								<?php beritasatu_render_card($p, 'medium_large', 'bs-card-media--sm', false); ?>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</section>
		<?php endif; ?>

		<?php
		$latest_ids = wp_list_pluck($latest_query->posts, 'ID');
		if (!empty($latest_ids)) {
			$used_ids = array_values(array_unique(array_merge($used_ids, $latest_ids)));
		}
		wp_reset_postdata();

		$must_read_query = new WP_Query(
			array(
				'post_type' => 'post',
				'posts_per_page' => 3,
				'ignore_sticky_posts' => 1,
				'post__not_in' => $used_ids,
				'orderby' => 'comment_count',
				'order' => 'DESC',
			)
		);
		?>

		<?php if ($must_read_query->have_posts()) : ?>
			<section class="bs-section">
				<div class="bs-section-header">
					<h2 class="bs-section-title">Must Read</h2>
				</div>
				<div class="row g-3">
					<?php while ($must_read_query->have_posts()) : ?>
						<?php
						$must_read_query->the_post();
						?>
						<div class="col-lg-4 col-md-6">
							<?php beritasatu_render_card(get_post(), 'large', 'bs-card-media--md', true); ?>
						</div>
					<?php endwhile; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php
		$must_read_ids = wp_list_pluck($must_read_query->posts, 'ID');
		if (!empty($must_read_ids)) {
			$used_ids = array_values(array_unique(array_merge($used_ids, $must_read_ids)));
		}
		wp_reset_postdata();

		$editors_pick_args = array(
			'post_type' => 'post',
			'posts_per_page' => 1,
			'ignore_sticky_posts' => 1,
			'post__not_in' => $used_ids,
		);

		if (!empty($sticky) && is_array($sticky)) {
			$sticky_left = array_values(array_diff($sticky, $used_ids));
			if (!empty($sticky_left)) {
				$editors_pick_args['post__in'] = array_slice($sticky_left, 0, 1);
				$editors_pick_args['orderby'] = 'post__in';
			}
		}

		$editors_pick_query = new WP_Query($editors_pick_args);
		?>

		<?php if ($editors_pick_query->have_posts()) : ?>
			<section class="bs-section">
				<div class="bs-section-header">
					<h2 class="bs-section-title">Editor's Pick</h2>
				</div>
				<div class="row g-3">
					<?php
					$editors_pick_query->the_post();
					?>
					<div class="col-12">
						<?php beritasatu_render_card(get_post(), 'full', 'bs-card-media--xl', true); ?>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<?php
		$editors_pick_ids = wp_list_pluck($editors_pick_query->posts, 'ID');
		if (!empty($editors_pick_ids)) {
			$used_ids = array_values(array_unique(array_merge($used_ids, $editors_pick_ids)));
		}
		wp_reset_postdata();

		$selected_categories = get_option('beritasatu_home_categories', array());
		if (!is_array($selected_categories)) {
			$selected_categories = array();
		}
		$selected_categories = array_values(array_filter(array_map('absint', $selected_categories)));

		$category_sections = array();
		if (!empty($selected_categories)) {
			foreach ($selected_categories as $cat_id) {
				$term = get_term($cat_id, 'category');
				if ($term && !is_wp_error($term)) {
					$category_sections[] = array('label' => $term->name, 'cat_id' => (int) $term->term_id);
				}
			}
		} else {
			$fallback_slugs = array('business', 'bisnis', 'sport', 'sports', 'olahraga');
			foreach ($fallback_slugs as $slug) {
				$term = get_category_by_slug($slug);
				if ($term && !is_wp_error($term)) {
					$category_sections[] = array('label' => $term->name, 'cat_id' => (int) $term->term_id);
				}
			}
			$unique = array();
			foreach ($category_sections as $row) {
				$unique[$row['cat_id']] = $row;
			}
			$category_sections = array_values($unique);
		}
		?>

		<?php if (!empty($category_sections)) : ?>
			<section class="bs-section">
				<div class="row g-3">
					<?php foreach ($category_sections as $section) : ?>
						<?php
						$cat_id = (int) $section['cat_id'];
						$cat_link = get_category_link($cat_id);

						$tax = get_taxonomy('category');
						$post_types = array('post');
						if ($tax && !is_wp_error($tax) && isset($tax->object_type)) {
							$post_types = array_values(array_unique(array_map('sanitize_key', (array) $tax->object_type)));
							$post_types = array_values(
								array_diff(
									$post_types,
									array('attachment', 'nav_menu_item', 'revision', 'custom_css', 'customize_changeset', 'oembed_cache', 'user_request')
								)
							);
							if (empty($post_types)) {
								$post_types = array('post');
							}
						}

						$cat_query_args = array(
							'post_type' => $post_types,
							'posts_per_page' => 5,
							'ignore_sticky_posts' => 1,
							'cat' => $cat_id,
						);
						if (!empty($used_ids)) {
							$cat_query_args['post__not_in'] = $used_ids;
						}

						$cat_query = new WP_Query($cat_query_args);
						if (!$cat_query->have_posts() && isset($cat_query_args['post__not_in'])) {
							unset($cat_query_args['post__not_in']);
							$cat_query = new WP_Query($cat_query_args);
						}
						?>
						<div class="col-lg-4 col-md-6">
							<div class="bs-cat-block">
								<div class="bs-cat-head">
									<h2 class="bs-cat-title">
										<a href="<?php echo esc_url($cat_link); ?>"><?php echo esc_html($section['label']); ?></a>
									</h2>
									<a class="bs-cat-link" href="<?php echo esc_url($cat_link); ?>">See all</a>
								</div>

								<?php if ($cat_query->have_posts()) : ?>
									<?php
									$cat_query->the_post();
									$featured = get_post();
									?>

									<?php if ($featured) : ?>
										<article class="bs-cat-featured">
											<a class="bs-cat-featured-media" href="<?php the_permalink(); ?>">
												<?php
												if (has_post_thumbnail($featured->ID)) {
													echo get_the_post_thumbnail($featured->ID, 'medium_large');
												}
												?>
											</a>
											<h3 class="bs-cat-featured-title">
												<a href="<?php the_permalink(); ?>"><?php echo esc_html(get_the_title($featured->ID)); ?></a>
											</h3>
											<div class="bs-cat-time"><?php echo esc_html(beritasatu_time_ago($featured->ID)); ?></div>
										</article>
									<?php endif; ?>

									<div class="bs-cat-list">
										<?php while ($cat_query->have_posts()) : ?>
											<?php
											$cat_query->the_post();
											$post_obj = get_post();
											if (!$post_obj) {
												continue;
											}
											?>
											<article class="bs-cat-item">
												<h4 class="bs-cat-item-title">
													<a href="<?php the_permalink(); ?>"><?php echo esc_html(get_the_title($post_obj->ID)); ?></a>
												</h4>
												<div class="bs-cat-time"><?php echo esc_html(beritasatu_time_ago($post_obj->ID)); ?></div>
											</article>
										<?php endwhile; ?>
									</div>
								<?php else : ?>
									<div class="bs-cat-empty">Belum ada berita.</div>
								<?php endif; ?>

								<?php
								$cat_ids = wp_list_pluck($cat_query->posts, 'ID');
								if (!empty($cat_ids)) {
									$used_ids = array_values(array_unique(array_merge($used_ids, $cat_ids)));
								}
								wp_reset_postdata();
								?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php
		$exclude_category_ids = $selected_categories;
		if (empty($exclude_category_ids) && !empty($category_sections)) {
			$exclude_category_ids = array_values(array_filter(array_map('absint', wp_list_pluck($category_sections, 'cat_id'))));
		}

		$more_categories = get_categories(
			array(
				'taxonomy' => 'category',
				'hide_empty' => true,
				'orderby' => 'count',
				'order' => 'DESC',
				'number' => 8,
				'exclude' => $exclude_category_ids,
			)
		);

		if (empty($more_categories)) {
			$more_categories = get_categories(
				array(
					'taxonomy' => 'category',
					'hide_empty' => true,
					'orderby' => 'count',
					'order' => 'DESC',
					'number' => 8,
				)
			);
		}
		?>

		<?php if (!empty($more_categories)) : ?>
			<section class="bs-section">
				<div class="bs-section-header">
					<h2 class="bs-section-title">Kategori Lainnya</h2>
				</div>
				<div class="row g-3 bs-cat-cards">
					<?php foreach ($more_categories as $cat) : ?>
						<?php
						if (!$cat || is_wp_error($cat)) {
							continue;
						}
						$cat_link = get_category_link($cat->term_id);
						?>
						<div class="col-6 col-md-4 col-lg-3">
							<a class="bs-cat-card" href="<?php echo esc_url($cat_link); ?>">
								<span class="bs-cat-card-name"><?php echo esc_html($cat->name); ?></span>
								<span class="bs-cat-card-meta">
									<span><?php echo esc_html(number_format_i18n((int) $cat->count)); ?> berita</span>
									<svg class="bs-cat-card-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
										<path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
									</svg>
								</span>
							</a>
						</div>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php
		$authors = get_users(
			array(
				'fields' => array('ID', 'display_name'),
				'role__in' => array('author', 'editor', 'administrator'),
				'number' => 12,
			)
		);

		$author_rows = array();
		if (!empty($authors)) {
			foreach ($authors as $u) {
				$count = (int) count_user_posts($u->ID, 'post', true);
				if ($count < 1) {
					continue;
				}
				$author_rows[] = array('id' => $u->ID, 'name' => $u->display_name, 'count' => $count);
			}
		}

		usort(
			$author_rows,
			function ($a, $b) {
				return $b['count'] <=> $a['count'];
			}
		);

		$author_rows = array_slice($author_rows, 0, 8);
		?>

		<?php if (!empty($author_rows)) : ?>
			<section class="bs-section">
				<div class="bs-section-header">
					<h2 class="bs-section-title">Top Creator</h2>
				</div>
				<div class="bs-creators">
					<?php foreach ($author_rows as $row) : ?>
						<a class="bs-creator" href="<?php echo esc_url(get_author_posts_url($row['id'])); ?>">
							<?php echo get_avatar($row['id'], 56, '', $row['name'], array('class' => 'bs-creator-avatar')); ?>
							<span class="bs-creator-name"><?php echo esc_html($row['name']); ?></span>
						</a>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

	</div>
</div>

<?php
get_footer();
