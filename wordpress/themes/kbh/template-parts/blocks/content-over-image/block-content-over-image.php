<?php
$blockRootClasses = 'block-grid-items';
if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';

$heading = get_field('heading');
$button = get_field('button'); 
$image = get_field('background_image');   
?>

<section class="content-over-image section-bottom-margin">
  <div class="container">
    <div class="content-over-image__inner">
      <div class="image-wrapper">
        <div class="image-ratio image-ratio--square">
          <?php if ($image): ?>
            <?php echo wp_get_attachment_image($image, 'full', false); ?>
          <?php endif; ?>
        </div>
        <div class="text-block">
          <div class="text-wrapper">
            <?php if ($heading): ?>
              <h6 class="text-white"><?php echo esc_html($heading); ?></h6>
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

<?php require get_template_directory() . '/inc/block-end.php'; ?>
