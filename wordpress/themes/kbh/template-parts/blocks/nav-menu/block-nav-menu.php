<?php
$blockRootClasses = 'block-nav-menu';
if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';

$select_menu = get_field('nav_menu');
if ($select_menu) {
  $menu_items = wp_get_nav_menu_items($select_menu);
  if ($menu_items) {
    echo '<section class="navigation-menu"><div class="container"><ul class="list-reset d-flex justify-content-center">';
    
    $current_url = home_url(add_query_arg([], $_SERVER['REQUEST_URI']));

    foreach ($menu_items as $item) {
      $target = ($item->target) ? 'target="' . $item->target . '"' : '';
      $menu_class = 'navigation-link ' . $item->class;

      // Make both parent and child pages active
      $item_url = trailingslashit($item->url);
      $is_current = trailingslashit($current_url) === $item_url;
      $is_ancestor = strpos(trailingslashit($current_url), $item_url) === 0;

      if ($is_current || $is_ancestor) {
        $menu_class .= ' active';
      }

      echo '<li><a href="' . esc_url($item->url) . '" class="' . esc_attr($menu_class) . '" ' . $target . '>' . esc_html($item->title) . '</a></li>';
    }

    echo '</ul></div></section>';
  }
}

require get_template_directory() . '/inc/block-end.php';
?>
