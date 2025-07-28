<div class="col-md-6">
    <div class="media-card">
        <div class="media-card__inner">
            <?php
            $post_id = get_the_ID();
            $internal_link = get_permalink($post_id);
            $external_link = get_field('external_link', $post_id);
            $permalink = !empty($external_link) ? $external_link : $internal_link;
            $is_external = !empty($external_link);
            ?>
            <div class="card__image pos-rel">
                <a href="<?php echo esc_url($permalink); ?>" <?php echo $is_external ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
                    <div class="image-ratio image-ratio--square">
                        <?php if (has_post_thumbnail()): ?>
                            <?php the_post_thumbnail('full', ['alt' => get_the_title()]); ?>
                        <?php else: ?>
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/placeholder.png" alt="Placeholder image">
                        <?php endif; ?>
                    </div>
                </a>
                <?php
                $terms = get_the_terms($post_id, 'media_types');
                if ($terms && !is_wp_error($terms)) :
                    $first_term = $terms[0];
                ?>
                    <div class="card-label">
                        <p><?php echo esc_html($first_term->name); ?></p>
                    </div>
                <?php endif; ?>
            </div>
            <div class="card-content">
                <div class="card-content__inner">
                    <h6><?php the_title(); ?></h6>
                    <p><?php echo wp_trim_words(get_the_content(), 20); ?></p>
                    <div class="btn-wrapper">
                        <?php
                        // Set default button text
                        $button_text = 'READ MORE';

                        if (!empty($first_term)) {
                            $button_labels = [
                                'video' => 'WATCH VIDEO',
                                'podcast' => 'VIEW EPISODE',
                                'article' => 'READ ARTICLE',
                            ];
                            $button_text = $button_labels[$first_term->slug] ?? 'READ MORE';
                        }
                        ?>
                        <a href="<?php echo esc_url($permalink); ?>" class="text-uppercase" <?php echo $is_external ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
                            <?php echo esc_html($button_text); ?>
                            <span class="icon-wrap adjust-icon ms-2">
                                <?php get_template_part('/template-parts/svgs/svg-icon-arrow', 'right-small'); ?>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
