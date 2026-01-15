<?php
/**
 * Plugin Name: Teeptrak Landing Page
 * Description: A shortcode-based landing page for Teeptrak - Real Time Tracking Systems
 * Version: 1.0.0
 * Author: Your Name
 * Text Domain: teeptrak-landing
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'TEEPTRAK_VERSION', '1.0.0' );
define( 'TEEPTRAK_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'TEEPTRAK_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Main Plugin Class
 */
class Teeptrak_Landing_Page {

    /**
     * Initialize the plugin
     */
    public function __construct() {
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
        add_shortcode( 'teeptrak_landing', array( $this, 'render_landing_page' ) );
        add_shortcode( 'teeptrak_section', array( $this, 'render_section' ) );
        add_action( 'wp_ajax_teeptrak_demo_form', array( $this, 'handle_demo_form' ) );
        add_action( 'wp_ajax_nopriv_teeptrak_demo_form', array( $this, 'handle_demo_form' ) );
    }

    /**
     * Enqueue scripts and styles
     */
    public function enqueue_assets() {
        global $post;

        // Check if shortcode is present
        if ( is_a( $post, 'WP_Post' ) && has_shortcode( $post->post_content, 'teeptrak_landing' ) ) {
            // Google Fonts
            wp_enqueue_style(
                'teeptrak-google-fonts',
                'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap',
                array(),
                null
            );

            // Plugin CSS
            wp_enqueue_style(
                'teeptrak-landing-css',
                TEEPTRAK_PLUGIN_URL . 'css/teeptrak-landing.css',
                array(),
                TEEPTRAK_VERSION
            );

            // Plugin JS
            wp_enqueue_script(
                'teeptrak-landing-js',
                TEEPTRAK_PLUGIN_URL . 'js/teeptrak-landing.js',
                array(),
                TEEPTRAK_VERSION,
                true
            );

            // Localize script for AJAX
            wp_localize_script( 'teeptrak-landing-js', 'teeptrakAjax', array(
                'ajaxurl' => admin_url( 'admin-ajax.php' ),
                'nonce'   => wp_create_nonce( 'teeptrak_nonce' ),
            ) );
        }
    }

    /**
     * Render full landing page shortcode
     */
    public function render_landing_page( $atts ) {
        $atts = shortcode_atts( array(
            'show_header' => 'true',
            'show_footer' => 'true',
        ), $atts, 'teeptrak_landing' );

        ob_start();
        ?>
        <div class="teeptrak-landing">
            <?php if ( $atts['show_header'] === 'true' ) : ?>
            <!-- Header Navigation -->
            <header class="teeptrak-header">
                <div class="container">
                    <div class="header-inner">
                        <div class="logo">
                            <a href="<?php echo home_url(); ?>">
                                <span class="logo-icon">&#9632;</span>
                                <span class="logo-text">teeptrak</span>
                            </a>
                        </div>
                        <nav class="main-nav">
                            <ul class="nav-menu">
                                <li><a href="#solutions">SOLUTIONS</a></li>
                                <li><a href="#industries">INDUSTRIES</a></li>
                                <li><a href="#expertise">EXPERTISE</a></li>
                                <li><a href="#about">ABOUT</a></li>
                            </ul>
                            <a href="#demo" class="btn btn-primary">Book A Demo</a>
                        </nav>
                        <button class="mobile-menu-toggle" aria-label="Toggle Menu">
                            <span></span>
                            <span></span>
                            <span></span>
                        </button>
                    </div>
                </div>
            </header>
            <?php endif; ?>

            <!-- Hero Section -->
            <section class="hero-section">
                <div class="hero-background"></div>
                <div class="container">
                    <div class="hero-content">
                        <div class="hero-text">
                            <h1><span class="text-red">Real Time</span> Tracking Systems for Production and Assets</h1>
                            <p class="hero-description">Track production progress, machine status, and KPIs in real time so you can eliminate bottlenecks and keep your lines flowing.</p>
                            <div class="hero-buttons">
                                <a href="#demo" class="btn btn-primary">Book A Demo</a>
                                <a href="#pilot" class="btn btn-outline">Start Pilot Today</a>
                            </div>
                        </div>
                        <div class="hero-image">
                            <div class="dashboard-preview">
                                <div class="dashboard-card">
                                    <div class="progress-circle">
                                        <span class="percentage">37.01%</span>
                                    </div>
                                    <div class="stats">
                                        <div class="stat-item">
                                            <span class="stat-value">75.22%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Client Logos Section -->
            <section class="clients-section">
                <div class="container">
                    <div class="clients-logos">
                        <div class="client-logo"><span style="font-weight:700;color:#666;">HUTCHINSON</span></div>
                        <div class="client-logo"><span style="font-weight:700;color:#666;">MERCK</span></div>
                        <div class="client-logo"><span style="font-weight:700;color:#666;">STELLANTIS</span></div>
                        <div class="client-logo"><span style="font-weight:700;color:#666;">nutriset</span></div>
                        <div class="client-logo"><span style="font-weight:700;color:#666;">SI</span></div>
                    </div>
                </div>
            </section>

            <!-- Feature Section -->
            <section class="feature-section">
                <div class="container">
                    <div class="feature-content">
                        <div class="feature-image">
                            <div class="laptop-mockup">
                                <div class="screen">
                                    <div class="app-interface">
                                        <div class="sidebar"></div>
                                        <div class="main-content">
                                            <div class="data-row"></div>
                                            <div class="data-row"></div>
                                            <div class="data-row"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="feature-text">
                            <h2>You can't optimize what you can't see moving</h2>
                            <ul class="feature-list">
                                <li>No clear view of where orders are in the process</li>
                                <li>Bottlenecks are discovered only when schedules slip</li>
                                <li>Manual boards and spreadsheets go out of date quickly</li>
                                <li>Customer service teams chase production for status updates</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>

            <!-- One System Section -->
            <section class="system-section">
                <div class="container">
                    <h2 class="section-title">One system for production, machines, and performance</h2>
                    <div class="system-cards">
                        <div class="system-card">
                            <div class="card-icon">
                                <svg width="48" height="48" viewBox="0 0 48 48" fill="none">
                                    <rect x="8" y="12" width="32" height="24" rx="2" stroke="#E63946" stroke-width="2"/>
                                    <path d="M16 20h16M16 26h12" stroke="#E63946" stroke-width="2"/>
                                </svg>
                            </div>
                            <h3>Production Tracking</h3>
                            <p>See the status of each order, batch, or job on every line in real time.</p>
                        </div>
                        <div class="system-card">
                            <div class="card-icon">
                                <svg width="48" height="48" viewBox="0 0 48 48" fill="none">
                                    <rect x="10" y="16" width="28" height="20" rx="2" stroke="#E63946" stroke-width="2"/>
                                    <circle cx="24" cy="26" r="6" stroke="#E63946" stroke-width="2"/>
                                    <path d="M24 12v4" stroke="#E63946" stroke-width="2"/>
                                </svg>
                            </div>
                            <h3>Machine and Asset Tracking</h3>
                            <p>Monitor uptime, downtime, and operating modes for each critical asset.</p>
                        </div>
                        <div class="system-card">
                            <div class="card-icon">
                                <svg width="48" height="48" viewBox="0 0 48 48" fill="none">
                                    <path d="M12 36V20l8 8 8-12 8 12" stroke="#E63946" stroke-width="2"/>
                                    <circle cx="36" cy="16" r="4" stroke="#E63946" stroke-width="2"/>
                                </svg>
                            </div>
                            <h3>Performance Tracking</h3>
                            <p>Track throughput, cycle time, OEE, and scrap with target vs. actual comparisons.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Features with Video Section -->
            <section class="features-video-section">
                <div class="container">
                    <div class="features-video-content">
                        <div class="features-list">
                            <h2>Features that keep your lines on track</h2>
                            <ul>
                                <li>Live "traffic light" view per line and order</li>
                                <li>Work in progress and backlog overview by product or customer</li>
                                <li>Integration with planning or ERP data to edit content</li>
                                <li>Alerts when orders risk missing their deadline</li>
                                <li>Drill down from global overview to individual machine or order</li>
                            </ul>
                        </div>
                        <div class="video-container">
                            <div class="video-wrapper">
                                <div class="video-placeholder">
                                    <button class="play-button" aria-label="Play Video">
                                        <svg width="80" height="80" viewBox="0 0 80 80" fill="none">
                                            <circle cx="40" cy="40" r="38" fill="white" stroke="#E63946" stroke-width="4"/>
                                            <path d="M32 25l24 15-24 15V25z" fill="#E63946"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Roles Section -->
            <section class="roles-section">
                <div class="container">
                    <h2 class="section-title">One system for production, machines, and performance</h2>
                    <div class="roles-cards">
                        <div class="role-card">
                            <div class="role-icon">
                                <svg width="48" height="48" viewBox="0 0 48 48" fill="none">
                                    <rect x="8" y="8" width="32" height="32" rx="4" stroke="#E63946" stroke-width="2"/>
                                    <path d="M16 20h16M16 28h12" stroke="#E63946" stroke-width="2"/>
                                </svg>
                            </div>
                            <h3>Production Manager</h3>
                            <p>Coordinate urgent and maintenance tasks based on real-time bottlenecks. Balance load across lines and shifts.</p>
                        </div>
                        <div class="role-card">
                            <div class="role-icon">
                                <svg width="48" height="48" viewBox="0 0 48 48" fill="none">
                                    <rect x="12" y="8" width="24" height="32" rx="2" stroke="#E63946" stroke-width="2"/>
                                    <path d="M18 16h12M18 24h8M18 32h10" stroke="#E63946" stroke-width="2"/>
                                </svg>
                            </div>
                            <h3>Planners & Schedulers</h3>
                            <p>Adjust schedules based on actual capacity, not assumptions. See the impact of rush orders immediately.</p>
                        </div>
                        <div class="role-card">
                            <div class="role-icon">
                                <svg width="48" height="48" viewBox="0 0 48 48" fill="none">
                                    <circle cx="24" cy="20" r="8" stroke="#E63946" stroke-width="2"/>
                                    <path d="M12 40c0-6.627 5.373-12 12-12s12 5.373 12 12" stroke="#E63946" stroke-width="2"/>
                                </svg>
                            </div>
                            <h3>Customer Service & Sales</h3>
                            <p>Create better service with data-driven delivery estimates and real-time order visibility.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Testimonials Section -->
            <section class="testimonials-section">
                <div class="container">
                    <h2 class="section-title">The results our customers experience every day</h2>
                    <div class="testimonials-grid">
                        <div class="testimonial-card">
                            <div class="testimonial-avatar">
                                <div style="width:64px;height:64px;background:#ddd;border-radius:50%;"></div>
                            </div>
                            <h4>Alex M.</h4>
                            <p>"The system has significantly improved access to important plant-side data. Our work practices shifted and we drive continuous improvements."</p>
                        </div>
                        <div class="testimonial-card">
                            <div class="testimonial-avatar">
                                <div style="width:64px;height:64px;background:#ddd;border-radius:50%;"></div>
                            </div>
                            <h4>Laura P.</h4>
                            <p>"OEE went up five percentage points, payback time is 6 months. Now I check availability and quality data daily."</p>
                        </div>
                        <div class="testimonial-card">
                            <div class="testimonial-avatar">
                                <div style="width:64px;height:64px;background:#ddd;border-radius:50%;"></div>
                            </div>
                            <h4>Manuel</h4>
                            <p>"The set-up time was relatively quick. This system made our whole line data so easy to see and analyze."</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- CTA / Demo Form Section -->
            <section class="cta-section" id="demo">
                <div class="container">
                    <div class="cta-content">
                        <h2>Where modern monitoring makes the difference</h2>
                        <p>Share how you track OEE today and we'll tailor a live demo with examples from factories similar to yours.</p>
                        <form class="demo-form" id="teeptrak-demo-form">
                            <?php wp_nonce_field( 'teeptrak_demo_form', 'teeptrak_nonce' ); ?>
                            <div class="form-row">
                                <div class="form-group">
                                    <input type="text" name="name" placeholder="First & last name*" required />
                                </div>
                                <div class="form-group">
                                    <input type="text" name="company" placeholder="Company*" required />
                                </div>
                            </div>
                            <div class="form-group">
                                <input type="email" name="email" placeholder="Work Email*" required />
                            </div>
                            <div class="form-group">
                                <input type="text" name="plants" placeholder="Number of lines/plants" />
                            </div>
                            <div class="form-group">
                                <input type="text" name="tracking" placeholder="How do you track OEE today?" />
                            </div>
                            <button type="submit" class="btn btn-primary btn-full">Book a Demo</button>
                        </form>
                    </div>
                </div>
            </section>

            <?php if ( $atts['show_footer'] === 'true' ) : ?>
            <!-- Footer -->
            <footer class="teeptrak-footer">
                <div class="container">
                    <div class="footer-content">
                        <div class="footer-col footer-brand">
                            <div class="footer-logo">
                                <span class="logo-icon">&#9632;</span>
                                <span class="logo-text">teeptrak</span>
                            </div>
                            <p>Our systems are the best way to track OEE and manufacturing metrics.</p>
                            <div class="footer-newsletter">
                                <input type="email" placeholder="Email" />
                                <button type="submit" class="btn btn-primary btn-small">Subscribe</button>
                            </div>
                        </div>
                        <div class="footer-col">
                            <h4>Solutions</h4>
                            <ul>
                                <li><a href="#">Data Capture</a></li>
                                <li><a href="#">Analysis</a></li>
                                <li><a href="#">Alerts</a></li>
                            </ul>
                        </div>
                        <div class="footer-col">
                            <h4>Information</h4>
                            <ul>
                                <li><a href="#">OEE Definition</a></li>
                                <li><a href="#">About Us</a></li>
                                <li><a href="#">Contact</a></li>
                            </ul>
                        </div>
                        <div class="footer-col">
                            <h4>Products</h4>
                            <ul>
                                <li><a href="#">TrakBox</a></li>
                                <li><a href="#">TrakSense</a></li>
                                <li><a href="#">Dashboard</a></li>
                            </ul>
                        </div>
                        <div class="footer-col footer-contact">
                            <h4>Contact</h4>
                            <p>Phone: +1 XXX XX XX XX</p>
                            <p>Email: contact@teeptrak.com</p>
                            <div class="social-links">
                                <a href="#" aria-label="LinkedIn">in</a>
                                <a href="#" aria-label="YouTube">YT</a>
                            </div>
                        </div>
                    </div>
                    <div class="footer-bottom">
                        <p>&copy; <?php echo date( 'Y' ); ?> TEEPTRAK - All rights reserved.</p>
                    </div>
                </div>
            </footer>
            <?php endif; ?>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Handle demo form AJAX submission
     */
    public function handle_demo_form() {
        check_ajax_referer( 'teeptrak_nonce', 'nonce' );

        $name     = sanitize_text_field( $_POST['name'] );
        $company  = sanitize_text_field( $_POST['company'] );
        $email    = sanitize_email( $_POST['email'] );
        $plants   = sanitize_text_field( $_POST['plants'] );
        $tracking = sanitize_text_field( $_POST['tracking'] );

        // Send email
        $to      = get_option( 'admin_email' );
        $subject = 'New Demo Request: ' . $name;
        $message = sprintf(
            "Name: %s\nCompany: %s\nEmail: %s\nPlants: %s\nCurrent Tracking: %s",
            $name, $company, $email, $plants, $tracking
        );

        $sent = wp_mail( $to, $subject, $message );

        if ( $sent ) {
            wp_send_json_success( 'Thank you! We will contact you soon.' );
        } else {
            wp_send_json_error( 'Something went wrong. Please try again.' );
        }
    }
}

// Initialize plugin
new Teeptrak_Landing_Page();
