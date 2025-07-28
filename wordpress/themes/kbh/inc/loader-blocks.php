<?php

// Add Custom Blocks Panel in Gutenberg

function register_acf_block_types() {

    $blocks = [
      [
        'name'               => 'about-content',
        'title'              => 'About Content',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],  
      [
        'name'               => 'about-students',
        'title'              => 'About Students',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],  
      [
        'name'               => 'accordions',
        'title'              => 'Accordions',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],  
      [
        'name'               => 'banner',
        'title'              => 'Banner',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],  
      [
        'name'               => 'content-over-image',
        'title'              => 'Content Over Image',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],  
      [
        'name'               => 'content-with-image',
        'title'              => 'Content With Image',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],  
      [
        'name'               => 'content-with-image-card',
        'title'              => 'Content With Image Card',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],  
      [
        'name'               => 'content-with-background',
        'title'              => 'Content With Background',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],  
      [
        'name'               => 'content-with-accordions',
        'title'              => 'Content With Accordions',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],  
      [
        'name'               => 'councils',
        'title'              => 'Councils',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],  
      [
        'name'               => 'contact-us',
        'title'              => 'Contact Us',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],  
      [
        'name'               => 'grid-items',
        'title'              => 'Grid Items',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],  
      [
        'name'               => 'events',
        'title'              => 'Events',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],  
      [
        'name'               => 'energy-components',
        'title'              => 'Energy Components',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],  
      [
        'name'               => 'get-connected',
        'title'              => 'Get Connected',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],  
      [
        'name'               => 'image-carousel',
        'title'              => 'Image Carousel',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],  
      [
        'name'               => 'get-involved',
        'title'              => 'Get Involved',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],  
      [
        'name'               => 'generic-content',
        'title'              => 'Generic Content',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],  
      [
        'name'               => 'hero',
        'title'              => 'Hero',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],  
      [
        'name'               => 'hero-inner',
        'title'              => 'Hero Inner',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],  
      [
        'name'               => 'honors',
        'title'              => 'Honors',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],
      [
        'name'               => 'image-slider',
        'title'              => 'Image Slider',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],  
      [
        'name'               => 'impact',
        'title'              => 'Impact',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],  
      [
        'name'               => 'job-board',
        'title'              => 'Job Board',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],  
      [
        'name'               => 'media',
        'title'              => 'Media',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],   
      [
        'name'               => 'notes',
        'title'              => 'Notes',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],
      [
        'name'               => 'nav-menu',
        'title'              => 'Nav Menu',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],
      [
        'name'               => 'our-mission',
        'title'              => 'Our Mission',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],   
      [
        'name'               => 'our-stats',
        'title'              => 'Our Stats',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],   
      [
        'name'               => 'our-people',
        'title'              => 'Our People',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],   
      [
        'name'               => 'programs',
        'title'              => 'Programs',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],   
      [
        'name'               => 'student-stats',
        'title'              => 'Student Stats',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],   
      [
        'name'               => 'spacer',
        'title'              => 'Spacer',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],  
      [
        'name'               => 'symposium',
        'title'              => 'Symposium',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ], 
      [
        'name'               => 'student-groups',
        'title'              => 'Student Groups',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],  
      [
        'name'               => 'testimonials',
        'title'              => 'Testimonials',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],  
      [
        'name'               => 'title-with-description',
        'title'              => 'Title With Description',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],  
      [
        'name'               => 'treks-image-with-content',
        'title'              => 'Treks Image With Content',
        'category'           => ['custom-theme', 'kbh', 'acf-theme' ],
      ],  
    
    ];

    foreach ($blocks as $block ) {
      acf_register_block_type(array(
        'name'              => $block['name'],
        'title'             => sprintf(__('kbh %s', 'kbh '), $block['title']),
        'description'       => sprintf(__('kbh  %s block', 'kbh '), $block['title']),
        'render_template'   => "template-parts/blocks/{$block['name']}/block-{$block['name']}.php",
        'category'          => 'project',
        'icon'              => '',
        'align'             => 'full',
        'mode'              => 'preview',
        'supports'          => array(
            'align' => array('full'),
            'mode'  => false,
            'anchor' => true,
            'jsx' => true
        ),
        'enqueue_assets' 	=> function(){
          wp_enqueue_style('admin-acf-blocks', get_template_directory_uri() . '/assets/css/admin-acf-blocks.css', array(), filemtime(get_template_directory() . '/assets/css/admin-acf-blocks.css'));
        }
      ));
    }
  }
  

// Check if function exists and hook into setup.
if( function_exists('acf_register_block_type') ) {
    add_action('acf/init', 'register_acf_block_types');
}

add_action('acf/validate_save_post', 'ct_validate_save_post', 5);
function ct_validate_save_post() {
  // bail early if no $_POST
  foreach ($_POST as $key => $value) {
    if (strpos($key, 'acf') === 0) {
      if (!empty($_POST[$key])) {
        acf_validate_values($_POST[$key], $key);
      }
    }
  }
}

add_filter( 'acf/load_field/name=nav_menu', 'wd_nav_menus_load' );
function wd_nav_menus_load( $field ) {

     $menus = wp_get_nav_menus();

     if ( ! empty( $menus ) ) {

          foreach ( $menus as $menu ) {
               $field['choices'][ $menu->slug ] = $menu->name;
          }

     }

     return $field;

}
add_filter( 'acf/load_field/name=quick_links', 'wd_quick_links_load' );
function wd_quick_links_load( $field ) {
     $menus = wp_get_nav_menus();
     if ( ! empty( $menus ) ) {
          foreach ( $menus as $menu ) {
               $field['choices'][ $menu->slug ] = $menu->name;
          }
     }
     return $field;
}


add_filter( 'acf/load_field/name=select_menu', 'wd_select_menu_hero' );
function wd_select_menu_hero( $field ) {

     $menus = wp_get_nav_menus();

     if ( ! empty( $menus ) ) {

          foreach ( $menus as $menu ) {
               $field['choices'][ $menu->slug ] = $menu->name;
          }

     }

     return $field;

}
add_filter( 'acf/load_field/name=mobile_menu', 'wd_mobile_menu_hero' );
function wd_mobile_menu_hero( $field ) {

     $menus = wp_get_nav_menus();

     if ( ! empty( $menus ) ) {

          foreach ( $menus as $menu ) {
               $field['choices'][ $menu->slug ] = $menu->name;
          }

     }

     return $field;

}


add_filter( 'acf/load_field/name=nav_menu', 'wd_nav_menu' );
function wd_nav_menu( $field ) {
     $menus = wp_get_nav_menus();
     if ( ! empty( $menus ) ) {
          foreach ( $menus as $menu ) {
               $field['choices'][ $menu->slug ] = $menu->name;
          }
     }
     return $field;
}
