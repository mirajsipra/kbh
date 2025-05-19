<?php
$blockRootClasses = 'block-grid-items';
if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';

$layout = get_field('layout');
if ($layout) {
  $heading           = get_field('heading');
  $description       = get_field('description');
  $button            = get_field('button');
  $image             = get_field('background_image');
  $section_class     = get_field('section_class');
  $background_color  = get_field('background_color');
  $is_gradient       = get_field('is_gradient');
  $overlap_section   = get_field('overlap_section');
  $blue_gradient     = get_field('blue_gradient');

  // Create an associative array
  $block_data = array(
    'heading' => $heading,
    'description' => $description,
    'button' => $button,
    'image' => $image,
    'section_class' => $section_class,
    'background_color' => $background_color,
    'overlap_section' => $overlap_section,
    'is_gradient' => $is_gradient,
    'blue_gradient' => $blue_gradient,
  );
  
  // Set the array as a query variable
  set_query_var('block_data', $block_data);

  // Load the template part with the layout
  get_template_part('template-parts/blocks/content-over-image/content-over-image', $layout);
}

require get_template_directory() . '/inc/block-end.php'; ?>
