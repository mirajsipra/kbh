<?php
$blockRootClasses = 'block-testimonials';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
?>

<section class="testimonials testimonials-secondary bg-dark-skin">
  <!-- Add Class bg-white for About Page-->
  <div class="container-fluid">
    <div class="testimonials__swiper-block bg-dark">
      <!-- Add Class bg-dusty-blue for About Page-->
      <div class="swiper">
        <div class="swiper-wrapper">
          <div class="swiper-slide">
            <div class="swiper-slide__inner">
              <div class="testimonials-avatar">
                <div class="avatar-wrapper image-ratio image-ratio--square">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/testimonials-avatar-1.png" alt="">
                </div>
              </div>
              <h4 class="text-dark-skin">
                <!-- Add text-charcoal-blue Class for About Page-->
                Together with our colleagues across the Forty Acres, we will break down
                boundaries between law,
                policy, business and engineering to shape the future of energy -- from oil and gas, to wind and solar,
                to energy storage and nuclear power.</h4>
              <p class="text-dusty-blue">
                <!-- Add text-white Class for About Page -->
                Roger Bonnecaze, Dean, Cockrell School of Engineering at UT Austin</p>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="swiper-slide__inner">
              <div class="testimonials-avatar">
                <div class="avatar-wrapper image-ratio image-ratio--square">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/testimonials-avatar-1.png" alt="">
                </div>
              </div>
              <h4 class="text-dark-skin">
                <!-- Add text-charcoal-blue Class for About Page-->
                Together with our colleagues across the Forty Acres, we will break down
                boundaries between law,
                policy, business and engineering to shape the future of energy -- from oil and gas, to wind and solar,
                to energy storage and nuclear power.</h4>
              <p class="text-dusty-blue">
                <!-- Add text-white Class for About Page -->
                Roger Bonnecaze, Dean, Cockrell School of Engineering at UT Austin</p>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="swiper-slide__inner">
              <div class="testimonials-avatar">
                <div class="avatar-wrapper image-ratio image-ratio--square">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/testimonials-avatar-1.png" alt="">
                </div>
              </div>
              <h4 class="text-dark-skin">
                <!-- Add text-charcoal-blue Class for About Page-->
                Together with our colleagues across the Forty Acres, we will break down
                boundaries between law,
                policy, business and engineering to shape the future of energy -- from oil and gas, to wind and solar,
                to energy storage and nuclear power.</h4>
              <p class="text-dusty-blue">
                <!-- Add text-white Class for About Page -->
                Roger Bonnecaze, Dean, Cockrell School of Engineering at UT Austin</p>
            </div>
          </div>
        </div>
        <div class="swiper-pagination"></div>
      </div>
    </div>
  </div>
</section>


<?php
  require get_template_directory() . '/inc/block-end.php';
?>