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
        $poster_image_url = $poster_image_id ? wp_get_attachment_image_url($poster_image_id, 'full') : '';
        ?>
        <?php if ($featudred_video): ?>
          <div class="video-block">
            <div class="media-wrapper image-ratio image-ratio--square">
              <video 
                poster="<?php echo esc_url($poster_image_url); ?>" 
                src="<?php echo esc_url($featudred_video); ?>" 
                controls 
                playsinline>
              </video>
            </div>
            <div class="video-caption">
              <a href="#" class="btn btn-primary text-uppercase">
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
              $thumbnail = get_the_post_thumbnail_url($post_id, 'medium');
              $title = get_the_title($post_id);
              $excerpt = get_the_excerpt($post_id);
              $terms = get_the_terms($post_id, 'media_types');
              $term_label = $terms && !is_wp_error($terms) ? $terms[0]->name : '';
              $permalink = get_permalink($post_id);
              ?>
              <div class="<?php echo $grid_item; ?>">
                <div class="events-card">
                  <a href="<?php echo esc_url($permalink); ?>" class="events-card__inner">
                    <div class="card__image pos-rel">
                      <div class="image-ratio image-ratio--square">
                        <?php if ($thumbnail): ?>
                          <img src="<?php echo esc_url($thumbnail); ?>" alt="<?php echo esc_attr($title); ?>">
                        <?php endif; ?>
                      </div>
                      <?php if ($term_label): ?>
                        <div class="card-label">
                          <p><?php echo esc_html($term_label); ?></p>
                        </div>
                      <?php endif; ?>
                    </div>
                    <div class="card-content">
                      <div class="card-content__inner">
                        <h6 class="text-dark font-normal"><?php echo esc_html($title); ?></h6>
                        <p><?php echo $excerpt; ?></p>
                      </div>
                    </div>
                  </a>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
          
        <?php if ($button = get_field('button')): ?>
        <div class="btn-wrapper mt-5 pt-1 text-center">
          <a href="<?php echo esc_url($button['url']); ?>" class="btn btn-md btn-outline-secondary text-uppercase" <?php echo $button['target'] ? 'target="_blank"' : ''; ?>>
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
