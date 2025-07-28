<?php
$blockRootClasses = 'block-get-connected';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';

$sub_heading = get_field('sub_heading');
$heading = get_field('heading');
$show_soical_profiles = get_field('show_soical_profiles');
$images = get_field('images');

?>

<section class="get-connected">
  <div class="container">
    <div class="title-block text-white">
      <?php if ($sub_heading): ?>
        <span class="heading-label text-white"><?php echo esc_html($sub_heading); ?></span>
      <?php endif; ?>
      <?php if ($heading): ?>
        <h3 class="font-bold"><?php echo esc_html($heading); ?></h3>
      <?php endif; ?>
    </div>

    <?php if ($show_soical_profiles): ?>
      <?php get_template_part('template-parts/partials/social-profiles'); ?>
    <?php endif; ?>

    <?php if (!empty($images)): ?>
      <div class="swiper">
        <div class="swiper-wrapper">
          <?php
          $image_count = count($images);
          $random_images = [];

          if ($image_count <= 3) {
            $random_images = $images; // use all if less than or equal to 3
          } else {
            $random_keys = array_rand($images, 3);
            // array_rand returns a single value if only 1 key is requested
            foreach ((array) $random_keys as $key) {
              $random_images[] = $images[$key];
            }
          }

          foreach ($random_images as $image):
            $image_id = $image['image'];
            ?>
            <div class="swiper-slide">
              <div class="social-card">
                <div class="social-card__inner">
                  <?php if ($image_id): ?>
                    <div class="image-wrapper">
                      <div class="image-ratio image-ratio--square">
                        <?php echo wp_get_attachment_image($image_id, 'full', false, ['alt' => esc_attr($heading)]); ?>
                      </div>
                    </div>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

  </div>
</section>

<?php require get_template_directory() . '/inc/block-end.php'; ?>