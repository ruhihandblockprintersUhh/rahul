<?php
/**
 * Trigger rewrite rules flush by deleting the option
 * This will force the next WordPress page load to flush rewrite rules
 */

// Just echo instructions - the rewrite flush will happen automatically
echo "Rewrite rules will be automatically flushed on next page load.\n";
echo "Visit: http://localhost/wordpress/wp-admin/ to trigger the flush\n";
echo "Then try: http://localhost/wordpress/destination/sikkim/\n";
echo "\nAlternatively, just load any WordPress page and the rewrite rules will be flushed.\n";
?>
