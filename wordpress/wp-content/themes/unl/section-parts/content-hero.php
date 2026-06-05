<?php
$hero = function_exists('get_field') ? get_field('hero') : array();
$carousel_items = is_array($hero) && !empty($hero['carousel_item']) && is_array($hero['carousel_item'])
	? $hero['carousel_item']
	: array();

if (empty($carousel_items)) {
	return;
}

$carousel_id = 'n__hero-carousel-' . get_the_ID();
$background = is_array($hero) && !empty($hero['background']) ? $hero['background'] : array();
$background_url = '';

if (is_array($background)) {
	$background_url = !empty($background['url']) ? $background['url'] : '';
} elseif (is_numeric($background)) {
	$background_url = wp_get_attachment_url($background);
} elseif (is_string($background)) {
	$background_url = $background;
}

$background_path = $background_url ? wp_parse_url($background_url, PHP_URL_PATH) : '';
$background_extension = $background_path ? strtolower(pathinfo($background_path, PATHINFO_EXTENSION)) : '';
$video_extensions = array('mp4', 'webm', 'mov', 'm4v', 'ogv');
$image_extensions = array('jpg', 'jpeg', 'png', 'gif', 'webp', 'avif', 'svg');
$is_video_background = in_array($background_extension, $video_extensions, true);
$is_image_background = in_array($background_extension, $image_extensions, true);
$section_classes = trim('n__hero ' . ($background_url ? 'n__hero--has-background ' : '') . ($is_video_background ? 'n__hero--video-background' : '') . ($is_image_background ? 'n__hero--image-background' : ''));
$section_style = '';

if ($is_image_background) {
	$section_style = sprintf(
		'background-image: url(%s); background-position: center; background-repeat: no-repeat; background-size: cover;',
		esc_url($background_url)
	);
}

if ($is_video_background) {
	$section_style = 'position: relative; overflow: hidden;';
}
?>

<section class="<?php echo esc_attr($section_classes); ?>" <?php echo $section_style ? 'style="' . esc_attr($section_style) . '"' : ''; ?>>
	<?php if ($is_video_background) : ?>
		<video
			class="n__hero-background-video"
			src="<?php echo esc_url($background_url); ?>"
			autoplay
			muted
			loop
			playsinline
			preload="metadata"
			aria-hidden="true">
		</video>
	<?php endif; ?>

	<div class="container n__hero-container">
		<div id="<?php echo esc_attr($carousel_id); ?>" class="carousel slide" data-bs-ride="carousel">
			<?php if (count($carousel_items) > 1) : ?>
				<div class="carousel-indicators">
					<?php foreach ($carousel_items as $index => $item) : ?>
						<button
							type="button"
							data-bs-target="#<?php echo esc_attr($carousel_id); ?>"
							data-bs-slide-to="<?php echo esc_attr($index); ?>"
							class="<?php echo 0 === $index ? 'active' : ''; ?>"
							<?php echo 0 === $index ? 'aria-current="true"' : ''; ?>
							aria-label="<?php echo esc_attr(sprintf(__('Slide %d', 'unl'), $index + 1)); ?>">
						</button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<div class="carousel-inner">
				<?php foreach ($carousel_items as $index => $item) : ?>
					<?php
					$title = !empty($item['title']) ? $item['title'] : '';
					$text = !empty($item['text']) ? $item['text'] : '';
					$button_link = !empty($item['button_link']) && is_array($item['button_link']) ? $item['button_link'] : array();
					$button_group = !empty($item['button']) && is_array($item['button']) ? $item['button'] : array();
					$featured_image = !empty($item['featured_image']) ? $item['featured_image'] : array();

					$button_url = !empty($button_link['url']) ? $button_link['url'] : ($button_group['url'] ?? '');
					$button_label = !empty($button_link['title']) ? $button_link['title'] : ($button_group['label'] ?? '');
					$button_target = !empty($button_link['target']) ? $button_link['target'] : '_self';
					$featured_image_id = is_array($featured_image) && !empty($featured_image['ID']) ? $featured_image['ID'] : 0;
					$featured_image_url = '';
					$featured_image_alt = '';

					if ($featured_image_id) {
						$featured_image_alt = get_post_meta($featured_image_id, '_wp_attachment_image_alt', true);
					} elseif (is_array($featured_image)) {
						$featured_image_url = !empty($featured_image['url']) ? $featured_image['url'] : '';
						$featured_image_alt = !empty($featured_image['alt']) ? $featured_image['alt'] : '';
					} elseif (is_numeric($featured_image)) {
						$featured_image_id = (int) $featured_image;
						$featured_image_alt = get_post_meta($featured_image_id, '_wp_attachment_image_alt', true);
					} elseif (is_string($featured_image)) {
						$featured_image_url = $featured_image;
					}

					if ($button_url && !$button_label) {
						$button_label = __('Read more', 'unl');
					}
					?>

					<div class="carousel-item <?php echo 0 === $index ? 'active' : ''; ?>">
						<div class="n__hero-slide-inner">
							<div class="n__hero-content-card">
								<div class="n__card-carousel">
									<?php if ($title) : ?>
										<h2 class="n__hero-title"><?php echo esc_html($title); ?></h2>
									<?php endif; ?>

									<?php if ($text) : ?>
										<div class="n__hero-text">
											<?php echo wp_kses_post(wpautop($text)); ?>
										</div>
									<?php endif; ?>
								</div>
							</div>

							<div class="n__hero-featured">
								<?php if ($featured_image_id) : ?>
									<?php
									echo wp_get_attachment_image(
										$featured_image_id,
										'large',
										false,
										array(
											'class' => 'n__hero-featured-image',
											'loading' => 0 === $index ? 'eager' : 'lazy',
											'fetchpriority' => 0 === $index ? 'high' : 'auto',
										)
									);
									?>
								<?php elseif ($featured_image_url) : ?>
									<img
										class="n__hero-featured-image"
										src="<?php echo esc_url($featured_image_url); ?>"
										alt="<?php echo esc_attr($featured_image_alt); ?>"
										loading="<?php echo 0 === $index ? 'eager' : 'lazy'; ?>"
										fetchpriority="<?php echo 0 === $index ? 'high' : 'auto'; ?>">
								<?php endif; ?>

								<div class="n__hero-button-wrapper">
									<?php if ($button_url && $button_label) : ?>
										<a
											href="<?php echo esc_url($button_url); ?>"
											class="btn btn-primary btn-md n__hero-button"
											target="<?php echo esc_attr($button_target); ?>"
											<?php echo '_blank' === $button_target ? 'rel="noopener noreferrer"' : ''; ?>>
											<?php echo esc_html($button_label); ?>
											<?php echo unl_get_chevron_right_icon(array('width' => '16', 'height' => '16')); ?>
										</a>
									<?php endif; ?>
								</div>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<?php if (count($carousel_items) > 1) : ?>
				<button class="carousel-control-prev" type="button" data-bs-target="#<?php echo esc_attr($carousel_id); ?>" data-bs-slide="prev">
					<span class="carousel-control-prev-icon" aria-hidden="true"></span>
					<span class="visually-hidden"><?php esc_html_e('Previous', 'unl'); ?></span>
				</button>
				<button class="carousel-control-next" type="button" data-bs-target="#<?php echo esc_attr($carousel_id); ?>" data-bs-slide="next">
					<span class="carousel-control-next-icon" aria-hidden="true"></span>
					<span class="visually-hidden"><?php esc_html_e('Next', 'unl'); ?></span>
				</button>
			<?php endif; ?>
		</div>
	</div>
</section>
