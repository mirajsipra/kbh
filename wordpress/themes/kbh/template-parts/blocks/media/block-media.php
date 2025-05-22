<?php
$blockRootClasses = 'block-media';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';

$grid_item = get_field('grid_item');
$media_per_page = get_field('media_per_page') ?: '-1';
$source_type = get_field('source_type');
$media = [];

if ($source_type === 'custom') {
  while (have_rows('select_media')) {
    the_row();
    $media[] = get_sub_field('media');
  }
} elseif ($source_type === 'by-types') {
  $media_types = get_field('media_types');
  $args = [
    'post_type' => 'media',
    'posts_per_page' => $media_per_page,
    'orderby' => 'date',
    'order' => 'DESC',
    'tax_query' => [
      [
        'taxonomy' => 'media_types',
        'field' => 'term_id',
        'terms' => $media_types
      ]
    ]
  ];
  $media_query = new WP_Query($args);
  while ($media_query->have_posts()) {
    $media_query->the_post();
    $media[] = get_the_ID();
  }
  wp_reset_postdata();
} else {
  $args = [
    'post_type' => 'media',
    'posts_per_page' => $media_per_page,
    'orderby' => 'date',
    'order' => 'DESC',
  ];
  $media_query = new WP_Query($args);
  while ($media_query->have_posts()) {
    $media_query->the_post();
    $media[] = get_the_ID();
  }
  wp_reset_postdata();
}
?>

<section class="our-legacy bg-dark-skin">
  <div class="container">
    <div class="our-legacy__inner">
      <div class="title-block">
        <?php if ($sub_heading = get_field('sub_heading')): ?>
        <span class="heading-label mb-0"><?php echo esc_html($sub_heading); ?></span>
        <?php endif; ?>

        <?php if ($heading = get_field('heading')): ?>
        <h3 class="text-dark font-bold"><?php echo esc_html($heading); ?></h3>
        <?php endif; ?>
      </div>

      <div class="legacy__main-block">
        <?php
        $featudred_video = get_field('featudred_video');
        $poster_image_id = get_field('poster_image');
        $poster_image_url = $poster_image_id ? wp_get_attachment_image_url($poster_image_id, 'full', false, ['alt' => $heading]) : '';
        ?>
        <?php if ($featudred_video): ?>
        <div class="video-block">
          <div class="media-wrapper image-ratio image-ratio--square">
            <video poster="<?php echo esc_url($poster_image_url); ?>" src="<?php echo esc_url($featudred_video); ?>"
              controls playsinline>
            </video>
          </div>
          <div class="video-caption">
            <a href="#" class="btn btn-outline-white text-uppercase">
              <div class="icon-wrapper adjust-icon">
                <?php get_template_part('template-parts/svgs/svg-icon', 'video-play'); ?>
              </div>
              <?php echo __('PLAY VIDEO', 'kbh'); ?>
            </a>
          </div>
        </div>
        <?php endif; ?>

        <div class="legacy__cards-block">
          <div class="row gy-4">
            <?php foreach ($media as $post_id): ?>
            <?php
              $thumbnail = get_the_post_thumbnail_url($post_id, 'full');
              $title = get_the_title($post_id);
              $excerpt = get_the_excerpt($post_id);
               $terms = get_the_terms($post_id, 'media_types');
              $permalink = get_permalink($post_id);
              ?>
            <div class="<?php echo $grid_item; ?>">
              <div class="events-card">
                <div class="events-card__inner">
                  <a href="<?php echo esc_url($permalink); ?>">
                    <div class="card__image pos-rel">
                      <div class="image-ratio image-ratio--square">
                        <?php if ($thumbnail): ?>
                        <img src="<?php echo esc_url($thumbnail); ?>" alt="<?php echo esc_attr($title); ?>">
                        <?php endif; ?>
                      </div>
                      <?php
                        if ($terms && !is_wp_error($terms)) :
                            $first_term = $terms[0];
                        ?>
                      <div class="card-label">
                        <p><?php echo esc_html($first_term->name); ?></p>
                      </div>
                      <?php endif; ?>
                    </div>
                  </a>
                  <div class="card-content">
                    <div class="card-content__inner">
                      <h6 class="text-dark font-normal"><?php echo esc_html($title); ?></h6>
                      <p><?php echo $excerpt; ?></p>
                      <?php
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
                        <div class="btn-wrapper mt-auto">
                          <a href="<?php echo esc_url($permalink); ?>"
                            class="text-uppercase"><?php echo esc_html($button_text); ?>
                            <span class="icon-wrap adjust-icon ms-2">
                              <svg xmlns="http://www.w3.org/2000/svg" width="10" height="9" viewBox="0 0 10 9" fill="none">
                                <path
                                  d="M9.35355 4.79301C9.54882 4.59774 9.54882 4.28116 9.35355 4.0859L6.17157 0.903919C5.97631 0.708657 5.65973 0.708657 5.46447 0.903919C5.2692 1.09918 5.2692 1.41576 5.46447 1.61103L8.29289 4.43945L5.46447 7.26788C5.2692 7.46314 5.2692 7.77972 5.46447 7.97499C5.65973 8.17025 5.97631 8.17025 6.17157 7.97499L9.35355 4.79301ZM0 4.43945L0 4.93945H9V4.43945V3.93945H0L0 4.43945Z"
                                  fill="currentColor" />
                              </svg>
                            </span>
                          </a>
                        </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>

          <?php if ($button = get_field('button')): ?>
          <div class="btn-wrapper mt-5 pt-1 text-center">
            <a href="<?php echo esc_url($button['url']); ?>" class="btn btn-md btn-outline-primary text-uppercase"
              <?php echo $button['target'] ? 'target="_blank"' : ''; ?>>
              <?php echo esc_html($button['title']); ?>
            </a>
          </div>
          <?php endif; ?>

        </div>
      </div>
    </div>
  </div>
</section>

<?php require get_template_directory() . '/inc/block-end.php'; ?>
