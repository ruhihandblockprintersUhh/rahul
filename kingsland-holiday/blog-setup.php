<?php
/**
 * Blog Setup Script
 * Run this file to set up the blog page and sample posts
 */

// Only run if accessing directly
if (basename($_SERVER['SCRIPT_NAME']) !== 'blog-setup.php') {
    return;
}

// Load WordPress
$wp_load_path = '../../../wp-load.php';
if (file_exists($wp_load_path)) {
    require_once($wp_load_path);
} else {
    die('WordPress not found. Please check the path.');
}

// Check if user is admin
if (!current_user_can('manage_options')) {
    die('You must be logged in as an administrator to run this setup.');
}

echo '<h1>Blog Setup</h1>';

// Create blog page if it doesn't exist
$blog_page = get_page_by_path('blog');
if (!$blog_page) {
    $blog_page_id = wp_insert_post(array(
        'post_title' => 'Travel Blog',
        'post_content' => 'Discover amazing travel stories, tips, and guides from our adventures around the world. From hidden gems to popular destinations, we share our experiences to help you plan your perfect journey.',
        'post_status' => 'publish',
        'post_type' => 'page',
        'post_name' => 'blog'
    ));
    echo '<p>✅ Blog page created with ID: ' . $blog_page_id . '</p>';
} else {
    echo '<p>ℹ️ Blog page already exists with ID: ' . $blog_page->ID . '</p>';
}

// Create some sample blog posts if none exist
$posts_count = wp_count_posts()->publish;
echo '<p>Current blog posts: ' . $posts_count . '</p>';

if ($posts_count < 3) {
    $sample_posts = array(
        array(
            'title' => '10 Hidden Gems in the Himalayas You Must Visit',
            'content' => 'The Himalayas hold countless secrets waiting to be discovered. From pristine mountain lakes to ancient monasteries perched on clifftops, these hidden gems offer experiences that will stay with you forever. Join us as we explore some of the most breathtaking and lesser-known destinations in the world\'s highest mountain range.',
            'category' => 'Mountain Adventures'
        ),
        array(
            'title' => 'A Complete Guide to Backpacking Through Rajasthan',
            'content' => 'Rajasthan, the land of kings, offers an incredible journey through India\'s rich history and vibrant culture. From the golden dunes of Jaisalmer to the blue city of Jodhpur, every corner tells a story. This comprehensive guide will help you plan the perfect backpacking adventure through this magical state.',
            'category' => 'Travel Guides'
        ),
        array(
            'title' => 'Best Time to Visit Kerala: A Seasonal Guide',
            'content' => 'Kerala, God\'s Own Country, is beautiful year-round, but knowing the best time to visit can make your trip even more memorable. Whether you\'re interested in the monsoons, beach weather, or hill station climate, we\'ve got you covered with this detailed seasonal guide to Kerala.',
            'category' => 'Travel Tips'
        ),
        array(
            'title' => 'Photography Tips for Capturing India\'s Wildlife',
            'content' => 'India\'s diverse wildlife offers incredible photography opportunities, from the majestic Bengal tiger to colorful birds in the Western Ghats. Learn essential techniques and tips for capturing stunning wildlife photos during your Indian safari adventures.',
            'category' => 'Photography'
        ),
        array(
            'title' => 'Street Food Adventures: Mumbai\'s Culinary Delights',
            'content' => 'Mumbai\'s street food scene is legendary, offering flavors that will tantalize your taste buds. From the famous vada pav to the sweet delights of kulfi, join us on a culinary journey through the bustling streets of India\'s financial capital.',
            'category' => 'Food & Culture'
        )
    );
    
    echo '<h2>Creating Sample Blog Posts</h2>';
    
    foreach ($sample_posts as $post_data) {
        // Create category if it doesn't exist
        $category = get_term_by('name', $post_data['category'], 'category');
        if (!$category) {
            $category_result = wp_insert_term($post_data['category'], 'category');
            $category_id = $category_result['term_id'];
            echo '<p>📂 Created category: ' . $post_data['category'] . '</p>';
        } else {
            $category_id = $category->term_id;
        }
        
        $post_id = wp_insert_post(array(
            'post_title' => $post_data['title'],
            'post_content' => $post_data['content'],
            'post_status' => 'publish',
            'post_type' => 'post',
            'post_category' => array($category_id)
        ));
        
        echo '<p>📝 Created blog post: ' . $post_data['title'] . ' (ID: ' . $post_id . ')</p>';
    }
} else {
    echo '<p>ℹ️ Sufficient blog posts already exist.</p>';
}

echo '<h2>✅ Blog Setup Completed Successfully!</h2>';
echo '<p><strong>Visit your blog:</strong> <a href="' . home_url('/blog/') . '" target="_blank">' . home_url('/blog/') . '</a></p>';
echo '<p><strong>Visit blog archive:</strong> <a href="' . home_url('/blog/') . '" target="_blank">' . home_url('/blog/') . '</a></p>';
echo '<p><strong>Admin Dashboard:</strong> <a href="' . admin_url() . '" target="_blank">WordPress Admin</a></p>';
?>
