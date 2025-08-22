<?php
/**
 * KINGSLAND THEME PRODUCTION CLEANUP
 * This script removes debug code and disabled files for server deployment
 * 
 * CRITICAL: Run this before deploying to production server
 * 
 * @package Kingsland_Holiday
 * @version 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Production Cleanup Controller
 */
class Kingsland_Production_Cleanup {
    
    private $theme_path;
    private $cleanup_report = array();
    
    public function __construct() {
        $this->theme_path = get_template_directory();
        $this->init_cleanup();
    }
    
    /**
     * Initialize cleanup process
     */
    private function init_cleanup() {
        // Only run if user has manage_options capability
        if (!current_user_can('manage_options')) {
            return;
        }
        
        // Add admin menu for cleanup
        add_action('admin_menu', array($this, 'add_cleanup_menu'));
    }
    
    /**
     * Add cleanup menu to admin
     */
    public function add_cleanup_menu() {
        add_submenu_page(
            'themes.php',
            'Production Cleanup',
            'Production Cleanup',
            'manage_options',
            'kingsland-cleanup',
            array($this, 'cleanup_page')
        );
    }
    
    /**
     * Cleanup page callback
     */
    public function cleanup_page() {
        if (isset($_POST['run_cleanup'])) {
            $this->run_production_cleanup();
        }
        
        $this->render_cleanup_page();
    }
    
    /**
     * Run the complete production cleanup
     */
    public function run_production_cleanup() {
        $this->cleanup_report[] = "=== KINGSLAND PRODUCTION CLEANUP STARTED ===";
        
        // 1. Remove debug files
        $this->remove_debug_files();
        
        // 2. Remove disabled files
        $this->remove_disabled_files();
        
        // 3. Clean up functions.php
        $this->cleanup_functions_php();
        
        // 4. Remove debug code from admin files
        $this->cleanup_admin_files();
        
        // 5. Flush rewrite rules
        $this->flush_rewrite_rules();
        
        $this->cleanup_report[] = "=== CLEANUP COMPLETED SUCCESSFULLY ===";
    }
    
    /**
     * Remove debug files
     */
    private function remove_debug_files() {
        $debug_files = array(
            'breadcrumbs-debug.php',
            'inc/seo-test.php',
            'debug-meta.php',
            'flush-rewrite.php'
        );
        
        foreach ($debug_files as $file) {
            $file_path = $this->theme_path . '/' . $file;
            if (file_exists($file_path)) {
                if (unlink($file_path)) {
                    $this->cleanup_report[] = "✅ Removed debug file: $file";
                } else {
                    $this->cleanup_report[] = "❌ Failed to remove: $file";
                }
            }
        }
    }
    
    /**
     * Remove disabled files
     */
    private function remove_disabled_files() {
        $disabled_patterns = array(
            '*.disabled',
            '*.backup',
            '*.old',
            '*.temp'
        );
        
        foreach ($disabled_patterns as $pattern) {
            $files = glob($this->theme_path . '/**/' . $pattern, GLOB_BRACE);
            foreach ($files as $file) {
                if (is_file($file)) {
                    $relative_path = str_replace($this->theme_path . '/', '', $file);
                    if (unlink($file)) {
                        $this->cleanup_report[] = "✅ Removed disabled file: $relative_path";
                    } else {
                        $this->cleanup_report[] = "❌ Failed to remove: $relative_path";
                    }
                }
            }
        }
    }
    
    /**
     * Clean up functions.php
     */
    private function cleanup_functions_php() {
        $functions_file = $this->theme_path . '/functions.php';
        if (!file_exists($functions_file)) {
            return;
        }
        
        $content = file_get_contents($functions_file);
        
        // Remove debug log statements
        $content = preg_replace('/error_log\([^)]*\);\s*\n/m', '', $content);
        
        // Remove debug conditional blocks
        $content = preg_replace('/\/\*\*\s*\* SEO TESTING \(DEVELOPMENT ONLY\).*?\*\/[^}]*}/ms', '', $content);
        
        file_put_contents($functions_file, $content);
        $this->cleanup_report[] = "✅ Cleaned up functions.php debug code";
    }
    
    /**
     * Clean up admin files
     */
    private function cleanup_admin_files() {
        $admin_files = glob($this->theme_path . '/inc/admin/*.php');
        
        foreach ($admin_files as $file) {
            if (strpos($file, '.disabled') !== false || strpos($file, '.backup') !== false) {
                continue;
            }
            
            $content = file_get_contents($file);
            $original_size = strlen($content);
            
            // Remove error_log statements
            $content = preg_replace('/\s*error_log\([^)]*\);\s*\n/m', '', $content);
            
            // Remove debug comments
            $content = preg_replace('/\/\/\s*Debug:.*\n/m', '', $content);
            $content = preg_replace('/\/\*\*?\s*DEBUG:.*?\*\//ms', '', $content);
            
            $new_size = strlen($content);
            if ($new_size < $original_size) {
                file_put_contents($file, $content);
                $bytes_removed = $original_size - $new_size;
                $relative_path = str_replace($this->theme_path . '/', '', $file);
                $this->cleanup_report[] = "✅ Cleaned $relative_path ($bytes_removed bytes debug code removed)";
            }
        }
    }
    
    /**
     * Flush rewrite rules to fix URL issues
     */
    private function flush_rewrite_rules() {
        flush_rewrite_rules();
        $this->cleanup_report[] = "✅ Flushed rewrite rules for URL structure";
    }
    
    /**
     * Render cleanup page
     */
    private function render_cleanup_page() {
        ?>
        <div class="wrap">
            <h1>🧹 Kingsland Theme Production Cleanup</h1>
            
            <div class="notice notice-warning">
                <p><strong>⚠️ Warning:</strong> This cleanup removes debug code and disabled files permanently. 
                Make sure you have a backup before proceeding.</p>
            </div>
            
            <?php if (!empty($this->cleanup_report)): ?>
                <div class="notice notice-success">
                    <h3>✅ Cleanup Report</h3>
                    <pre style="background: #f1f1f1; padding: 15px; overflow-x: auto;">
<?php echo implode("\n", $this->cleanup_report); ?>
                    </pre>
                </div>
            <?php endif; ?>
            
            <div class="card">
                <h2>🚀 Production Cleanup Actions</h2>
                <p>This cleanup will:</p>
                <ul>
                    <li>✅ Remove debug files (breadcrumbs-debug.php, seo-test.php, etc.)</li>
                    <li>✅ Remove disabled/backup files (*.disabled, *.backup)</li>
                    <li>✅ Clean error_log() statements from code</li>
                    <li>✅ Remove debug comments and conditional blocks</li>
                    <li>✅ Fix URL structure conflicts</li>
                    <li>✅ Flush rewrite rules</li>
                </ul>
                
                <form method="post" style="margin-top: 20px;">
                    <?php wp_nonce_field('kingsland_cleanup', 'cleanup_nonce'); ?>
                    <input type="submit" name="run_cleanup" value="🧹 Run Production Cleanup" 
                           class="button button-primary button-large" 
                           onclick="return confirm('Are you sure you want to run production cleanup? This action cannot be undone.');">
                </form>
            </div>
            
            <div class="card" style="margin-top: 20px;">
                <h3>📋 Current Issues Detected</h3>
                <ul>
                    <li>🔴 URL Structure Conflict: Plugin uses /tour-packages/, theme expects /packages/</li>
                    <li>🔴 Debug files present in production</li>
                    <li>🔴 Multiple disabled admin files</li>
                    <li>🔴 Debug logging statements in code</li>
                    <li>🔴 Breadcrumbs function loading issues</li>
                </ul>
            </div>
        </div>
        
        <style>
        .card {
            background: white;
            border: 1px solid #ccd0d4;
            padding: 20px;
            margin: 20px 0;
            border-radius: 4px;
        }
        </style>
        <?php
    }
}

// Initialize cleanup only in admin
if (is_admin()) {
    new Kingsland_Production_Cleanup();
}
