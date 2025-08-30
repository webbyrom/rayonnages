<?php
/****
 * Plugin Name: GDPR Cookie Banner
 * Description: his plugin adds a GDPR-compliant cookie banner to your WordPress site.
 * Author: Romain Fourel
 * Author URI: https://www.web-byrom.com/
 * Version: 1.2.0
 * 
 * 
 * 
 */
if (!defined('ABSPATH')) {
    exit; // Empêche l'accès direct au fichier
}
// Inclusion des fichiers nécessaires
require_once plugin_dir_path(__FILE__) . 'includes/class-gdpr-cookie-manager.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-gdpr-cookie-banner-widget.php';

// Initialisation du gestionnaire de cookies
add_action('plugins_loaded', function () {
    new GDPR_Cookie_Manager();
});
