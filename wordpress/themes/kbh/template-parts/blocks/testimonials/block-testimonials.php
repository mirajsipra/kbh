<?php
$blockRootClasses = 'block-testimonials';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';

$layout = get_field('layout');

if ($layout) {
  get_template_part('template-parts/blocks/testimonials/testimonial', $layout);
}
  require get_template_directory() . '/inc/block-end.php';
?>