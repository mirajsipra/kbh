<?php
$blockRootClasses = 'block-image-slider';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';

?>

<section class="explore-kbh">
  <!-- Add explore-kbh__alt Class for About Page -->
  <div class="container-fluid p-lg-0">
    <!-- Add container Class and Remove Container-fluid and P-0 Class for About Page -->
    <div class="row">
      <div class="content-block">
        <div class="content-block__inner">
          <!-- <span class="heading-label">What We Do</span> -->
          <h3 class="text-dark">Explore the KBH Energy Center</h3>
          <p class="copy-lg text-dusty-blue">
            <!-- Add text-dark Class for About Page -->
            We connect industry leaders, energy experts, students, and faculty to create opportunities
            for engagement,
            conversation, and education.</p>
          <div class="swiper-pagination"></div>
        </div>
      </div>

      <div class="explore-kbh__swiper-block">
        <div class="swiper">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <div class="swiper-slide__inner">
                <div class="image-wrapper">
                  <div class="image-ratio image-ratio--square">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/explore-kbh--image--1.png" alt="">
                  </div>
                  <div class="image-caption">
                    <div class="caption-title">
                      <h6 class="text-white">For Students</h6>
                    </div>
                    <div class="caption-text-wrapper">
                      <!-- Add Para For About Page -->
                      <!-- <p class="text-white">Gathering students from all across the campus who are interested in exploring and learning
                        about the energy industry for events, programs, advisory councils, and more.</p> -->
                      <div class="caption-btn">
                        <a href="#" class="btn btn-primary">VIEW PROGRAMS</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="swiper-slide__inner">
                <div class="image-wrapper">
                  <div class="image-ratio image-ratio--square">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/explore-kbh--image--2.png" alt="">
                  </div>
                  <div class="image-caption">
                    <div class="caption-title">
                      <h6 class="text-white">For Students</h6>
                    </div>
                    <div class="caption-text-wrapper">
                      <!-- Add Para For About Page -->
                      <!-- <p class="text-white">Gathering students from all across the campus who are interested in
                        exploring and learning
                        about the energy industry for events, programs, advisory councils, and more.</p> -->
                      <div class="caption-btn">
                        <a href="#" class="btn btn-primary">VIEW PROGRAMS</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="swiper-slide__inner">
                <div class="image-wrapper">
                  <div class="image-ratio image-ratio--square">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/explore-kbh--image--1.png" alt="">
                  </div>
                  <div class="image-caption">
                    <div class="caption-title">
                      <h6 class="text-white">For Students</h6>
                    </div>
                    <div class="caption-text-wrapper">
                      <!-- Add Para For About Page -->
                      <!-- <p class="text-white">Gathering students from all across the campus who are interested in
                        exploring and learning
                        about the energy industry for events, programs, advisory councils, and more.</p> -->
                      <div class="caption-btn">
                        <a href="#" class="btn btn-primary">VIEW PROGRAMS</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-pagination"></div>
        </div>
      </div>
    </div>
  </div>
</section>


<?php
  require get_template_directory() . '/inc/block-end.php';
?>
