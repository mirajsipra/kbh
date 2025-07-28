<?php
$event_id = get_the_ID();
$title = get_the_title($event_id);
$start_date = get_field('start_date', $event_id);
$end_date = get_field('end_date', $event_id);
$internal_link = get_permalink($event_id);
$external_link = get_field('external_link', $event_id);
$permalink = !empty($external_link) ? $external_link : $internal_link;
$is_external = !empty($external_link);
?>
<div class="col-lg-4">
    <div class="events-card__inner">
   
            <a href="<?php echo esc_url($permalink); ?>" <?php echo $is_external ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
                <div class="card__image pos-rel">
                    <div class="image-ratio image-ratio--square">
					  <?php if (has_post_thumbnail($event_id)): ?>
                      <?php echo wp_get_attachment_image(get_post_thumbnail_id($event_id), 'full', false, ['alt' => $title]); ?>
                      <?php else : ?>
                      <img src="<?php echo get_template_directory_uri(); ?>/assets/img/placeholder-event.png" class="img-fluid" alt="<?php echo esc_attr($title); ?>">
                    <?php endif; ?>
                       
                        <?php
                        $terms = get_the_terms($event_id, 'event_types');
                        if (!empty($terms) && !is_wp_error($terms)) {
                            $term_names = wp_list_pluck($terms, 'name'); // Extract names only
                            echo '<div class="card-label"><p>' . esc_html(implode(', ', $term_names)) . '</p></div>';
                        }
                        ?>
                    </div>
                </div>
            </a>
     

        <div class="card-content">
            <div class="card-content__inner">
                <h6 class="text-charcoal-blue font-normal"><?php echo esc_html($title); ?></h6>

                <?php if ($start_date):
                    $date = get_formatted_event_date($start_date, $end_date);
                    ?>
                    <div class="event-date">
                        <div class="icon-wrap">
                            <?php get_template_part('template-parts/svgs/svg-icon', 'event-calender'); ?>
                        </div>
                        <span class="date-text"><?php echo esc_html($date); ?></span>
                    </div>
                <?php endif; ?>

                <div class="event-content">
                    <?php
                    $full_bio = apply_filters('the_content', get_post_field('post_content', $event_id));
                    $bio_trimmed = wp_trim_words(wp_strip_all_tags($full_bio), 25, '...');
                    echo $bio_trimmed;
                    ?>
                </div>
                <div class="btn-wrapper mt-auto">
                    <a href="<?php echo esc_url($permalink); ?>"
                        class="text-uppercase" <?php echo $is_external ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
                        <?php echo __('Learn More', 'kbh'); ?>
                        <span class="icon-wrap adjust-icon ms-2">
                            <?php get_template_part('/template-parts/svgs/svg-icon-arrow', 'right-small'); ?>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>