<?php
$testimonials = get_field('testimonials');
$overlap_section   = get_field('overlap_section') ? 'negative-top-margin' : '';
$container = (get_field('small_container') ? 'container' : 'container-fluid');
$has_multiple = is_array($testimonials) && count($testimonials) > 1;
?>
<section class="testimonials testimonials-secondary <?php the_field('background_color'); ?> <?php echo $overlap_section; ?>">
  <div class="<?php echo $container; ?>">
    <div class="testimonials__swiper-block bg-dark">
      <div class="swiper">
        <div class="swiper-wrapper">
          <?php if (have_rows('testimonials')): ?>
            <?php while (have_rows('testimonials')): the_row(); ?>
              <?php
              $image_id = get_sub_field('image');
              $description = get_sub_field('description');
              $bio = get_sub_field('bio');
              ?>
              <div class="swiper-slide">
                <div class="swiper-slide__inner">
                  <?php if ($image_id): ?>
                    <div class="testimonials-avatar">
                      <div class="avatar-wrapper image-ratio image-ratio--square">
                        <?php echo wp_get_attachment_image($image_id, 'full'); ?>
                      </div>
                    </div>
                  <?php endif; ?>

                  <?php if ($description): ?>
                    <h4 class="text-white">
                      <?php echo $description; ?>
                    </h4>
                  <?php endif; ?>

                  <?php if ($bio): ?>
                    <p class="text-primary copy-lg">
                      <?php echo esc_html($bio); ?>
                    </p>
                  <?php endif; ?>
                        <?php if ($bio): ?>
                    <span class="text-primary text-uppercase">
                      FOUNDING MEMBER
                    </span>
                  <?php endif; ?>
                </div>
              </div>
            <?php endwhile; ?>
          <?php endif; ?>
        </div>
        <?php if ($has_multiple): ?>
          <div class="swiper-pagination"></div>
        <?php endif; ?>
      </div>
    </div>
  </di>
</section>
