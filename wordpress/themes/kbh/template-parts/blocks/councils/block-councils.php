<?php
$blockRootClasses = 'block-impact';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
$disable_bio_popup = get_field('disable_bio_popup');
$unique_id = uniqid('person_block_');
?>

<section class="council-members">
  <div class="container">
    <?php if (have_rows('councils')) : ?>
        <nav>
            <div class="nav nav-tabs" id="nav-tab" role="tablist">
            <?php
            $first = true;
            while (have_rows('councils')): the_row();
              $term_id = get_sub_field('select_council');
              if (!$term_id) continue;

              $term = get_term($term_id);
              if (is_wp_error($term)) continue;
              $tab_slug = $term->slug;
              $tab_id = 'council-' . $tab_slug;
            ?>
            <a class="nav-link<?php if ($first) echo ' active'; ?>"
              id="<?php echo esc_attr($tab_id); ?>-tab"
              data-bs-toggle="tab"
              href="#<?php echo esc_attr($tab_id); ?>"
              role="tab"
              aria-controls="<?php echo esc_attr($tab_id); ?>"
              aria-selected="<?php echo $first ? 'true' : 'false'; ?>">
            <?php echo esc_html($term->name); ?>
          </a>
            <?php $first = false; endwhile; ?>
            </div>
        </nav>

      <div class="tab-content" id="nav-tabContent">
      <?php
    $first = true;
    $all_person_ids = []; // Initialize array to hold person IDs
    while (have_rows('councils')): the_row();
      $term_id = get_sub_field('select_council');
      if (!$term_id) continue;

      $term = get_term($term_id);
      if (is_wp_error($term)) continue;

      $tab_id = 'council-' . $term->slug;
      $description = get_sub_field('description');
    ?>
      <div class="tab-pane fade<?php if ($first) echo ' show active'; ?>" id="<?php echo esc_attr($tab_id); ?>"
      role="tabpanel" aria-labelledby="<?php echo esc_attr($tab_id); ?>-tab" tabindex="0">
            <div class="tab-pane__content">
              <?php if ($description) : ?>
                <p class="text-center"><?php echo esc_html($description); ?></p>
              <?php endif; ?>

              <div class="council-members__grid">
                <?php
                // Query members from this taxonomy term
                
                $args = [
                  'post_type' => 'person', // adjust post type if needed
                  'posts_per_page' => -1,
                  'tax_query' => [
                    [
                      'taxonomy' => $term->taxonomy,
                      'field' => 'term_id',
                      'terms' => $term->term_id,
                    ],
                  ],
                  'orderby' => 'meta_value',
                  'meta_key' => '_last_name',
                  'order' => 'ASC'
                ];
                $members = new WP_Query($args);
                $total_posts = $members->post_count;
                if ($members->have_posts()) :
                  while ($members->have_posts()) : $members->the_post();
                  $current_post = $members->current_post + 1; // Zero-based, so we add 1
                   $is_last_post = ($current_post === $total_posts);
                    $person_id = get_the_ID();
                    $name = get_the_title($person_id);
                    $designation = get_field('designation', $person_id);
                    $organization = get_field('organization', $person_id);
                    $full_bio = apply_filters('the_content', get_post_field('post_content', $person_id));
                    $bio_trimmed = wp_trim_words(wp_strip_all_tags($full_bio), 20, '...');
                    $image_url = get_the_post_thumbnail_url($person_id, 'full') ?: get_template_directory_uri() . '/assets/img/person-placeholder.png';
                    $social_profiles = get_field('social_profiles', $person_id); 
                    $modal_id = $unique_id . '_' . $person_id;

                   // Add current person ID to array
                    $all_person_ids[] = $person_id;
                    ?>

                    <div class="council-member__each">
                      <div class="team-card">
                        <a href="#" <?php if (!$disable_bio_popup): ?>
                        data-bs-toggle="modal" data-bs-target="#<?php echo esc_attr($modal_id); ?>"
                        <?php endif; ?>>
                          <div class="card__image pos-rel">
                            <div class="image-ratio image-ratio--square">
                            <?php if (has_post_thumbnail($person_id)): ?>
                                <?php echo get_the_post_thumbnail($person_id, 'full', ['alt' => $name, 'decoding' => 'async']); ?>
                            <?php else: ?>
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/person-placeholder.png" class="img-fluid" alt="<?php echo esc_attr($name); ?>">
                            <?php endif; ?>
                            </div>
                          </div>
                        </a>
                        <div class="card-content">
                          <div class="card-content__inner">
                            <h6 class="member-name"><?php echo $name; ?></h6>
                            <?php if ($designation || $organization): ?>
                                <span class="designation text-dusty-blue">
                                  <?php
                                  echo esc_html($designation);
                                  if ($designation && $organization) {
                                    echo ', ';
                                  }
                                  echo esc_html($organization);
                                  ?>
                                </span>
                              <?php endif; ?>

                            <?php if ($social_profiles): ?>
                            <div class="social-block">
                                <ul class="list-reset">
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
                          </div>
                        </div>
                      </div>
                    </div>

                     <!-- Modal -->
                     <?php
                        $popup_data = [
                        'person_id' => $person_id,
                        'modal_id' => $modal_id,
                        'social_profiles' => $social_profiles,
                        'designation' => $designation,
                        'organization' => $organization,
                        'name' => $name,
                        'full_bio' => $full_bio,
                        'unique_id' => $unique_id,
                        'is_last_post' => $is_last_post,
                        ];

                        set_query_var('popup_data', $popup_data);
                        get_template_part('template-parts/partials/person/person', 'popup');
                    ?>
                    <?php
                  endwhile;
                  wp_reset_postdata();
                endif;
                ?>
              </div>
            </div>
          </div>
          <?php $first = false; endwhile; ?>
      </div>
      <!-- Output person IDs as JS array after the loop -->
      <?php if (!empty($all_person_ids)) : ?>
        <script>
          window.personIds_<?php echo esc_js($unique_id); ?> = <?php echo json_encode($all_person_ids); ?>;
        </script>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</section>

<?php require get_template_directory() . '/inc/block-end.php'; ?>
