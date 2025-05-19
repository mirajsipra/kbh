<?php
$block_data = get_query_var('block_data');
if (is_array($block_data)) {
    extract($block_data);
}

$overlap = ($overlap_section) ? 'section-bottom-margin' : '';
$gradient_color = ($blue_gradient) ? 'content-over-image__alt' : '';
$section_classes = '' . esc_attr($background_color) . ' ' . esc_attr($overlap) . ' ' . esc_attr($gradient_color) . ' ' . $section_class;
?>

<section class="content-over-image <?php echo $section_classes; ?>">
  <div class="container">
    <div class="content-over-image__inner">
      <div class="image-wrapper">
        <div class="image-ratio image-ratio--square">
          <?php if ($image): ?>
            <?php echo wp_get_attachment_image($image, 'full', false, ['alt' => esc_attr($heading)]); ?>
          <?php endif; ?>
        </div>
        <div class="text-block">
          <div class="text-wrapper">
            <?php if ($heading): ?>
              <h6 class="text-white"><?php echo esc_html($heading); ?></h6>
            <?php endif; ?>
            
            <?php if ($description) : ?>
            <p class="text-dark-skin"><?php echo $description; ?></p>
            <?php endif; ?>

            <?php if ($button): 
              $btn_title = $button['title'];
              $btn_url = $button['url'];
              $target = ($button['target']) ? 'traget="_blank"' : '' ;
            ?>
              <div class="btn-wrapper">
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