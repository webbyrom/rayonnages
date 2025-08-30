<?php

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! class_exists( 'ReduxFramework_switch' ) ) {
    class ReduxFramework_switch {

        /**
         * Field Constructor.
         * Required - must call the parent constructor, then assign field and value to vars, and obviously call the render field function
         *
         * @since ReduxFramework 0.0.4
         */
        // Corrected for PHP 8+: Optional parameters must come after required ones.
        // Assuming $field and $value are intended to be optional.
        function __construct( $parent, $field = array(), $value = '' ) {
            $this->parent = $parent;
            $this->field  = $field;
            $this->value  = $value;
        }

        /**
         * Field Render Function.
         * Takes the vars and outputs the HTML for the field in the settings
         *
         * @since ReduxFramework 0.0.4
         */
        function render() {
            // FIX: Address "Cannot access offset of type string on string" in PHP 8+.
            // Ensures $this->field is an array before trying to access its offsets.
            if ( ! is_array( $this->field ) ) {
                // Log a message for debugging, optional but recommended.
                error_log( 'ReduxFramework_switch::render() - $this->field is not an array. Type: ' . gettype( $this->field ) . '. Value: ' . print_r( $this->field, true ) );
                $this->field = array(); // Initialize as an empty array to prevent fatal errors
            }

            $cb_enabled = $cb_disabled = ''; //no errors, please
            //
            //Get selected
            if ( ( is_scalar( $this->value ) ? (int) $this->value : 0 ) == 1 ) {
                $cb_enabled = ' selected';
            } else {
                $cb_disabled = ' selected';
            }

            //Label ON
            // Safely set 'on' label, protected by the is_array check above.
            $this->field['on'] = isset( $this->field['on'] ) ? $this->field['on'] : __( 'On', 'redux-framework' );

            //Label OFF
            // Safely set 'off' label.
            $this->field['off'] = isset( $this->field['off'] ) ? $this->field['off'] : __( 'Off', 'redux-framework' );

            echo '<div class="switch-options">';

            // FIX: Ensure all array offsets are accessed safely with isset()
            // And use esc_attr/esc_html for proper sanitization and security.
            $field_id          = isset( $this->field['id'] ) ? $this->field['id'] : '';
            $field_on          = isset( $this->field['on'] ) ? $this->field['on'] : '';
            $field_off         = isset( $this->field['off'] ) ? $this->field['off'] : '';
            $field_class       = isset( $this->field['class'] ) ? $this->field['class'] : '';
            $field_name        = isset( $this->field['name'] ) ? $this->field['name'] : '';
            $field_name_suffix = isset( $this->field['name_suffix'] ) ? $this->field['name_suffix'] : '';


            echo '<label class="cb-enable' . $cb_enabled . '" data-id="' . esc_attr($field_id) . '"><span>' . esc_html($field_on) . '</span></label>';
            echo '<label class="cb-disable' . $cb_disabled . '" data-id="' . esc_attr($field_id) . '"><span>' . esc_html($field_off) . '</span></label>';
            echo '<input type="hidden" class="checkbox checkbox-input ' . esc_attr((string)$field_class) . '" id="' . esc_attr((string)$field_id) . '" name="' . esc_attr((string)$field_name) . esc_attr((string)$field_name_suffix) . '" value="' . esc_attr( ( is_scalar( $this->value ) ? (string)$this->value : '' ) ) . '" />';
           // echo '<input type="hidden" class="checkbox checkbox-input ' . esc_attr($field_class) . '" id="' . esc_attr($field_id) . '" name="' . esc_attr($field_name) . esc_attr($field_name_suffix) . '" value="' . esc_attr($this->value) . '" />';
            echo '</div>';
        } //function

        /**
         * Enqueue Function.
         * If this field requires any scripts, or css define this function and register/enqueue the scripts/css
         *
         * @since ReduxFramework 0.0.4
         */
        function enqueue() {
            wp_enqueue_script(
                'redux-field-switch-js',
                ReduxFramework::$_url . 'inc/fields/switch/field_switch' . Redux_Functions::isMin() . '.js',
                array( 'jquery', 'redux-js' ),
                time(),
                true
            );

            // FIX: Ensure $this->parent->args is an array and 'dev_mode' exists before accessing.
            if ( isset( $this->parent->args ) && is_array( $this->parent->args ) && isset( $this->parent->args['dev_mode'] ) && $this->parent->args['dev_mode'] ) {
                wp_enqueue_style(
                    'redux-field-switch-css',
                    ReduxFramework::$_url . 'inc/fields/switch/field_switch.css',
                    array(),
                    time(),
                    'all'
                );
            }
        }
    }
}