<?php



function job_post_type() {

	/**
	 * Post Type: Jobs.
	 */

	$labels = [
		"name" => esc_html__( "Jobs", "kbh" ),
		"singular_name" => esc_html__( "Job", "kbh" ),
		"menu_name" => esc_html__( "Jobs", "kbh" ),
		"all_items" => esc_html__( "All Jobs", "kbh" ),
		"add_new" => esc_html__( "Add new", "kbh" ),
		"add_new_item" => esc_html__( "Add new Job", "kbh" ),
		"edit_item" => esc_html__( "Edit Job", "kbh" ),
		"new_item" => esc_html__( "New Job", "kbh" ),
		"view_item" => esc_html__( "View Job", "kbh" ),
		"view_items" => esc_html__( "View Jobs", "kbh" ),
		"search_items" => esc_html__( "Search Jobs", "kbh" ),
		"not_found" => esc_html__( "No Jobs found", "kbh" ),
		"not_found_in_trash" => esc_html__( "No Jobs found in trash", "kbh" ),
		"parent" => esc_html__( "Parent Job:", "kbh" ),
		"featured_image" => esc_html__( "Featured image for this Job", "kbh" ),
		"set_featured_image" => esc_html__( "Set featured image for this Job", "kbh" ),
		"remove_featured_image" => esc_html__( "Remove featured image for this Job", "kbh" ),
		"use_featured_image" => esc_html__( "Use as featured image for this Job", "kbh" ),
		"archives" => esc_html__( "Job archives", "kbh" ),
		"insert_into_item" => esc_html__( "Insert into Job", "kbh" ),
		"uploaded_to_this_item" => esc_html__( "Upload to this Job", "kbh" ),
		"filter_items_list" => esc_html__( "Filter Jobs list", "kbh" ),
		"items_list_navigation" => esc_html__( "Jobs list navigation", "kbh" ),
		"items_list" => esc_html__( "Jobs list", "kbh" ),
		"attributes" => esc_html__( "Jobs attributes", "kbh" ),
		"name_admin_bar" => esc_html__( "Job", "kbh" ),
		"item_published" => esc_html__( "Job published", "kbh" ),
		"item_published_privately" => esc_html__( "Job published privately.", "kbh" ),
		"item_reverted_to_draft" => esc_html__( "Job reverted to draft.", "kbh" ),
		"item_scheduled" => esc_html__( "Job scheduled", "kbh" ),
		"item_updated" => esc_html__( "Job updated.", "kbh" ),
		"parent_item_colon" => esc_html__( "Parent Job:", "kbh" ),
	];

	$args = [
		"label" => esc_html__( "Jobs", "kbh" ),
		"labels" => $labels,
		"description" => "",
		"public" => true,
		'publicly_queryable' => true, 
		"show_ui" => true,
		"has_archive" => true,
		"capability_type" => "post",
		"rewrite" => [ "slug" => "Job", "with_front" => true ],
		"query_var" => true,
		"menu_icon" => "dashicons-groups",
		"supports" => [ "title", "editor", "thumbnail", "revisions", "author", "excerpt" ],
	];

	register_post_type( "Job", $args );

	$taxonomy_labels = [
		'name' => esc_html__('job Types', 'kbh'),
		'singular_name' => esc_html__('Job Type', 'kbh'),
		'search_items' => esc_html__('Search job Types', 'kbh'),
		'all_items' => esc_html__('All job Types', 'kbh'),
		'parent_item' => esc_html__('Parent Job Type', 'kbh'),
		'parent_item_colon' => esc_html__('Parent Job Type:', 'kbh'),
		'edit_item' => esc_html__('Edit Job Type', 'kbh'),
		'update_item' => esc_html__('Update Job Type', 'kbh'),
		'add_new_item' => esc_html__('Add New Job Type', 'kbh'),
		'new_item_name' => esc_html__('New Job Type Name', 'kbh'),
		'menu_name' => esc_html__('job Types', 'kbh'),
	];

	$taxonomy_args = [
		'hierarchical' => true,
		'labels' => $taxonomy_labels,
		'show_ui' => true,
		'show_in_rest' => true,
		'show_admin_column' => true,
		'query_var' => true,
		'rewrite' => ['slug' => 'job-type'],
	];

	register_taxonomy('job-type', ['job'], $taxonomy_args);
	
}

add_action( 'init', 'job_post_type' );
