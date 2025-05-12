<?php
$block_data = get_query_var('block_data');
if (is_array($block_data)) {
    extract($block_data);
}

$gradient = ($is_gradient) ? 'about-member__alt' : '';
?>

<section class="navigation-menu">
  <div class="container">
    <ul class="list-reset d-flex justify-content-center">
      <li><a href="#" class="navigation-link">ENERGY INDUSTRY NIGHTS</a></li>
      <li><a href="#" class="navigation-link">ENERGY-FINANCE CASE COMPETITION</a></li>
      <li><a href="#" class="navigation-link">STUDENT TREKS</a></li>
    </ul> 
  </div>
</section>

<section class="about-member <?php echo $background_color . ' ' . $overlap_section . ' ' . $gradient; ?>">
  <div class="container">
    <div class="member-image-over-content">
      <div class="image-block">
        <div class="image-wrapper text-right">
        <?php if ($image): ?>
            <div class="image-ratio image-ratio--square">
            <?php echo wp_get_attachment_image($image, 'full', false); ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
      <div class="member-content">
        <div class="member-content__inner">
          <div class="text-wrapper">
          <?php if ($heading): ?>
            <h6 class="mb-3 text-dark-skin"><?php echo esc_html($heading); ?></h6>
            <?php endif; ?>
 
            <?php if ($description) : ?>
            <p class="text-dark-skin"><?php echo $description; ?></p>
            <?php endif; ?>
            
            <?php if ($button): 
              $btn_title = $button['title'];
              $btn_url = $button['url'];
              $target = ($button['target']) ? 'traget="_blank"' : '' ;
            ?>
              <div class="btn-wrapper mt-5">
                <a href="<?php echo esc_url($btn_url); ?>" <?php echo esc_attr($target); ?> class="btn btn-primary text-uppercase">
                  <?php echo esc_html($btn_title); ?>
                </a>
              </div>
            <?php endif; ?>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>
