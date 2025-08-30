<?php
class GDPR_Cookie_Manager {
    public function __construct() {
        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
        add_action('wp_footer', [$this, 'render_cookie_banner']);
        add_action('wp_ajax_save_cookie_consent', [$this, 'handle_cookie_consent']);
        add_action('wp_ajax_nopriv_save_cookie_consent', [$this, 'handle_cookie_consent']);
    }

    public function enqueue_assets() {
        wp_enqueue_style(
            'gdpr-cookie-banner-css',
            plugin_dir_url(__FILE__) . '../assets/css/cookie-banner.css'
        );
    
        wp_enqueue_script(
            'gdpr-cookie-banner-js',
            plugin_dir_url(__FILE__) . '../assets/js/cookie-banner.js',
            array('jquery'),
            '1.0',
            true
        );
    
        wp_localize_script('gdpr-cookie-banner-js', 'cookieBannerData', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('cookie_consent_nonce')
        ));
    
        // Vérifie si l'utilisateur a accepté les cookies analytiques avant de charger Google Analytics
        if (isset($_COOKIE['cookie_analytics']) && $_COOKIE['cookie_analytics'] === 'yes') {
            wp_enqueue_script('google-analytics', 'https://www.googletagmanager.com/gtag/js?id=UA-XXXXXXX-X', [], null, true);
            add_action('wp_head', function () {
                echo "<script>
                    window.dataLayer = window.dataLayer || [];
                    function gtag(){dataLayer.push(arguments);}
                    gtag('js', new Date());
                    gtag('config', 'UA-XXXXXXX-X');
                </script>";
            });
        }
    }
    
    public function render_cookie_banner() {
        if (isset($_COOKIE['cookie_consent']) && $_COOKIE['cookie_consent'] === 'yes') {
            return;
        }
        ?>
        <div id="cookie-banner">
            <p>This website uses cookies to improve your experience. By continuing to use this website, you agree to our use of cookies.</p>
            <a href="<?php echo esc_url(get_privacy_policy_url()); ?>">Learn more</a>
            
            <div class="cookie-options">
                <label><input type="checkbox" id="cookie-necessary" checked disabled> Necessary (always active)</label>
                <label><input type="checkbox" id="cookie-analytics"> Analytics</label>
                <label><input type="checkbox" id="cookie-marketing"> Marketing</label>
                <label><input type="checkbox" id="cookie-social"> Social Media</label>
            </div>
    
            <button id="accept-cookies">Accept Selected</button>
        </div>
        <?php
    }

    public function handle_cookie_consent() {
        if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'cookie_consent_nonce')) {
            wp_send_json_error('Invalid nonce', 403);
        }
    
        // Définit le cookie sécurisé
        setcookie('cookie_consent', 'yes', time() + 365 * DAY_IN_SECONDS, '/', '', is_ssl(), true);
        
        // Ajout du paramètre SameSite (WordPress ne le prend pas en charge nativement)
        header('Set-Cookie: cookie_consent=yes; Path=/; Secure=' . (is_ssl() ? 'true' : 'false') . '; HttpOnly; SameSite=Lax', false);
    
        wp_send_json_success();
    }
    
    
}
