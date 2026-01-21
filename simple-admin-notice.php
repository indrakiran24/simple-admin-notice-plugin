<?php
/**
 * Plugin Name: Simple Admin Notice
 * Description: Displays a simple admin notice in the WordPress dashboard.
 * Version: 1.0
 * Author: Indrakiran
 */

add_action('admin_notices', function () {
    echo '<div class="notice notice-success"><p>My first WordPress plugin is working!</p></div>';
});
