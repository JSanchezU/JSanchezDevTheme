<?php

namespace Flynt\CustomPostTypes;

function registerProjectPostType()
{
    $labels = [
        'name' => __('Projects', 'flynt'),
        'singular_name' => __('Project', 'flynt'),
        'add_new' => __('Add New Project', 'flynt'),
        'add_new_item' => __('Add New Project', 'flynt'),
        'edit_item' => __('Edit Project', 'flynt'),
        'new_item' => __('New Project', 'flynt'),
        'view_item' => __('View Project', 'flynt'),
        'search_items' => __('Search Projects', 'flynt'),
        'not_found' => __('No projects found', 'flynt'),
        'not_found_in_trash' => __('No projects found in trash', 'flynt'),
    ];

    $args = [
        'labels' => $labels,
        'public' => true,
        'show_in_rest' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-portfolio',
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt'],
        'rewrite' => [
            'slug' => 'projects',
            'with_front' => false,
        ],
    ];

    register_post_type('project', $args);
}
add_action('init', '\\Flynt\\CustomPostTypes\\registerProjectPostType');

/**
 * Register taxonomies (Tags + Technologies)
 */

function registerProjectTaxonomies()
{
    // TAGS (WordPress / React / Shopify)
    register_taxonomy('project_tag', 'project', [
        'label' => __('Project Tags', 'flynt'),
        'rewrite' => ['slug' => 'project-tag'],
        'hierarchical' => false,
        'show_in_rest' => true,
    ]);

    // TECHNOLOGIES (PHP / ACF / MySQL / JS etc.)
    register_taxonomy('project_tech', 'project', [
        'label' => __('Project Technologies', 'flynt'),
        'rewrite' => ['slug' => 'project-tech'],
        'hierarchical' => false,
        'show_in_rest' => true,
    ]);
}
add_action('init', '\\Flynt\\CustomPostTypes\\registerProjectTaxonomies');
