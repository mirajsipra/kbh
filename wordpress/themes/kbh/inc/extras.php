<?php
/**
 * Custom functions that act independently of the theme templates.
 *
 * Eventually, some of the functionality here could be replaced by core features.
 *
 * @package kbh
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function kbh_body_classes( $classes ) {
	// Adds a class of group-blog to blogs with more than 1 published author.
	if ( is_multi_author() ) {
		$classes[] = 'group-blog';
	}

	// Adds a class of hfeed to non-singular pages.
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	return $classes;
}
add_filter( 'body_class', 'kbh_body_classes' );


add_filter('nav_menu_css_class', 'add_custom_li_class', 10, 4);
function add_custom_li_class($classes, $item, $args, $depth) {
    if (isset($args->theme_location) && $args->theme_location === 'primary') {
        $classes[] = 'nav-item'; 

         if (in_array('current-menu-item', $classes) ||
            in_array('current-page-ancestor', $classes) ||
            in_array('current-menu-parent', $classes))
             {
                $classes[] = 'active';
            }
    }
    return $classes;
}

// Add custom classes to menu <a> tags
add_filter('nav_menu_link_attributes', 'add_custom_a_class', 10, 4);
function add_custom_a_class($atts, $item, $args, $depth) {
    if (isset($args->theme_location) && $args->theme_location === 'primary') {
        $atts['class'] = 'nav-link'; 
    }
    return $atts;
}
add_filter('wpcf7_autop_or_not', '__return_false');

// Formated Event Date
function get_formatted_event_date($start_date, $end_date = '') {
    if (!$start_date) return '';

    $start_timestamp = strtotime($start_date);
    $end_timestamp = $end_date ? strtotime($end_date) : null;

    if ($end_timestamp && $end_date !== $start_date) {
        $start_month = date('F', $start_timestamp);
        $start_day = date('j', $start_timestamp);
        $end_month = date('F', $end_timestamp);
        $end_day = date('j', $end_timestamp);
        $end_year = date('Y', $end_timestamp);

        if ($start_month === $end_month) {
            return "$start_month $start_day-$end_day, $end_year";
        } else {
            return date('F j, Y', $start_timestamp) . " - $end_month $end_day, $end_year";
        }
    }

    return date('F j, Y', $start_timestamp);
}

add_action('template_redirect', function() {
    if (is_page('get-involved') && !is_page('all')) {
        wp_redirect(home_url('/get-involved/all/'), 301);
        exit;
    }
    if (is_page('students') && !is_page('energy-minor')) {
        wp_redirect(home_url('/students/energy-minor/'), 301);
        exit;
    }
    if (is_page('programs') && !is_page('energy-industry-nights')) {
        wp_redirect(home_url('students/programs/energy-industry-nights/'), 301);
        exit;
    }

    if (is_page('about') && !is_page('purpose')) {
       wp_redirect(home_url('about/purpose/'), 301);
       exit;
    }

    if (is_page('resources') && !is_page('student-groups')) {
        wp_redirect(home_url('students/resources/student-groups/'), 301);
        exit;
    }

});

function fix_upcoming_events_pagination($query) {
    if (!is_admin() && $query->is_main_query() && is_post_type_archive('events')) {
        $paged = get_query_var('paged') ? get_query_var('paged') : 1;
        $query->set('paged', $paged);
    }
}
add_action('pre_get_posts', 'fix_upcoming_events_pagination');

function get_youtube_id($url) {
    preg_match('/[\\?\\&]v=([^\\?\\&]+)/', $url, $matches);
    if (isset($matches[1])) {
        return $matches[1];
    }

    // fallback for short links like youtu.be/xyz
    preg_match('/youtu\.be\/([^\?]+)/', $url, $matches);
    return $matches[1] ?? '';
}


/**
 * Extract last name from post title and save as post meta
 */
add_action('save_post_person', 'extract_last_name_meta', 10, 3);
function extract_last_name_meta($post_id, $post, $update) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (wp_is_post_revision($post_id)) return;
    
    $title = get_the_title($post_id);
    $last_name = get_last_name_from_title($title);
    
    update_post_meta($post_id, '_last_name', $last_name);
}

/**
 * Helper function to extract last name from title
 */
function get_last_name_from_title($title) {
    $name_parts = explode(' ', trim($title));
    $last_name = end($name_parts);
    
    // Handle cases where the last name might have prefixes (like "de la Cruz")
    if (in_array(strtolower($last_name), ['de', 'van', 'von', 'la', 'le'])) {
        $last_name = prev($name_parts) . ' ' . $last_name;
    }
    
    return $last_name;
}

/**
 * Modify the query to sort by last name
 */
add_action('pre_get_posts', 'sort_persons_by_last_name');
function sort_persons_by_last_name($query) {
    if (!is_admin() && 
        $query->is_main_query() && 
        $query->get('post_type') === 'person' && 
        $query->get('orderby') === 'meta_value') {
        
        $query->set('meta_key', '_last_name');
        $query->set('orderby', 'meta_value');
        $query->set('order', 'ASC');
    }
}


$select_menu = get_field('select_menu');       // Desktop menu
$mobile_menu = get_field('mobile_menu');       // Mobile menu
$current_url = home_url(add_query_arg([], $_SERVER['REQUEST_URI']));

function render_custom_menu($menu_id, $current_url, $wrapper_class) {
  $menu_items = wp_get_nav_menu_items($menu_id);
  if ($menu_items) {
    echo '<div class="' . esc_attr($wrapper_class) . '"><ul class="list-reset">';
    foreach ($menu_items as $item) {
      $target = ($item->target) ? 'target="' . $item->target . '"' : '';
      $menu_class = 'nav-link ' . $item->class;

      $item_url = trailingslashit($item->url);
      $is_current = trailingslashit($current_url) === $item_url;
      $is_ancestor = strpos(trailingslashit($current_url), $item_url) === 0;

      if ($is_current || $is_ancestor) {
        $menu_class .= ' active';
      }

      echo '<li><a href="' . esc_url($item->url) . '" class="' . esc_attr($menu_class) . '" ' . $target . '>' . esc_html($item->title) . '</a></li>';
    }
    echo '</ul></div>';
  }
}