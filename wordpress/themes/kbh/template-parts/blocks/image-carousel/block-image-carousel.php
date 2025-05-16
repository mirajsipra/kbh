<?php
$blockRootClasses = 'block-notes';
if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}
require get_template_directory() . '/inc/block-start.php';
$images = get_field('images');

?>

<section class="image-carousel">
  <div class="container">
     <?php if (!empty($images) && is_array($images)) : ?>
      <div class="image-carousel__inner">
        <div class="image-carousel__carousel-block">
          <div class="swiper students-swiper">
            <div class="swiper-wrapper">
              <?php foreach ($images as $image_id) : ?>
                <?php if ($image_id) : ?>
                <div class="swiper-slide">
                  <div class="image-ratio image-ratio--square">
                    <?php echo wp_get_attachment_image($image_id, 'medium_large'); ?>
                  </div>
                </div>
              <?php endif; ?>
              <?php endforeach; ?>
            </div>
            <?php if (count($images) > 1) : ?>
              <div class="swiper-pagination"></div>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endif; ?>
  </div>
</section>  

<?php
  require get_template_directory() . '/inc/block-end.php';
?>