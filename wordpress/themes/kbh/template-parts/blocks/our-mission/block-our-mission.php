<?php
$blockRootClasses = 'block-our-mission';

if (!empty($block['align'])) {
    $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';

$sub_heading = get_field('sub_heading');
$heading = get_field('heading');
$description = get_field('description');
$button_type = get_field('button_type'); // 'popup' or 'url'
$button = get_field('button'); // ['url' => '', 'title' => '', 'target' => '']
$video_url = get_field('video');
?>

<section class="our-mission <?php echo get_field('background_color'); ?>">
    <div class="container">
        <div class="our-mission__inner">
            <?php if ($sub_heading): ?>
                <span class="heading-label text-white"><?php echo esc_html($sub_heading); ?></span>
            <?php endif; ?>

            <?php if ($heading): ?>
                <h3><?php echo esc_html($heading); ?></h3>
            <?php endif; ?>

            <?php if ($description): ?>
                <p class="copy-xl"><?php echo esc_html($description); ?></p>
            <?php endif; ?>

            <?php if ($button_type === 'popup' && $video_url): ?>
                <div class="video-block">
                    <a href="#video-popup" class="btn btn-outline-primary text-uppercase video-popup-trigger">
                        <div class="icon-wrapper adjust-icon">
                          <?php get_template_part('template-parts/svgs/svg-icon-video', 'play'); ?>
                        </div>
                        <?php echo esc_html(get_field('button_text')); ?>
                    </a>
                </div>

                <!-- Video Popup Modal -->
                <div id="video-popup" class="video-popup-overlay">
                    <div class="video-popup-content">
                        <span class="video-popup-close">&times;</span>
                        <div class="video-container">
                            <iframe src="<?php echo esc_url($video_url); ?>" frameborder="0" allowfullscreen></iframe>
                        </div>
                    </div>
                </div>

            <?php elseif ($button_type === 'url' && !empty($button['url'])): ?>
                <div class="video-block">
                    <a href="<?php echo esc_url($button['url']); ?>"
                       class="btn btn-outline-primary text-uppercase"
                       target="<?php echo esc_attr($button['target'] ?: '_self'); ?>">
                        <?php echo esc_html($button['title']); ?>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require get_template_directory() . '/inc/block-end.php'; ?>
