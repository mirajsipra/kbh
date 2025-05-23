<div class="col-md-6">
    <div class="media-card">
        <div class="media-card__inner">
            <div class="card__image pos-rel">
                <a href="<?php the_permalink(); ?>">
                  <div class="image-ratio image-ratio--square">
                    <?php if (has_post_thumbnail()): ?>
                        <?php the_post_thumbnail('full', ['alt' => get_the_title()]); ?>
                    <?php else: ?>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/placeholder.png" alt="Placeholder image">
                    <?php endif; ?>
                </div>
                </a>
                <?php
                $terms = get_the_terms(get_the_ID(), 'media_types');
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
                        <a href="<?php the_permalink(); ?>" class="text-uppercase"><?php echo esc_html($button_text); ?>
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