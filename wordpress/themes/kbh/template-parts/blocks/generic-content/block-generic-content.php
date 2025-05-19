<?php
$blockRootClasses = 'block-impact';
if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';

$sub_heading = get_field('sub_heading');
$heading = get_field('heading');
$description = get_field('description');
$button = get_field('button'); 
$section_class = get_field('section_class'); 
$background_color = get_field('background_color'); 
$sub_heading_color = get_field('sub_heading_color'); 
$heading_color = get_field('heading_color'); 
$description_color = get_field('description_color'); 
$content_align = get_field('content_align'); 

$classes = '' . esc_attr($background_color) . ' ' . esc_attr($section_class);
?>

<section class="who-we-are <?php echo $classes; ?>">
  <div class="container">
    <div class="title-block mb-0 <?php echo esc_attr($content_align); ?>">
      
      <?php if ($sub_heading): ?>
        <span class="heading-label <?php echo esc_attr($sub_heading_color); ?>">
          <?php echo esc_html($sub_heading); ?>
        </span>
      <?php endif; ?>

      <?php if ($heading): ?>
        <h4 class="<?php echo esc_attr($heading_color); ?>">
          <?php echo esc_html($heading); ?>
        </h4>
      <?php endif; ?>

      <?php if ($description): ?>
        <div class="content <?php echo esc_attr($description_color); ?>">
          <p><?php echo $description; ?></p>
        </div>
      <?php endif; ?>

      <?php if ($button): 
        $btn_title = $button['title'];
        $btn_url = $button['url'];
        $target = ($button['target']) ? 'target="_blank"' : '' ;
      ?>
        <div class="button-wrapper">
          <a href="<?php echo esc_url($btn_url); ?>" <?php echo esc_attr($target); ?> class="btn btn-primary">
            <?php echo esc_html($btn_title); ?>
          </a>
        </div>
      <?php endif; ?>

    </div>
  </div>
</section>

<?php require get_template_directory() . '/inc/block-end.php'; ?>
