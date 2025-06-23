<?php 
class Walker_Mobile_Menu extends Walker_Nav_Menu {

  function start_lvl(&$output, $depth = 0, $args = null) {
    $indent = str_repeat("\t", $depth);
    $output .= "\n$indent<ul class=\"dropdown-menu\">\n";
  }

  function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
    $classes = empty($item->classes) ? [] : (array) $item->classes;
    $has_children = in_array('menu-item-has-children', $classes);
    $is_submenu = $depth > 0;

    $output .= '<li class="nav-item' . ($has_children ? ' dropdown' : '') . '">';

    // Set proper class for <a>
    $link_class = ($depth > 0) ? 'dropdown-item' : 'nav-link';

    $output .= '<a href="' . esc_url($item->url) . '" class="' . esc_attr($link_class) . '">' . esc_html($item->title) . '</a>';

    // Add toggle only for top-level items with children
    if ($has_children && $depth === 0) {
      $output .= '<a class="dropdown-toggle adjust-icon" role="button" data-bs-toggle="dropdown" aria-expanded="false">';
      $output .= '<svg xmlns="http://www.w3.org/2000/svg" width="17" height="18" viewBox="0 0 17 18" fill="none">
        <line x1="8.5" y1="0.439453" x2="8.5" y2="17.4395" stroke="#BF5700" />
        <line x1="17" y1="8.93945" y2="8.93945" stroke="#BF5700" />
      </svg></a>';
    }
  }

  function end_el(&$output, $item, $depth = 0, $args = null) {
    $output .= "</li>\n";
  }

  function end_lvl(&$output, $depth = 0, $args = null) {
    $output .= "</ul>\n";
  }
}

