<?php
$blockRootClasses = 'block-about-students';
if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';

$sub_heading = get_field('sub_heading');
$heading = get_field('heading');
$description = get_field('description');
$button = get_field('button'); 
$background_color = get_field('background_color'); 
 
?>

<section class="about-students">
  <div class="container">
    <div class="about-students__inner">
      <div class="title-block">
        <span class="heading-label text-primary text-uppercase">
          the ENERGY management MINOR
        </span>
        <h3 class="text-white">The best way to prepare for a career in Energy.</h3>
        <p>The Energy Management Minor (EMM) is designed to equip future energy leaders with the technical expertise and
          business acumen needed to address our future. The minor incorporates coursework in business, geoscience, law,
          and petroleum engineering.</p>
      </div>

      <div class="about-students__carousel-block">
        <div class="swiper students-swiper">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <div class="image-ratio image-ratio--square">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/students-swiper-image-1.png" alt="">
              </div>
            </div>
            <div class="swiper-slide">
              <div class="image-ratio image-ratio--square">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/students-swiper-image-1.png" alt="">
              </div>
            </div>
            <div class="swiper-slide">
              <div class="image-ratio image-ratio--square">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/students-swiper-image-1.png" alt="">
              </div>
            </div>
          </div>
          <div class="swiper-pagination"></div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require get_template_directory() . '/inc/block-end.php'; ?>