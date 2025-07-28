<?php
$events_single    = get_field('events_single', 'option');
$sub_title_award  = $events_single['sub_title'] ?? '';
$title_award      = $events_single['title'] ?? '';
$description_award = $events_single['description'] ?? '';
$hide_past_honoree = $events_single['hide_past_honoree'] ?? false;

$current_year   = date('Y');
$unique_id      = uniqid('person_block_');
$all_person_ids = [];
$current_index  = 0;

// Get honorees
$honoree_query = new WP_Query([
    'post_type'      => 'person',
    'posts_per_page' => -1,
    'meta_key'       => 'honoree_year',
    'orderby'        => 'meta_value_num', 
    'order'          => 'DESC',
    'meta_query'     => [
        [
            'key'     => 'is_honoree',
            'value'   => true,
            'compare' => '='
        ]
    ]
]);

$current_honoree = null;
$past_honorees   = [];

if ($honoree_query->have_posts()) {
    while ($honoree_query->have_posts()) {
        $honoree_query->the_post();
        $honoree_year = get_field('honoree_year');

        if ($honoree_year == $current_year) {
            $current_honoree = get_post();
        } elseif ($honoree_year < $current_year) {
            $past_honorees[] = get_post();
        }
    }
    wp_reset_postdata();
}
?>

<section class="recent-achiever">
  <div class="container">
    <div class="recent-achiever__inner">
      <div class="intro-block">
        <?php if ($sub_title_award) : ?>
          <span class="heading-label text-capitalize"><?php echo esc_html($sub_title_award); ?></span>
        <?php endif; ?>
        
        <?php if ($title_award) : ?>
          <h3 class="text-dark font-demi"><?php echo esc_html($title_award); ?></h3>
        <?php endif; ?>

        <?php if ($description_award) : ?>
          <p class="text-dark"><?php echo $description_award; ?></p>
        <?php endif; ?>
      </div>

      <?php if ($current_honoree) :
        setup_postdata($current_honoree);
        $name         = get_the_title($current_honoree->ID);
        $designation  = get_field('designation', $current_honoree->ID);
        $full_bio     = apply_filters('the_content', get_post_field('post_content', $current_honoree->ID));
        $bio_trimmed  = wp_trim_words(wp_strip_all_tags($full_bio), 100, '...');
        $image_url    = get_the_post_thumbnail_url($current_honoree->ID, 'full') ?: get_template_directory_uri() . '/assets/img/person-placeholder.png';
      ?>
        <div class="awards-title">
          <span class="heading-label text-dusty-blue text-uppercase copy-sm mb-3"><?php echo esc_html__('2025 honorees', 'kbh'); ?></span>
        </div>

        <div class="row align-items-center">
          <div class="col-lg-4">
            <div class="image-block">
              <div class="image-ratio image-ratio--square">
                <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_html($name); ?>">
              </div>
            </div>
          </div>
          <div class="col-lg-8">
            <div class="text-block">
              <h6 class="text-dark mb-3"><?php echo esc_html($name); ?>
              <?php if($designation) : ?>
                <span class="designation d-block font-normal"><?php echo esc_html($designation); ?></span>
              <?php endif; ?>
              </h6>
              <?php if($bio_trimmed) : ?>
              <p><?php echo $bio_trimmed; ?></p>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <?php wp_reset_postdata(); ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php if (!empty($past_honorees) && !$hide_past_honoree) : ?>
<section class="awards">
  <div class="container">  
    <div class="awards-title">
      <span class="heading-label text-dusty-blue text-uppercase copy-sm mb-3"><?php echo esc_html__('past honorees', 'kbh'); ?></span>
    </div>

    <div class="row gy-4 g-lg-5">
      <?php foreach ($past_honorees as $honoree) :
        setup_postdata($honoree);

        $person_id       = $honoree->ID;
		$disable_popup = get_field('disable_popup', $person_id);
        $name            = get_the_title($person_id);
        $designation     = get_field('designation', $person_id);
        $years           = get_field('honoree_year', $person_id);
        $image_url       = get_the_post_thumbnail_url($person_id, 'full') ?: get_template_directory_uri() . '/assets/img/person-placeholder.png';
        $social_profiles = get_field('social_profiles', $person_id);
        $modal_id        = $unique_id . '_' . $person_id;
        $is_last_post    = (++$current_index === count($past_honorees));
        $all_person_ids[] = $person_id;
      ?>
        <div class="col-lg-3 col-6">
          <div class="team-card">
            <a href="javascript:void(0)" class="team-card__inner" 
			   <?php if (!$disable_popup): ?>
					data-bs-toggle="modal" data-bs-target="#<?php echo esc_attr($modal_id); ?>"
				<?php endif; ?>
			  >
              <div class="card__image pos-rel">
                <div class="image-ratio image-ratio--square">
                  <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_html($name); ?>">
                </div>
              </div>
            </a>

            <div class="card-content">
              <div class="card-content__inner">
                <h6 class="member-name"><?php echo esc_html($name); ?></h6>
                <span class="designation text-slate-blue">
                  <?php echo esc_html($years); ?><br>
                  <?php echo esc_html($designation); ?>
                </span>

                <?php if (!empty($social_profiles)) : ?>
                  <div class="social-block mt-2 mb-3">
                    <ul class="list-reset d-flex">
                      <?php foreach ($social_profiles as $social) :
                        $icon   = $social['icon'];
                        $url    = $social['url'];
                        $target = !empty($social['open_in_new_tab']) ? ' target="_blank"' : '';
                        if ($url) : ?>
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
              </div>
            </div>
          </div>
        </div>

        <?php
        set_query_var('popup_data', [
          'person_id'       => $person_id,
          'modal_id'        => $modal_id,
          'social_profiles' => $social_profiles,
          'designation'     => $designation,
          'name'            => $name,
          'full_bio'        => get_post_field('post_content', $person_id),
          'unique_id'       => $unique_id,
          'is_last_post'    => $is_last_post,
        ]);
        get_template_part('template-parts/partials/person/person', 'popup');
        ?>
      <?php endforeach; wp_reset_postdata(); ?>
    </div>
  </div>
</section>

<?php if (!empty($all_person_ids)) : ?>
<script>
  window.personIds_<?php echo esc_js($unique_id); ?> = <?php echo json_encode($all_person_ids); ?>;
</script>
<?php endif; ?>
<?php endif; ?>
