<?php

namespace App\Controllers;

class Ajax
{
    public static function handleSearch()
    {
        // Verify nonce (X-WP-Nonce header)
        if (!wp_verify_nonce($_SERVER['HTTP_X_WP_NONCE'], 'sage-nonce')) {
            wp_send_json_error('Invalid nonce', 401);
        }

        // Get search term
        $search = sanitize_text_field($_GET['search']);

        // Query all search results
        $query = new \WP_Query([
            's' => $search,
            'post_status' => 'publish',
            'posts_per_page' => 15,
        ]);

        // Prepare response
        $response = [];

        // Loop through results
        foreach ($query->posts as $post) {
            $response[] = [
                'title' => $post->post_title,
                'excerpt' => $post->post_excerpt ?: wp_trim_words($post->post_content, 40) . '...',
                'url' => get_permalink($post),
            ];
        }

        // Send response
        wp_send_json_success($response);
    }

    public static function handleGetPosts()
    {
        // Verify nonce (X-WP-Nonce header)
        if (!wp_verify_nonce($_SERVER['HTTP_X_WP_NONCE'], 'sage-nonce')) {
            wp_send_json_error('Invalid nonce', 401);
        }

        // Get page number
        $page = sanitize_text_field($_GET['page'] ?? 1);

        // Get category
        $category = sanitize_text_field($_GET['category'] ?? null);

        // Get tag
        $tag = sanitize_text_field($_GET['tag'] ?? null);

        // Get class
        $class = sanitize_text_field($_GET['class'] ?? null);

        $args = [
            'post_type' => 'post',
            'post_status' => 'publish',
            'posts_per_page' => 7,
            'paged' => $page,
        ];

        // Add category to query
        if ($category) {
            $args['category_name'] = $category;
        }

        // Add tag to query
        if ($tag) {
            $args['tag'] = $tag;
        }

        // Add custom taxonomy class to query
        if ($class) {
            $args['tax_query'] = array(
                array(
                    'taxonomy' => 'class',
                    'field'    => 'slug',
                    'terms'    => $class,
                ),
            );
        }

        // Query all blog posts
        $query = new \WP_Query($args);

        // Prepare response
        $response = [];

        // Loop through results
        foreach ($query->posts as $post) {
            // Categories
            $categories = get_the_category($post->ID);
            $categories = array_map(function ($category) use ($post) {
                return [
                    'name' => $category->name,
                    'color' => $post->forced_cat_color ?? getCategoryColour($category)
                ];
            }, $categories);

            // Add post to response
            $response[] = [
                'ID' => $post->ID,
                'title' => $post->post_title,
                'bg_color' => $post->bg_color ?? '#F1EAE4',
                'permalink' => get_permalink($post),
                'thumbnail' => get_the_post_thumbnail_url($post->ID, 'large'),
                'excerpt' => $post->post_excerpt ?: wp_trim_words($post->post_content, 40) . '...',
                'categories' => $categories,
                'url' => get_permalink($post),
                'reading_time' => get_field('reading_time', $post->ID),
            ];
        }

        // Send response
        wp_send_json_success([
            'posts' => $response,
            'total_pages' => $query->max_num_pages,
            'current_page' => $page,
        ]);
    }

    public static function handleGetPartners()
    {
        // Verify nonce (X-WP-Nonce header)
        if (!wp_verify_nonce($_SERVER['HTTP_X_WP_NONCE'], 'sage-nonce')) {
            wp_send_json_error('Invalid nonce', 401);
        }

        // Get the page number
        $page = sanitize_text_field($_GET['page'] ?? 1);

        // Get category
        $expertise = sanitize_text_field($_GET['expertise'] ?? null);

        $args = [
            'post_type' => 'partner',
            'post_status' => 'publish',
            'posts_per_page' => 7,
            'paged' => $page,
        ];

        // Add category to query
        if ($expertise) {
            $args['tax_query'] = [
                [
                    'taxonomy' => 'expertise',
                    'field'    => 'slug',
                    'terms'    => $expertise,
                ],
            ];
        }

        // Query all blog posts
        $query = new \WP_Query($args);

        // Prepare response
        $response = [];

        // Loop through results
        foreach ($query->posts as $post) {
            // Categories
            $expertise_terms = get_the_terms($post->ID, 'expertise');
            $expertise_terms = array_map(function ($expertise) use ($post) {
                return [
                    'name' => $expertise->name,
                    'color' => '#D9D3CD'
                ];
            }, $expertise_terms);

            // Add post to response
            $response[] = [
                'ID' => $post->ID,
                'title' => $post->post_title,
                'bg_color' => $post->bg_color ?? '#F1EAE4',
                'permalink' => get_permalink($post),
                'thumbnail' => get_the_post_thumbnail_url($post->ID, 'large'),
                'excerpt' => $post->post_excerpt ?: wp_trim_words($post->post_content, 40) . '...',
                'categories' => $expertise_terms,
                'url' => get_permalink($post),
                'featured' => get_field('featured', $post->ID),
            ];
        }

        // Send response
        wp_send_json_success([
            'posts' => $response,
            'total_pages' => $query->max_num_pages,
            'current_page' => $page,
        ]);
    }
}
