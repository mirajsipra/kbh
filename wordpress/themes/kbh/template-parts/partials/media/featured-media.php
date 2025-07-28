<?php
$featured_media = $args['featured_media'] ?? '';
$terms = get_the_terms($featured_media, 'media_types');

// Handle conditional link
$internal_link = get_permalink($featured_media);
$external_link = get_field('external_link', $featured_media);
$permalink = !empty($external_link) ? $external_link : $internal_link;
$is_external = !empty($external_link);
?>

<div class="image-with-content bg-dark">
    <div class="row g-0">
        <div class="col-md-6">
            <div class="content-block">
                <?php if (!empty($terms) && !is_wp_error($terms)): ?>
                    <div class="card-label">
                        <?php echo esc_html(implode(', ', wp_list_pluck($terms, 'name'))); ?>
                    </div>
                <?php endif; ?>

                <div class="text-wrapper">
                    <h3 class="text-white mb-2"><?php echo esc_html(get_the_title($featured_media)); ?></h3>
                    <p>
                        <?php
                        $content = wp_strip_all_tags(get_post_field('post_content', $featured_media));
                        echo wp_trim_words($content, 80);
                        ?>
                    </p>
                    <div class="btn-wrapper">
                        <a href="<?php echo esc_url($permalink); ?>" 
                           class="btn btn-primary" 
                           <?php echo $is_external ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
                            <?php echo __('VIEW EPISODE', 'kbh'); ?>
                            <span class="icon-wrap">
                                <?php get_template_part('template-parts/svgs/svg-icon', 'arrow-right-small'); ?>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <?php if (has_post_thumbnail($featured_media)): ?>
            <div class="col-md-6">
                <div class="image-block">
                    <div class="image-wrapper">
                        <?php
                        echo wp_get_attachment_image(
                            get_post_thumbnail_id($featured_media),
                            'full',
                            false,
                            [
                                'class' => 'full',
                                'alt' => get_the_title($featured_media)
                            ]
                        );
                        ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
