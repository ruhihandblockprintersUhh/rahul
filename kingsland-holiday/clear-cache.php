<?php
// Clear WordPress cache
if (function_exists('wp_cache_flush')) {
    wp_cache_flush();
}

// Clear object cache
if (function_exists('wp_cache_delete')) {
    wp_cache_delete_multiple(array());
}

// Force rewrite rules flush
if (function_exists('flush_rewrite_rules')) {
    flush_rewrite_rules(true);
}

echo "Cache cleared successfully!";
?>
