<?php
$blockRootClasses = 'block-content-with-image';
if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';

$sub_heading      = get_field('sub_heading');
$heading          = get_field('heading');
$description      = get_field('description');
$button           = get_field('button');
$image            = get_field('image');
$background_color = get_field('background_color');
$overlap_section  = get_field('overlap_section') ? 'negative-bottom-margin' : '';
$reverse_column   = get_field('reverse_column') ? 'flex-row-reverse' : '';
?>

<section class="about-member <?php echo esc_attr($background_color); ?>">
  <div class="container">
    <div class="about-member__image-with-content">
      <div class="row <?php echo esc_attr($reverse_column); ?>">
        <div class="col-lg-6">
          <div class="image-wrapper <?php echo esc_attr($overlap_section); ?>">
            <?php if (!empty($image)): ?>
              <?php echo wp_get_attachment_image($image , 'full', false); ?>
            <?php endif; ?>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="content-wrapper">
              <?php if (!empty($sub_heading)): ?>
                <p class="heading-label text-uppercase text-slate-blue mb-3"><?php echo esc_html($sub_heading); ?></p>
              <?php endif; ?>

            <?php if (!empty($heading)): ?>
              <h6 class="text-dark"><?php echo esc_html($heading); ?></h6>
            <?php endif; ?>


            <?php if (!empty($description)): ?>
              <p class="text-dark"><?php echo wp_kses_post($description); ?></p>
            <?php endif; ?>

            <?php if (!empty($button) && !empty($button['url'])): ?>
              <a href="<?php echo esc_url($button['url']); ?>" class="btn btn-primary mt-4" 
                 <?php echo $button['target'] === '_blank' ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
                <?php echo esc_html($button['title']); ?>
              </a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require get_template_directory() . '/inc/block-end.php'; ?>
