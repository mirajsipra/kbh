<?php

if ( ! function_exists( 'kbh_register_nav_menu' ) ) {
  function kbh_register_nav_menu(){
    register_nav_menus( array(
      'primary' => esc_html__( 'Primary', 'kbh' ),
      'mobile' => esc_html__( 'Mobile', 'primaservice' ),
    ));
  }
  add_action( 'after_setup_theme', 'kbh_register_nav_menu', 0 );
}
