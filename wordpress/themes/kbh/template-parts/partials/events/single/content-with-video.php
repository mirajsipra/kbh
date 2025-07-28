<?php
$images = get_field('images');
$title = get_field('title');
$description = get_field('description');

?>

<section class="about-students">
  <div class="container">
    <div class="about-students__inner">
      
      <?php if (!empty($images) && is_array($images)) : ?>
        <div class="about-students__carousel-block">
          <div class="swiper students-swiper">
            <div class="swiper-wrapper">
              <?php foreach ($images as $image_id) : ?>
                <?php if ($image_id) : ?>
                <div class="swiper-slide">
                  <div class="image-ratio image-ratio--square">
                   <?php echo wp_get_attachment_image($image_id, 'medium_large', false, ['alt' => esc_attr($heading)]); ?>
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
      <?php endif; ?>

      <?php if ($title || $description): ?>
      <div class="title-block">
        <?php if ($title): ?>
          <h3 class="text-white"><?php echo esc_html($title); ?></h3>
        <?php endif; ?>
        <?php if ($description) : ?>
          <p><?php echo $description; ?></p>
        <?php endif; ?>
      </div>
      <?php endif; ?>

      
    </div>
  </div>
</section>


