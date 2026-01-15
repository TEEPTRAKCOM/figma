/**
 * Teeptrak Landing Page JavaScript
 * Handles interactions and animations
 */

(function() {
    'use strict';

    // Wait for DOM to be ready
    document.addEventListener('DOMContentLoaded', function() {
        initMobileMenu();
        initSmoothScroll();
        initScrollAnimations();
        initHeaderScroll();
        initFormValidation();
        initVideoPlayer();
    });

    /**
     * Mobile Menu Toggle
     */
    function initMobileMenu() {
        const header = document.querySelector('.teeptrak-header');
        const menuToggle = document.querySelector('.mobile-menu-toggle');

        if (menuToggle && header) {
            menuToggle.addEventListener('click', function() {
                header.classList.toggle('menu-open');

                // Animate hamburger icon
                const spans = menuToggle.querySelectorAll('span');
                if (header.classList.contains('menu-open')) {
                    spans[0].style.transform = 'rotate(45deg) translate(5px, 5px)';
                    spans[1].style.opacity = '0';
                    spans[2].style.transform = 'rotate(-45deg) translate(5px, -5px)';
                } else {
                    spans[0].style.transform = 'none';
                    spans[1].style.opacity = '1';
                    spans[2].style.transform = 'none';
                }
            });

            // Close menu when clicking on nav links
            const navLinks = header.querySelectorAll('.nav-menu a');
            navLinks.forEach(function(link) {
                link.addEventListener('click', function() {
                    header.classList.remove('menu-open');
                    const spans = menuToggle.querySelectorAll('span');
                    spans[0].style.transform = 'none';
                    spans[1].style.opacity = '1';
                    spans[2].style.transform = 'none';
                });
            });
        }
    }

    /**
     * Smooth Scroll for Anchor Links
     */
    function initSmoothScroll() {
        const links = document.querySelectorAll('a[href^="#"]');

        links.forEach(function(link) {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href === '#') return;

                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    const headerHeight = document.querySelector('.teeptrak-header').offsetHeight;
                    const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - headerHeight;

                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });
    }

    /**
     * Scroll-triggered Animations
     */
    function initScrollAnimations() {
        const animatedElements = document.querySelectorAll(
            '.system-card, .role-card, .testimonial-card, .feature-content, .features-video-content'
        );

        const observerOptions = {
            root: null,
            rootMargin: '0px',
            threshold: 0.1
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in-up');
                    entry.target.style.opacity = '1';
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        animatedElements.forEach(function(element) {
            element.style.opacity = '0';
            observer.observe(element);
        });
    }

    /**
     * Header Background on Scroll
     */
    function initHeaderScroll() {
        const header = document.querySelector('.teeptrak-header');

        if (header) {
            window.addEventListener('scroll', function() {
                if (window.scrollY > 50) {
                    header.style.backgroundColor = 'rgba(15, 23, 42, 0.98)';
                    header.style.boxShadow = '0 4px 6px -1px rgba(0, 0, 0, 0.1)';
                } else {
                    header.style.backgroundColor = 'rgba(15, 23, 42, 0.95)';
                    header.style.boxShadow = 'none';
                }
            });
        }
    }

    /**
     * Form Validation
     */
    function initFormValidation() {
        const form = document.querySelector('.demo-form');

        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                const requiredFields = form.querySelectorAll('[required]');
                let isValid = true;

                requiredFields.forEach(function(field) {
                    // Remove previous error state
                    field.style.borderColor = '';

                    if (!field.value.trim()) {
                        isValid = false;
                        field.style.borderColor = '#E63946';
                        field.setAttribute('aria-invalid', 'true');
                    } else {
                        field.setAttribute('aria-invalid', 'false');
                    }

                    // Email validation
                    if (field.type === 'email' && field.value) {
                        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (!emailRegex.test(field.value)) {
                            isValid = false;
                            field.style.borderColor = '#E63946';
                        }
                    }
                });

                if (isValid) {
                    // Form is valid - submit or show success message
                    showFormSuccess(form);
                }
            });

            // Clear error state on input
            const inputs = form.querySelectorAll('input');
            inputs.forEach(function(input) {
                input.addEventListener('input', function() {
                    this.style.borderColor = '';
                });
            });
        }
    }

    /**
     * Show Form Success Message
     */
    function showFormSuccess(form) {
        const button = form.querySelector('button[type="submit"]');
        const originalText = button.textContent;

        button.textContent = 'Thank you! We\'ll be in touch.';
        button.style.backgroundColor = '#10B981';
        button.disabled = true;

        // Reset form
        form.reset();

        // Reset button after 3 seconds
        setTimeout(function() {
            button.textContent = originalText;
            button.style.backgroundColor = '';
            button.disabled = false;
        }, 3000);
    }

    /**
     * Video Player Initialization
     */
    function initVideoPlayer() {
        const playButton = document.querySelector('.play-button');
        const videoWrapper = document.querySelector('.video-wrapper');

        if (playButton && videoWrapper) {
            playButton.addEventListener('click', function() {
                // Replace placeholder with actual video
                // This is a placeholder - replace with actual video URL
                const videoUrl = 'https://www.youtube.com/embed/YOUR_VIDEO_ID?autoplay=1';

                const iframe = document.createElement('iframe');
                iframe.src = videoUrl;
                iframe.width = '100%';
                iframe.height = '100%';
                iframe.frameBorder = '0';
                iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
                iframe.allowFullscreen = true;
                iframe.style.position = 'absolute';
                iframe.style.top = '0';
                iframe.style.left = '0';

                videoWrapper.innerHTML = '';
                videoWrapper.appendChild(iframe);
            });
        }
    }

    /**
     * Client Logo Animation
     */
    function initLogoAnimation() {
        const logos = document.querySelectorAll('.client-logo');

        logos.forEach(function(logo, index) {
            logo.style.animationDelay = (index * 0.1) + 's';
            logo.classList.add('animate-fade-in');
        });
    }

    /**
     * Counter Animation for Stats
     */
    function animateCounter(element, target, duration) {
        let start = 0;
        const increment = target / (duration / 16);

        function updateCounter() {
            start += increment;
            if (start < target) {
                element.textContent = Math.floor(start);
                requestAnimationFrame(updateCounter);
            } else {
                element.textContent = target;
            }
        }

        updateCounter();
    }

    /**
     * Newsletter Form Handler
     */
    function initNewsletterForm() {
        const newsletterForm = document.querySelector('.footer-newsletter');

        if (newsletterForm) {
            const input = newsletterForm.querySelector('input');
            const button = newsletterForm.querySelector('button');

            button.addEventListener('click', function(e) {
                e.preventDefault();

                const email = input.value;
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                if (emailRegex.test(email)) {
                    button.textContent = 'Subscribed!';
                    button.style.backgroundColor = '#10B981';
                    input.value = '';

                    setTimeout(function() {
                        button.textContent = 'Subscribe';
                        button.style.backgroundColor = '';
                    }, 2000);
                } else {
                    input.style.borderColor = '#E63946';
                    setTimeout(function() {
                        input.style.borderColor = '';
                    }, 2000);
                }
            });
        }
    }

})();
