<?php
function media_post_type() {

    $labels = [
		"name" => esc_html__( "Media", "kbh" ),
		"singular_name" => esc_html__( "Media", "kbh" ),
		"menu_name" => esc_html__( "Media", "kbh" ),
		"all_items" => esc_html__( "All Media", "kbh" ),
		"add_new" => esc_html__( "Add new", "kbh" ),
		"add_new_item" => esc_html__( "Add new Media", "kbh" ),
		"edit_item" => esc_html__( "Edit Media", "kbh" ),
		"new_item" => esc_html__( "New Media", "kbh" ),
		"view_item" => esc_html__( "View Media", "kbh" ),
		"view_items" => esc_html__( "View Media", "kbh" ),
		"search_items" => esc_html__( "Search Media", "kbh" ),
		"not_found" => esc_html__( "No Media found", "kbh" ),
		"not_found_in_trash" => esc_html__( "No Media found in trash", "kbh" ),
		"parent" => esc_html__( "Parent Media:", "kbh" ),
		"featured_image" => esc_html__( "Featured image for this Media", "kbh" ),
		"set_featured_image" => esc_html__( "Set featured image for this Media", "kbh" ),
		"remove_featured_image" => esc_html__( "Remove featured image for this Media", "kbh" ),
		"use_featured_image" => esc_html__( "Use as featured image for this Media", "kbh" ),
		"archives" => esc_html__( "Media archives", "kbh" ),
		"insert_into_item" => esc_html__( "Insert into Media", "kbh" ),
		"uploaded_to_this_item" => esc_html__( "Upload to this Media", "kbh" ),
		"filter_items_list" => esc_html__( "Filter Media list", "kbh" ),
		"items_list_navigation" => esc_html__( "Media list navigation", "kbh" ),
		"items_list" => esc_html__( "Media list", "kbh" ),
		"attributes" => esc_html__( "Media attributes", "kbh" ),
		"name_admin_bar" => esc_html__( "Media", "kbh" ),
		"item_published" => esc_html__( "Media published", "kbh" ),
		"item_published_privately" => esc_html__( "Media published privately.", "kbh" ),
		"item_reverted_to_draft" => esc_html__( "Media reverted to draft.", "kbh" ),
		"item_scheduled" => esc_html__( "Media scheduled", "kbh" ),
		"item_updated" => esc_html__( "Media updated.", "kbh" ),
		"parent_item_colon" => esc_html__( "Parent Media:", "kbh" ),
	];

	$args = [
		"label" => esc_html__( "Media", "kbh" ),
		"labels" => $labels,
		"description" => "",
		"public" => true,
		"show_ui" => true,
		"has_archive" => true,
		"capability_type" => "post",
		"rewrite" => [ "slug" => "media", "with_front" => false ],
		"query_var" => true,
		"menu_icon" => "dashicons-megaphone",
		"supports" => [ "title", "editor", "thumbnail", "revisions", "author", "excerpt" ],
	];

	register_post_type( "media", $args );

    $taxonomy_labels = [
		'name' => esc_html__('Media Types', 'kbh'),
		'singular_name' => esc_html__('Media Type', 'kbh'),
		'search_items' => esc_html__('Search Media Types', 'kbh'),
		'all_items' => esc_html__('All Media Types', 'kbh'),
		'parent_item' => esc_html__('Parent Media Type', 'kbh'),
		'parent_item_colon' => esc_html__('Parent Media Type:', 'kbh'),
		'edit_item' => esc_html__('Edit Media Type', 'kbh'),
		'update_item' => esc_html__('Update Media Type', 'kbh'),
		'add_new_item' => esc_html__('Add New Media Type', 'kbh'),
		'new_item_name' => esc_html__('New Media Type Name', 'kbh'),
		'menu_name' => esc_html__('Media Types', 'kbh'),
	];

	$taxonomy_args = [
		'hierarchical' => true,
		'labels' => $taxonomy_labels,
		'show_ui' => true,
		'show_in_rest' => true,
		'show_admin_column' => true,
		'query_var' => true,
		'rewrite' => ['slug' => 'media-type'],
	];

	register_taxonomy('media_types', ['media'], $taxonomy_args);
}

add_action( 'init', 'media_post_type' );
