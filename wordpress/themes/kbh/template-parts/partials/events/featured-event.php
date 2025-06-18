<?php
$featured_event = $args['featured_event'] ?? '';
$start_date     = get_field('start_date', $featured_event);
$end_date       = get_field('end_date', $featured_event);
$terms          = get_the_terms($featured_event, 'event_types');
$internal_link = get_permalink($featured_event);
$external_link = get_field('external_link', $featured_event);
$permalink = !empty($external_link) ? $external_link : $internal_link;
?>

<section class="content-over-showcase negative-top-margin">
    <div class="container">
        <div class="content-over-showcase__inner has-overlay">

            <?php if (has_post_thumbnail($featured_event)) : ?>
                <div class="image-block">
                    <div class="image-ratio image-ratio--16-9">
                        <?php echo wp_get_attachment_image(get_post_thumbnail_id($featured_event), 'full', false, ['class' => 'full', 'alt' => get_the_title($featured_event)]); ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="showcase-content">
                <div class="showcase-content__inner">
                    <h3 class="text-white mb-2"><?php echo esc_html(get_the_title($featured_event)); ?></h3>
                    <div class="about-event mb-2">
                        <ul class="list-reset mb-2">
                            <?php if ($start_date) : ?>
                                <li>
                                    <div class="icon-wrap">
                                        <?php get_template_part('template-parts/svgs/svg-icon', 'event-calender'); ?>
                                    </div>
                                    <p class="text-white"><?php echo esc_html(get_formatted_event_date($start_date, $end_date)); ?></p>
                                </li>
                            <?php endif; ?>
                            <?php if (!empty($terms) && !is_wp_error($terms)) : ?>
                                <li>
                                    <div class="icon-wrap">
                                        <?php get_template_part('template-parts/svgs/svg-icon', 'job'); ?>
                                    </div>
                                    <p class="text-white"><?php echo esc_html(implode(', ', wp_list_pluck($terms, 'name'))); ?></p>
                                </li>
                            <?php endif; ?>
                        </ul>

                        <p class="text-white"><?php echo esc_html(wp_strip_all_tags(get_post_field('post_content', $featured_event))); ?></p>

                        <div class="btn-wrapper">
                            <a href="<?php echo esc_url($permalink); ?>" class="btn btn-primary">
                                <?php _e('LEARN MORE', 'kbh'); ?>
                                <span class="icon-wrap">
                                    <?php get_template_part('template-parts/svgs/svg-icon', 'arrow-right-small'); ?>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
