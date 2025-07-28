<?php
$blockRootClasses = 'block-persons';
if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}
require get_template_directory() . '/inc/block-start.php';
$disable_bio_popup = get_field('disable_bio_popup');
$overlap_section   = get_field('overlap_section') ? 'negative-top-margin' : '';
$grid_item         = get_field('grid_item');
$person_per_page   = get_field('person_per_page') ?: -1;
$source_type       = get_field('source_type');
$person_ids        = [];
$unique_id         = uniqid('person_block_');
$all_person_ids = [];

if ($source_type === 'custom') {
  while (have_rows('select_person')) {
    the_row();
    $person_ids[] = get_sub_field('person');
  }
} else {
  $args = [
    'post_type'      => 'person',
    'posts_per_page' => $person_per_page,
    'post_status'    => 'publish',
    'orderby' => 'meta_value',
    'meta_key' => '_last_name',
    'order' => 'ASC'
  ];

  if ($source_type === 'by-group') {
    $args['tax_query'] = [[
      'taxonomy' => 'group',
      'field'    => 'term_id',
      'terms'    => get_field('select_group'),
    ]];
  }

  $person_query = new WP_Query($args);
  while ($person_query->have_posts()) {
    $person_query->the_post();
    $person_ids[] = get_the_ID();
  }
  wp_reset_postdata();
}
$total_persons = count($person_ids);
$current_index = 0;
?>

<section class="our-team <?php echo esc_attr($overlap_section); ?>">
  <div class="container">
    <?php if ($heading = get_field('heading')): ?>
      <div class="title-block">
        <span class="heading-label"><?php echo esc_html($heading); ?></span>
      </div>
    <?php endif; ?>

    <div class="row">
      <?php foreach ($person_ids as $person_id):
        $name             = get_the_title($person_id);
        $designation      = get_field('designation', $person_id);
        $short_bio        = get_field('short_bio', $person_id);
        $organization     = get_field('organization', $person_id);
        $full_bio         = apply_filters('the_content', get_post_field('post_content', $person_id));
        $bio_trimmed      = wp_trim_words(wp_strip_all_tags($full_bio), 20, '...');
        $image_url        = get_the_post_thumbnail_url($person_id, 'full') ?: get_template_directory_uri() . '/assets/img/person-placeholder.png';
        $social_profiles  = get_field('social_profiles', $person_id);
        $show_bio_button  = get_field('show_bio_button');
        $modal_id         = $unique_id . '_' . $person_id;
        $current_index++;
        $is_last_post = ($current_index === $total_persons);
        $all_person_ids[] = $person_id;
        $image_ratio_alt = ($grid_item === 'col-md-4 col-lg-3') ? 'team-card__alt' : '' ;
        ?>

        <div class="<?php echo esc_attr($grid_item); ?> py-4">
          <div class="team-card <?php echo $image_ratio_alt; ?>">
            <a href="javascript:void(0)"  class="team-card__inner"
   <?php if (!$disable_bio_popup): ?>
     data-bs-toggle="modal" data-bs-target="#<?php echo esc_attr($modal_id); ?>"
   <?php endif; ?>>
              <div class="card__image pos-rel">
                <div class="image-ratio image-ratio--square">
                  <?php if (has_post_thumbnail($person_id)): ?>
                    <?php echo get_the_post_thumbnail($person_id, 'full', ['alt' => esc_attr($name), 'decoding' => 'async']); ?>
                  <?php else: ?>
                    <img src="<?php echo esc_url($image_url); ?>" class="img-fluid" alt="<?php echo esc_attr($name); ?>">
                  <?php endif; ?>
                </div>
              </div>
            </a>

            <div class="card-content">
              <div class="card-content__inner">
                <h6 class="member-name text-dark font-demi"><?php echo esc_html($name); ?></h6>
               <?php if ($designation || $organization): ?>
                  <span class="designation text-dark font-normal">
                    <?php
                    echo esc_html($designation);
                    if ($designation && $organization) {
                      echo ', ';
                    }
                    echo esc_html($organization);
                    ?>
                  </span>
                <?php endif; ?>

                <?php if ($short_bio): ?>
                  <div class="excerpt mt-2 mb-3"><?php echo $short_bio; ?></div>
                <?php endif; ?>

                <?php if ($social_profiles): ?>
                  <div class="social-block mt-2 mb-3">
                    <ul class="list-reset d-flex">
                      <?php foreach ($social_profiles as $social):
                        $icon   = $social['icon'];
                        $url    = $social['url'];
                        $target = !empty($social['open_in_new_tab']) ? ' target="_blank"' : '';
                        if ($url): ?>
                          <li>
                            <a href="<?php echo esc_url($url); ?>"<?php echo $target; ?>>
                              <?php get_template_part('template-parts/svgs/svg-icon', $icon); ?>
                            </a>
                          </li>
                        <?php endif;
                      endforeach; ?>
                    </ul>
                  </div>
                <?php endif; ?>

                <?php if ($show_bio_button): ?>
                  <div class="btn-wrapper mt-auto">
                    <a href="#" class="btn btn-outline-slate-blue text-uppercase" data-bs-toggle="modal" data-bs-target="#<?php echo esc_attr($modal_id); ?>">
                      <?php esc_html_e('View Bio', 'kbh'); ?>
                    </a>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>

        <!-- Modal -->
        <?php
        set_query_var('popup_data', [
          'person_id'       => $person_id,
          'modal_id'        => $modal_id,
          'social_profiles' => $social_profiles,
          'designation'     => $designation,
          'organization'     => $organization,
          'name'            => $name,
          'full_bio'        => $full_bio,
          'unique_id'        => $unique_id,
          'is_last_post' => $is_last_post,
        ]);
        get_template_part('template-parts/partials/person/person', 'popup');
        ?>
      <?php endforeach; ?>
    </div>

    <?php if ($button = get_field('button')): ?>
      <div class="btn-wrapper mt-3 text-center">
        <a href="<?php echo esc_url($button['url']); ?>" class="btn btn-outline-slate-blue text-uppercase"<?php echo $button['target'] ? ' target="_blank"' : ''; ?>>
          <?php echo esc_html($button['title']); ?>
        </a>
      </div>
    <?php endif; ?>
  </div>
</section>
      <!-- Output person IDs as JS array after the loop -->
<?php if (!empty($all_person_ids)) : ?>
  <script>
    window.personIds_<?php echo esc_js($unique_id); ?> = <?php echo json_encode($all_person_ids); ?>;
  </script>
<?php endif; ?>
<?php require get_template_directory() . '/inc/block-end.php'; ?>
