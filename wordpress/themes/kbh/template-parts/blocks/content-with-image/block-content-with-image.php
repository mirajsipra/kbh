<?php
$blockRootClasses = 'block-content-with-image';
if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';

$sub_heading      = get_field('sub_heading');
$heading          = get_field('heading');
$description      = get_field('description');
$list             = get_field('list');
$tagline             = get_field('tagline');
$button           = get_field('button');
$image            = get_field('image');
$section_class    = get_field('section_class');
$background_color = get_field('background_color');
$sub_heading_color = get_field('sub_heading_color');
$text_color        = get_field('text_color');
$overlap_section  = get_field('overlap_section') ? 'negative-bottom-margin' : '';
$reverse_column   = get_field('reverse_column') ? 'flex-lg-row-reverse' : '';

$block_data = array(
  'sub_heading' => $sub_heading,
  'heading' => $heading,
  'description' => $description,
  'button' => $button,
  'list' => $list,
  'tagline' => $tagline,
  'image' => $image,
  'section_class' => $section_class, 
  'background_color' => $background_color,
  'text_color' => $text_color,
  'sub_heading_color' => $sub_heading_color,
  'overlap_section' => $overlap_section,
  'reverse_column' => $reverse_column,
);


set_query_var('block_data', $block_data);
$layout = get_field('layout');

if ($layout) {
  get_template_part('template-parts/blocks/content-with-image/content-with-image', $layout);
}

require get_template_directory() . '/inc/block-end.php'; ?>
