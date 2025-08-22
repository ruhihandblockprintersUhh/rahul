<?php
/**
 * Manual Rewrite Rules Flush
 * Access this via: yoursite.com/wp-content/themes/kingsland-holiday/flush-rules.php
 */

// Include WordPress
if (!defined('ABSPATH')) {
    require_once('../../../wp-config.php');
    require_once('../../../wp-load.php');
}

// Flush rewrite rules
flush_rewrite_rules();

echo "✅ Rewrite rules flushed successfully!<br>";
echo "URL structure preserved: Plugin URLs + Theme Templates<br>";
echo "✅ Plugin URLs: /tour-packages/<br>";
echo "✅ Theme templates will be used for display<br>";
echo "Please test your tour package URLs.<br>";
?>
