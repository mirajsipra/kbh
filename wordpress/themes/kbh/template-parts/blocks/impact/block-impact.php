<?php
$blockRootClasses = 'block-impact';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';

$sub_heading = get_field('sub_heading');
$heading = get_field('heading');
?>

<section class="impact">
  <div class="container">
   
    <?php if ($sub_heading || $heading): ?>
      <div class="title-block">
      <?php if ($sub_heading): ?>
        <span class="heading-label text-dusty-blue fw-bold"><?php echo esc_html($sub_heading); ?></span>
      <?php endif; ?>
      <?php if ($heading): ?>
        <h3><?php echo $heading; ?></h3>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <?php if (have_rows('images')): ?>
      <div class="row gy-4">
        <?php while (have_rows('images')): the_row(); 
          $image_id = get_sub_field('image');
          $link = get_sub_field('link');
          $link_title = $link['title'] ?? '';
          
          $image_html = $image_id ? wp_get_attachment_image($image_id, 'full', false, ['alt' => esc_attr($link_title)]) : '';
          $link_url = $link['url'] ?? '';
          $link_target = !empty($link['target']) ? 'target="_blank"' : '';
        ?>
          <div class="col-md-6 col-lg-4">
            <div class="card">
                <a href="<?php echo esc_url($link_url); ?>" <?php echo esc_attr($link_target); ?> class="image-wrapper">
                  <div class="image-ratio image-ratio--square">
                    <?php echo $image_html; ?>
                  </div>
                </a>
              <?php if ($link_title): ?>
                <div class="card-caption">
                  <h6><?php echo esc_html($link_title); ?></h6>
                </div>
              <?php endif; ?>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require get_template_directory() . '/inc/block-end.php'; ?>
