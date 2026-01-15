<?php
/**
 * Template Name: Teeptrak Landing Page
 * Description: A custom landing page template for Teeptrak - Real Time Tracking Systems
 */

get_header();
?>

<div class="teeptrak-landing">
    <!-- Header Navigation -->
    <header class="teeptrak-header">
        <div class="container">
            <div class="header-inner">
                <div class="logo">
                    <a href="<?php echo home_url(); ?>">
                        <span class="logo-icon">■</span>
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
                <div class="client-logo">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/hutchinson-logo.png" alt="Hutchinson" />
                </div>
                <div class="client-logo">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/merck-logo.png" alt="Merck" />
                </div>
                <div class="client-logo">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/stellantis-logo.png" alt="Stellantis" />
                </div>
                <div class="client-logo">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/nutriset-logo.png" alt="Nutriset" />
                </div>
                <div class="client-logo">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/si-logo.png" alt="SI" />
                </div>
            </div>
        </div>
    </section>

    <!-- Feature Section - Can't Optimize -->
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
                    <p>Monitor uptime, downtime, and operating modes in for each critical asset.</p>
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
                        <li>Integration with planning or ERP data to edit content (order, SKU, due date)</li>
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
                    <p>Coordinate urgent and maintenance-based on real-time bottlenecks. Balance load across lines and shifts.</p>
                </div>
                <div class="role-card">
                    <div class="role-icon">
                        <svg width="48" height="48" viewBox="0 0 48 48" fill="none">
                            <rect x="12" y="8" width="24" height="32" rx="2" stroke="#E63946" stroke-width="2"/>
                            <path d="M18 16h12M18 24h8M18 32h10" stroke="#E63946" stroke-width="2"/>
                        </svg>
                    </div>
                    <h3>Planners & Schedulers</h3>
                    <p>Adjust schedules based on actual capacity, not assumptions. See the impact of rush orders and reassignments immediately.</p>
                </div>
                <div class="role-card">
                    <div class="role-icon">
                        <svg width="48" height="48" viewBox="0 0 48 48" fill="none">
                            <circle cx="24" cy="20" r="8" stroke="#E63946" stroke-width="2"/>
                            <path d="M12 40c0-6.627 5.373-12 12-12s12 5.373 12 12" stroke="#E63946" stroke-width="2"/>
                        </svg>
                    </div>
                    <h3>Customer Service & Sales</h3>
                    <p>Create better service, with better when customers can. Give visibility, data-driven delivery, comm.</p>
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
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/avatar-1.jpg" alt="Alex M." />
                    </div>
                    <h4>Alex M.</h4>
                    <p>"The system has significantly improved access to important plant-side data that the team has always needed, and allows new insights to help drive continuous improvements. Our work practices shifted."</p>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-avatar">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/avatar-2.jpg" alt="Laura P." />
                    </div>
                    <h4>Laura P.</h4>
                    <p>"Purchased OEE system because it tracks This. Now I check availability/quality data. OEE went up five percentage points, payback time is 6 months."</p>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-avatar">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/avatar-3.jpg" alt="Manuel" />
                    </div>
                    <h4>Manuel</h4>
                    <p>"The set-up time was relatively quick and all the necessary tools and resources are made available after set up. This systems made our whole line data so easy to see."</p>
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
                <form class="demo-form" action="" method="post">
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
                        <input type="text" name="tracking" placeholder="How do you track OEE today ?" />
                    </div>
                    <button type="submit" class="btn btn-primary btn-full">Book a Demo</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="teeptrak-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-col footer-brand">
                    <div class="footer-logo">
                        <span class="logo-icon">■</span>
                        <span class="logo-text">teeptrak</span>
                    </div>
                    <p>Our systems are the best way to track OEE and 99 other manufacturing metrics.</p>
                    <div class="footer-newsletter">
                        <input type="email" placeholder="Email" />
                        <button type="submit" class="btn btn-primary btn-small">Subscribe</button>
                    </div>
                </div>
                <div class="footer-col">
                    <h4>Solutions/User</h4>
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
                        <a href="#" aria-label="LinkedIn"><svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg></a>
                        <a href="#" aria-label="YouTube"><svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> TEEPTRAK - All rights reserved. <a href="#">Privacy policy</a> · <a href="#">Terms and conditions of sales</a></p>
            </div>
        </div>
    </footer>
</div>

<?php get_footer(); ?>
