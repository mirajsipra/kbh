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
          <?php foreach ($images as $image): ?>
          <?php 
            $image_id = $image['image'];
            $url = $image['url'];
            ?>
            <div class="swiper-slide">
              <div class="social-card">
                <div class="social-card__inner">
                <?php if ($image_id) : ?>
                  <div class="image-wrapper">
                    <div class="image-ratio image-ratio--square">
                      <?php echo wp_get_attachment_image($image_id, 'full', false, ['alt' => esc_attr($heading)]); ?>
                    </div>
                    <div class="social-caption">
                      <div class="social-icon">
                        <a href="<?php echo $url; ?>" target="_blank">
                        <?php get_template_part('template-parts/svgs/svg-icon', 'instagram-2'); ?>
                        </a>
                      </div>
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
