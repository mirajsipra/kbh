<?php
$popup_data = get_query_var('popup_data');
if (is_array($popup_data)) {
    extract($popup_data);
}
?>

<div class="modal fade" id="<?php echo esc_attr($modal_id); ?>" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-cream">
              <div class="modal-header">
                <a href="<?php echo esc_url(get_site_url() . '/about/people/'); ?>" class="btn btn-outline-slate-blue text-uppercase" data-bs-dismiss="modal"><?php _e('BACK TO ALL PEOPLE', 'kbh'); ?></a>
                <a href="#" 
                class="btn btn-next <?php echo $is_last_post ? 'disabled' : ''; ?>" 
                data-person-id="<?php echo esc_attr($person_id); ?>" 
                data-block-id="<?php echo esc_attr($unique_id); ?>">
                <?php _e('NEXT', 'kbh'); ?>
                <div class="icon-wrapper adjust-icon">
                    <?php get_template_part('template-parts/svgs/svg-icon-arrow', 'right'); ?>
                </div>
                </a>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <div class="row">
                  <div class="col-md-6">
                    <div class="image-wrapper">
                      <div class="image-ratio image-ratio--square">
                        <?php if (has_post_thumbnail($person_id)): ?>
                          <?php echo get_the_post_thumbnail($person_id, 'full', ['alt' => $name, 'decoding' => 'async']); ?>
                        <?php else: ?>
                          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/person-placeholder.png" class="img-fluid" alt="<?php echo esc_attr($name); ?>">
                        <?php endif; ?>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="modal-text-block">
                      <h3 class="member-name text-capitalize text-dark font-demi"><?php echo esc_html($name); ?></h3>
                      <span class="designation text-dark"><?php echo esc_html($designation); ?></span>

                      <?php if ($social_profiles): ?>
                        <div class="social-block">
                          <ul class="list-reset d-flex">
                            <?php foreach ($social_profiles as $social):
                              $icon = $social['icon'];
                              $url = $social['url'];
                              $target = $social['open_in_new_tab'] ? 'target="_blank"' : '';
                              if ($url): ?>
                                <li>
                                  <a href="<?php echo esc_url($url); ?>" <?php echo $target; ?>>
                                    <?php get_template_part('template-parts/svgs/svg-icon', $icon); ?>
                                  </a>
                                </li>
                              <?php endif;
                            endforeach; ?>
                          </ul>
                        </div>
                      <?php endif; ?>

                      <div class="bio mt-3">
                        <?php echo wpautop($full_bio); ?>
                      </div>
                    </div>
                  </div>
                </div>
              </div> <!-- modal-body -->
            </div>
          </div>
        </div>