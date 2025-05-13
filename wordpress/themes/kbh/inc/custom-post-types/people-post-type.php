<?php



function person_post_type() {

	/**
	 * Post Type: People.
	 */

	$labels = [
		"name" => esc_html__( "People", "kbh" ),
		"singular_name" => esc_html__( "Person", "kbh" ),
		"menu_name" => esc_html__( "People", "kbh" ),
		"all_items" => esc_html__( "All People", "kbh" ),
		"add_new" => esc_html__( "Add new", "kbh" ),
		"add_new_item" => esc_html__( "Add new Person", "kbh" ),
		"edit_item" => esc_html__( "Edit Person", "kbh" ),
		"new_item" => esc_html__( "New Person", "kbh" ),
		"view_item" => esc_html__( "View Person", "kbh" ),
		"view_items" => esc_html__( "View People", "kbh" ),
		"search_items" => esc_html__( "Search People", "kbh" ),
		"not_found" => esc_html__( "No People found", "kbh" ),
		"not_found_in_trash" => esc_html__( "No People found in trash", "kbh" ),
		"parent" => esc_html__( "Parent Person:", "kbh" ),
		"featured_image" => esc_html__( "Featured image for this Person", "kbh" ),
		"set_featured_image" => esc_html__( "Set featured image for this Person", "kbh" ),
		"remove_featured_image" => esc_html__( "Remove featured image for this Person", "kbh" ),
		"use_featured_image" => esc_html__( "Use as featured image for this Person", "kbh" ),
		"archives" => esc_html__( "Person archives", "kbh" ),
		"insert_into_item" => esc_html__( "Insert into Person", "kbh" ),
		"uploaded_to_this_item" => esc_html__( "Upload to this Person", "kbh" ),
		"filter_items_list" => esc_html__( "Filter People list", "kbh" ),
		"items_list_navigation" => esc_html__( "People list navigation", "kbh" ),
		"items_list" => esc_html__( "People list", "kbh" ),
		"attributes" => esc_html__( "People attributes", "kbh" ),
		"name_admin_bar" => esc_html__( "Person", "kbh" ),
		"item_published" => esc_html__( "Person published", "kbh" ),
		"item_published_privately" => esc_html__( "Person published privately.", "kbh" ),
		"item_reverted_to_draft" => esc_html__( "Person reverted to draft.", "kbh" ),
		"item_scheduled" => esc_html__( "Person scheduled", "kbh" ),
		"item_updated" => esc_html__( "Person updated.", "kbh" ),
		"parent_item_colon" => esc_html__( "Parent Person:", "kbh" ),
	];

	$args = [
		"label" => esc_html__( "People", "kbh" ),
		"labels" => $labels,
		"description" => "",
		"public" => true,
		'publicly_queryable' => false, 
		"show_ui" => true,
		"has_archive" => true,
		"capability_type" => "post",
		"rewrite" => [ "slug" => "person", "with_front" => true ],
		"query_var" => true,
		"menu_icon" => "dashicons-universal-access",
		"supports" => [ "title", "editor", "thumbnail", "revisions", "author", "excerpt" ],
	];

	register_post_type( "person", $args );

	$taxonomy_labels = [
		'name' => esc_html__('Groups', 'kbh'),
		'singular_name' => esc_html__('Group', 'kbh'),
		'search_items' => esc_html__('Search Groups', 'kbh'),
		'all_items' => esc_html__('All Groups', 'kbh'),
		'parent_item' => esc_html__('Parent Group', 'kbh'),
		'parent_item_colon' => esc_html__('Parent Group:', 'kbh'),
		'edit_item' => esc_html__('Edit Group', 'kbh'),
		'update_item' => esc_html__('Update Group', 'kbh'),
		'add_new_item' => esc_html__('Add New Group', 'kbh'),
		'new_item_name' => esc_html__('New Group Name', 'kbh'),
		'menu_name' => esc_html__('Groups', 'kbh'),
	];

	$taxonomy_args = [
		'hierarchical' => true,
		'labels' => $taxonomy_labels,
		'show_ui' => true,
		'show_in_rest' => true,
		'show_admin_column' => true,
		'query_var' => true,
		'rewrite' => ['slug' => 'group'],
	];

	register_taxonomy('group', ['person'], $taxonomy_args);
	
	$taxonomy_labels_secondary = [
		'name' => esc_html__('Councils', 'kbh'),
		'singular_name' => esc_html__('Council', 'kbh'),
		'search_items' => esc_html__('Search Councils', 'kbh'),
		'all_items' => esc_html__('All Councils', 'kbh'),
		'parent_item' => esc_html__('Parent Council', 'kbh'),
		'parent_item_colon' => esc_html__('Parent Council:', 'kbh'),
		'edit_item' => esc_html__('Edit Council', 'kbh'),
		'update_item' => esc_html__('Update Council', 'kbh'),
		'add_new_item' => esc_html__('Add New Council', 'kbh'),
		'new_item_name' => esc_html__('New Council Name', 'kbh'),
		'menu_name' => esc_html__('Councils', 'kbh'),
	];

	$taxonomy_args_secondary = [
		'hierarchical' => true,
		'labels' => $taxonomy_labels_secondary,
		'show_ui' => true,
		'show_in_rest' => true,
		'show_admin_column' => true,
		'query_var' => true,
		'rewrite' => ['slug' => 'council'],
	];

	register_taxonomy('council', ['person'], $taxonomy_args_secondary);
	
}

add_action( 'init', 'person_post_type' );
