<?php
class GDPR_Cookie_Banner_Widget extends WP_Widget {
    public function __construct() {
        parent::__construct(
            'gdpr_cookie_banner_widget',
            'GDPR Cookie Banner',
            array('description' => 'Displays a GDPR cookie banner.')
        );
    }

    public function widget($args, $instance) {
        echo '<div class="widget-cookie-banner">';
        do_action('wp_footer'); // Réutilisation de la bannière existante
        echo '</div>';
    }

    public function form($instance) {
        echo '<p>No settings required for this widget.</p>';
    }

    public function update($new_instance, $old_instance) {
        return $new_instance;
    }
}

function register_gdpr_cookie_widget() {
    register_widget('GDPR_Cookie_Banner_Widget');
}
add_action('widgets_init', 'register_gdpr_cookie_widget');
