<?php
/**
 * Teeptrak Landing Page - Functions.php Additions
 *
 * Add this code to your theme's functions.php file or create a custom plugin.
 * This file enqueues the necessary styles and scripts for the Teeptrak landing page.
 */

/**
 * Enqueue Teeptrak Landing Page Styles and Scripts
 */
function teeptrak_enqueue_landing_page_assets() {
    // Only load on pages using the Teeptrak Landing Page template
    if ( is_page_template( 'page-teeptrak-landing.php' ) ) {

        // Enqueue Google Fonts - Inter
        wp_enqueue_style(
            'teeptrak-google-fonts',
            'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap',
            array(),
            null
        );

        // Enqueue main stylesheet
        wp_enqueue_style(
            'teeptrak-landing-css',
            get_template_directory_uri() . '/css/teeptrak-landing.css',
            array(),
            '1.0.0'
        );

        // Enqueue JavaScript
        wp_enqueue_script(
            'teeptrak-landing-js',
            get_template_directory_uri() . '/js/teeptrak-landing.js',
            array(),
            '1.0.0',
            true // Load in footer
        );
    }
}
add_action( 'wp_enqueue_scripts', 'teeptrak_enqueue_landing_page_assets' );

/**
 * Add custom body classes for the landing page
 */
function teeptrak_body_classes( $classes ) {
    if ( is_page_template( 'page-teeptrak-landing.php' ) ) {
        $classes[] = 'teeptrak-landing-page';
    }
    return $classes;
}
add_filter( 'body_class', 'teeptrak_body_classes' );

/**
 * Register Custom Post Type for Testimonials (Optional)
 */
function teeptrak_register_testimonials_cpt() {
    $labels = array(
        'name'               => 'Testimonials',
        'singular_name'      => 'Testimonial',
        'menu_name'          => 'Testimonials',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New Testimonial',
        'edit_item'          => 'Edit Testimonial',
        'new_item'           => 'New Testimonial',
        'view_item'          => 'View Testimonial',
        'search_items'       => 'Search Testimonials',
        'not_found'          => 'No testimonials found',
        'not_found_in_trash' => 'No testimonials found in trash',
    );

    $args = array(
        'labels'              => $labels,
        'public'              => false,
        'publicly_queryable'  => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'query_var'           => true,
        'rewrite'             => array( 'slug' => 'testimonial' ),
        'capability_type'     => 'post',
        'has_archive'         => false,
        'hierarchical'        => false,
        'menu_position'       => 20,
        'menu_icon'           => 'dashicons-format-quote',
        'supports'            => array( 'title', 'editor', 'thumbnail' ),
    );

    register_post_type( 'teeptrak_testimonial', $args );
}
add_action( 'init', 'teeptrak_register_testimonials_cpt' );

/**
 * Handle Demo Form Submission
 */
function teeptrak_handle_demo_form() {
    if ( isset( $_POST['teeptrak_demo_form'] ) ) {
        // Verify nonce
        if ( ! wp_verify_nonce( $_POST['teeptrak_nonce'], 'teeptrak_demo_form' ) ) {
            return;
        }

        // Sanitize form data
        $name     = sanitize_text_field( $_POST['name'] );
        $company  = sanitize_text_field( $_POST['company'] );
        $email    = sanitize_email( $_POST['email'] );
        $plants   = sanitize_text_field( $_POST['plants'] );
        $tracking = sanitize_textarea_field( $_POST['tracking'] );

        // Send email notification
        $to      = get_option( 'admin_email' );
        $subject = 'New Demo Request from ' . $name;
        $message = sprintf(
            "New demo request received:\n\nName: %s\nCompany: %s\nEmail: %s\nNumber of Plants: %s\nCurrent OEE Tracking: %s",
            $name,
            $company,
            $email,
            $plants,
            $tracking
        );
        $headers = array( 'Content-Type: text/plain; charset=UTF-8' );

        wp_mail( $to, $subject, $message, $headers );

        // Redirect with success message
        wp_redirect( add_query_arg( 'demo_submitted', 'true', wp_get_referer() ) );
        exit;
    }
}
add_action( 'init', 'teeptrak_handle_demo_form' );

/**
 * AJAX Handler for Newsletter Subscription
 */
function teeptrak_newsletter_subscribe() {
    // Check nonce
    if ( ! wp_verify_nonce( $_POST['nonce'], 'teeptrak_newsletter' ) ) {
        wp_send_json_error( 'Invalid nonce' );
    }

    $email = sanitize_email( $_POST['email'] );

    if ( ! is_email( $email ) ) {
        wp_send_json_error( 'Invalid email address' );
    }

    // Here you would integrate with your email marketing service
    // Example: Mailchimp, ConvertKit, etc.

    // For now, just save to database or send notification
    $to      = get_option( 'admin_email' );
    $subject = 'New Newsletter Subscriber';
    $message = "New subscriber: {$email}";
    wp_mail( $to, $subject, $message );

    wp_send_json_success( 'Subscribed successfully' );
}
add_action( 'wp_ajax_teeptrak_newsletter', 'teeptrak_newsletter_subscribe' );
add_action( 'wp_ajax_nopriv_teeptrak_newsletter', 'teeptrak_newsletter_subscribe' );

/**
 * Add Admin Menu Page for Landing Page Settings (Optional)
 */
function teeptrak_add_settings_page() {
    add_menu_page(
        'Teeptrak Settings',
        'Teeptrak',
        'manage_options',
        'teeptrak-settings',
        'teeptrak_settings_page_html',
        'dashicons-chart-area',
        30
    );
}
add_action( 'admin_menu', 'teeptrak_add_settings_page' );

/**
 * Settings Page HTML
 */
function teeptrak_settings_page_html() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    ?>
    <div class="wrap">
        <h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
        <p>Configure your Teeptrak landing page settings here.</p>

        <h2>Quick Start Guide</h2>
        <ol>
            <li>Create a new Page in WordPress</li>
            <li>Set the Page Template to "Teeptrak Landing Page"</li>
            <li>Publish the page</li>
            <li>Add your client logos to <code>/assets/images/</code></li>
            <li>Update testimonial avatars as needed</li>
        </ol>

        <h2>File Structure</h2>
        <pre>
your-theme/
├── page-teeptrak-landing.php
├── css/
│   └── teeptrak-landing.css
├── js/
│   └── teeptrak-landing.js
└── assets/
    └── images/
        ├── hutchinson-logo.png
        ├── merck-logo.png
        ├── stellantis-logo.png
        ├── nutriset-logo.png
        ├── si-logo.png
        ├── avatar-1.jpg
        ├── avatar-2.jpg
        └── avatar-3.jpg
        </pre>
    </div>
    <?php
}
