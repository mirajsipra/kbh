<?php

function event_post_type()
{
	$labels = [
		"name" => esc_html__("Events", "kbh"),
		"singular_name" => esc_html__("Event", "kbh"),
		"menu_name" => esc_html__("Events", "kbh"),
		"all_items" => esc_html__("All Events", "kbh"),
		"add_new" => esc_html__("Add new", "kbh"),
		"add_new_item" => esc_html__("Add new Event", "kbh"),
		"edit_item" => esc_html__("Edit Event", "kbh"),
		"new_item" => esc_html__("New Event", "kbh"),
		"view_item" => esc_html__("View Event", "kbh"),
		"view_items" => esc_html__("View Events", "kbh"),
		"search_items" => esc_html__("Search Events", "kbh"),
		"not_found" => esc_html__("No Events found", "kbh"),
		"not_found_in_trash" => esc_html__("No Events found in trash", "kbh"),
		"parent" => esc_html__("Parent Event:", "kbh"),
		"featured_image" => esc_html__("Featured image for this Event", "kbh"),
		"set_featured_image" => esc_html__("Set featured image for this Event", "kbh"),
		"remove_featured_image" => esc_html__("Remove featured image for this Event", "kbh"),
		"use_featured_image" => esc_html__("Use as featured image for this Event", "kbh"),
		"archives" => esc_html__("Event archives", "kbh"),
		"insert_into_item" => esc_html__("Insert into Event", "kbh"),
		"uploaded_to_this_item" => esc_html__("Upload to this Event", "kbh"),
		"filter_items_list" => esc_html__("Filter Events list", "kbh"),
		"items_list_navigation" => esc_html__("Events list navigation", "kbh"),
		"items_list" => esc_html__("Events list", "kbh"),
		"attributes" => esc_html__("Events attributes", "kbh"),
		"name_admin_bar" => esc_html__("Event", "kbh"),
		"item_published" => esc_html__("Event published", "kbh"),
		"item_published_privately" => esc_html__("Event published privately.", "kbh"),
		"item_reverted_to_draft" => esc_html__("Event reverted to draft.", "kbh"),
		"item_scheduled" => esc_html__("Event scheduled", "kbh"),
		"item_updated" => esc_html__("Event updated.", "kbh"),
		"parent_item_colon" => esc_html__("Parent Event:", "kbh"),
	];

	$args = [
		"label" => esc_html__("Events", "kbh"),
		"labels" => $labels,
		"description" => "",
		"public" => true,
		"has_archive" => true,
		"capability_type" => "post",
		"can_export" => true,
		"rewrite" => ["slug" => "events", "with_front" => true],
		"query_var" => true,
		"menu_icon" => "dashicons-tickets-alt",
		"supports" => [ "title", "editor", "thumbnail", "revisions", "author", "excerpt" ],
		"taxonomies" => ["programs"],
	];

	register_post_type('events', $args);

	$taxonomy_labels = [
		'name' => esc_html__('Event Types', 'kbh'),
		'singular_name' => esc_html__('Event Type', 'kbh'),
		'search_items' => esc_html__('Search Event Types', 'kbh'),
		'all_items' => esc_html__('All Event Types', 'kbh'),
		'parent_item' => esc_html__('Parent Event Type', 'kbh'),
		'parent_item_colon' => esc_html__('Parent Event Type:', 'kbh'),
		'edit_item' => esc_html__('Edit Event Type', 'kbh'),
		'update_item' => esc_html__('Update Event Type', 'kbh'),
		'add_new_item' => esc_html__('Add New Event Type', 'kbh'),
		'new_item_name' => esc_html__('New Event Type Name', 'kbh'),
		'menu_name' => esc_html__('Event Types', 'kbh'),
	];

	$taxonomy_args = [
		'hierarchical' => true,
		'labels' => $taxonomy_labels,
		'show_ui' => true,
		'show_in_rest' => true,
		'show_admin_column' => true,
		'query_var' => true,
		'rewrite' => ['slug' => 'event-type'],
	];

	register_taxonomy('event_types', ['events'], $taxonomy_args);

}
add_action('init', 'event_post_type', 0);