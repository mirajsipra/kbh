<?php
$blockRootClasses = 'block-persons';
if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}
require get_template_directory() . '/inc/block-start.php';

$overlap_section = get_field('overlap_section') ? 'negative-top-margin' : '';
$grid_item = get_field('grid_item');
$person_per_page = get_field('person_per_page') ?: '-1';
$source_type = get_field('source_type');
$person = [];

// Get people
if ($source_type === 'custom') {
  while (have_rows('select_person')) {
    the_row();
    $person[] = get_sub_field('person');
  }
} else {
  $args = [
    'post_type' => 'person',
    'posts_per_page' => $person_per_page,
    'post_status' => 'publish',
    'orderby' => 'date',
    'order' => 'ASC',
  ];

  if ($source_type === 'by-group') {
    $args['tax_query'] = [[
      'taxonomy' => 'group',
      'field'    => 'term_id',
      'terms'    => get_field('select_group')
    ]];
  }

  $person_query = new WP_Query($args);
  while ($person_query->have_posts()) {
    $person_query->the_post();
    $person[] = get_the_ID();
  }
  wp_reset_postdata();
}
?>

<section class="our-team <?php echo $overlap_section; ?>">
  <div class="container">
    <?php if ($heading = get_field('heading')) : ?>
    <div class="title-block">
      <span class="heading-label"><?php esc_html($heading); ?></span>
    </div>
    <?php endif; ?>
    <div class="row">
      <?php foreach ($person as $person_id):
        $name = get_the_title($person_id);
        $designation = get_field('designation', $person_id);
        $full_bio = apply_filters('the_content', get_post_field('post_content', $person_id));
        $bio_trimmed = wp_trim_words(wp_strip_all_tags($full_bio), 20, '...');
        $image_url = get_the_post_thumbnail_url($person_id, 'full') ?: get_template_directory_uri() . '/assets/img/person-placeholder.png';
        $social_profiles = get_field('social_profiles', $person_id); 
        $show_bio_button = get_field('show_bio_button');
      ?>
        <div class="<?php echo esc_attr($grid_item); ?>">
          <div class="team-card">
            <a href="#" class="team-card__inner" data-bs-toggle="modal" data-bs-target="#teamModal-<?php echo esc_attr($person_id); ?>">
              <div class="card__image pos-rel">
                <div class="image-ratio image-ratio--square">
                <?php if (has_post_thumbnail($person_id)): ?>
                    <?php echo get_the_post_thumbnail($person_id, 'full', ['alt' => get_the_title($person_id), 'decoding' => 'async']); ?>
                <?php else: ?>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/person-placeholder.png" class="img-fluid" alt="<?php echo esc_attr($name); ?>">
                <?php endif; ?>
                </div>
              </div>
            </a>
            <div class="card-content">
              <div class="card-content__inner">
                <h6 class="member-name text-dark font-demi"><?php echo esc_html($name); ?></h6>
                <span class="designation text-dark fonr-normal"><?php echo esc_html($designation); ?></span>
                <?php echo esc_html($bio_trimmed); ?>
                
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

                <?php if ($show_bio_button): ?>
                  <div class="btn-wrapper">
                    <a href="#" class="btn btn-outline-slate-blue text-uppercase" data-bs-toggle="modal" data-bs-target="#teamModal-<?php echo esc_attr($person_id); ?>">
                      <?php esc_html_e('VIEW BIO', 'kbh'); ?>
                    </a>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="teamModal-<?php echo esc_attr($person_id); ?>" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-cream">
              <div class="modal-header">
                <a href="#" class="btn btn-outline-slate-blue text-uppercase" data-bs-dismiss="modal">BACK TO ALL PEOPLE</a>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <div class="row">
                  <div class="col-md-6">
                    <div class="image-wrapper">
                      <div class="image-ratio image-ratio--square">
                         <?php if (has_post_thumbnail($person_id)): ?>
                           <?php echo get_the_post_thumbnail($person_id, 'full', ['alt' => get_the_title($person_id), 'decoding' => 'async']); ?>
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
      <?php endforeach; ?>
    </div>
  </div>
</section>
