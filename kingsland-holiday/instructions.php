<?php
/**
 * Force flush rewrite rules by visiting any WordPress page
 * This will trigger the function in functions.php
 */

// Instead of running directly, let's trigger the option deletion
// which will cause the next page load to flush rewrite rules

echo "To flush rewrite rules:\n";
echo "1. Visit your WordPress admin dashboard: http://localhost/wordpress/wp-admin/\n";
echo "2. The rewrite rules will be automatically flushed\n";
echo "3. Then try: http://localhost/wordpress/destination/sikkim/\n";
?>
