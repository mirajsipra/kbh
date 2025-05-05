<?php
/**
 * The template for displaying archive pages.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package kbh
 */

get_header(); 

	get_template_part( 'template-parts/partials/events/archive', 'events' );
	  
get_footer();
