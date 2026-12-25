<?php

/*

type: layout
content_type: static
name: Home
position: 1
description: Home

*/

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nova</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('packages/microweber-css-framework-bootstrap/css/mw-framework.css') }}" type="text/css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}">
    <link rel="stylesheet" href="{{ template_asset('css/nova.css') }}?v=nova1">
</head>
<body class="Nova">

    <header class="nova-header">
        <div class="nova-topbar">
            <div class="nova-wrap">
                <div class="edit" rel="global" field="nova_top_contact">
                    <a class="nova-top-phone" href="tel:0888888888"><i class="mdi mdi-phone"></i> 0888 888 888</a>
                </div>
                <div class="nova-top-social">
                    <a href="https://facebook.com/" aria-label="Facebook"><i class="mdi mdi-facebook"></i></a>
                    <a href="https://twitter.com/" aria-label="Twitter"><i class="mdi mdi-twitter"></i></a>
                    <a href="https://linkedin.com/" aria-label="LinkedIn"><i class="mdi mdi-linkedin"></i></a>
                </div>
            </div>
        </div>

        <div class="nova-navbar">
            <div class="nova-wrap">
                <a class="nova-brand" href="{{ site_url() }}">
                    <span class="nova-brand-mark">N</span>
                    <span class="nova-brand-text">NOVA</span>
                </a>
                <button class="nova-nav-toggle" type="button" aria-label="Menu" aria-expanded="false" aria-controls="nova-nav">
                    <span></span><span></span><span></span>
                </button>
                <nav class="nova-nav" id="nova-nav" aria-label="Primary">
                    <module type="menu" template="bootstrap" />
                </nav>
                <a class="btn nova-btn nova-btn-fill nova-nav-cta" href="#contact">Contact us</a>
            </div>
        </div>
    </header>

    <main>
        <div class="edit main-content" data-layout-container rel="content" field="content">

            <section class="nova-hero" style="background-image:url('{{ template_asset('img/hero.jpg') }}')">
                <div class="nova-hero-overlay"></div>
                <div class="nova-wrap nova-hero-inner">
                    <h1>Describe your company</h1>
                    <p>Describe your company and services with few words and explain why you are the best choice.</p>
                    <a class="btn nova-btn nova-btn-fill" href="#features">Call to action</a>
                </div>
            </section>

            <section class="nova-section nova-features" id="features">
                <div class="nova-wrap">
                    <h2 class="nova-heading">The Feature Title</h2>
                    <div class="row g-4">
                        <div class="col-12 col-md-4 nova-feature">
                            <i class="mdi mdi-account-plus-outline"></i>
                            <p>To get started in learning how to observe the stars much better, there are some basic things.</p>
                            <a class="btn nova-btn nova-btn-outline" href="#features">Learn More</a>
                        </div>
                        <div class="col-12 col-md-4 nova-feature">
                            <i class="mdi mdi-account-star-outline"></i>
                            <p>To get started in learning how to observe the stars much better, there are some basic things.</p>
                            <a class="btn nova-btn nova-btn-outline" href="#features">Learn More</a>
                        </div>
                        <div class="col-12 col-md-4 nova-feature">
                            <i class="mdi mdi-account-outline"></i>
                            <p>To get started in learning how to observe the stars much better, there are some basic things.</p>
                            <a class="btn nova-btn nova-btn-outline" href="#features">Learn More</a>
                        </div>
                    </div>
                </div>
            </section>

            <section class="nova-section nova-video">
                <div class="nova-wrap">
                    <h2 class="nova-heading">Share your story<br>with a video</h2>
                    <p class="nova-sub">Authenticity is key. Share your journey, your passion, and the real reason behind your venture. People connect with genuine stories.</p>
                    <div class="nova-video-frame ratio ratio-16x9">
                        <iframe src="https://www.youtube-nocookie.com/embed/1La4QzGeaaQ" title="Share your story with a video" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                </div>
            </section>

            <section class="nova-section nova-gallery">
                <div class="nova-wrap">
                    <div class="row g-4">
                        <div class="col-12 col-md-4 nova-gallery-card">
                            <img src="{{ template_asset('img/gallery/g1.jpg') }}" alt="Your Awesome Title">
                            <h3>Your Awesome Title</h3>
                            <p>It all begins with an idea. Maybe you want to launch a business. Maybe you want to turn a hobby into something more. Or maybe you have a creative&hellip;</p>
                            <a class="btn nova-btn nova-btn-fill" href="#features">Make It</a>
                        </div>
                        <div class="col-12 col-md-4 nova-gallery-card">
                            <img src="{{ template_asset('img/gallery/g2.jpg') }}" alt="Your Awesome Title">
                            <h3>Your Awesome Title</h3>
                            <p>It all begins with an idea. Maybe you want to launch a business. Maybe you want to turn a hobby into something more. Or maybe you have a creative&hellip;</p>
                            <a class="btn nova-btn nova-btn-fill" href="#features">Make It</a>
                        </div>
                        <div class="col-12 col-md-4 nova-gallery-card">
                            <img src="{{ template_asset('img/gallery/g3.jpg') }}" alt="Your Awesome Title">
                            <h3>Your Awesome Title</h3>
                            <p>It all begins with an idea. Maybe you want to launch a business. Maybe you want to turn a hobby into something more. Or maybe you have a creative&hellip;</p>
                            <a class="btn nova-btn nova-btn-fill" href="#features">Make It</a>
                        </div>
                    </div>
                </div>
            </section>

            <section class="nova-section nova-story">
                <div class="nova-wrap nova-narrow">
                    <i class="mdi mdi-anchor nova-story-icon"></i>
                    <h2 class="nova-heading">Your Story Should Evolve Over Time</h2>
                    <p class="nova-sub">Update your audience on new developments and how you&rsquo;re overcoming challenges.</p>
                </div>
            </section>

            <section class="nova-section nova-blog" id="blog">
                <div class="nova-wrap">
                    <module type="posts" data-category="0" template="grid" limit="3" />
                </div>
            </section>

            <section class="nova-section nova-testimonials">
                <div class="nova-wrap nova-narrow">
                    <h2 class="nova-heading">Pictures In The Sky</h2>
                    <p class="nova-sub">The $79 iWork &rsquo;08 appears to be a good deal for anyone needing an affordable office suite for the Mac. Apple has finally added a spreadsheet application.</p>
                    <figure class="nova-testimonial">
                        <img class="nova-avatar" src="{{ template_asset('img/gallery/g4.jpg') }}" alt="Hattie Nelson">
                        <blockquote>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don&rsquo;t look even slightly believable.</blockquote>
                        <figcaption>
                            <strong>Hattie Nelson</strong>
                            <span>Example Inc. &middot; Game Designer</span>
                        </figcaption>
                    </figure>
                    <div class="nova-dots" aria-hidden="true">
                        <span></span><span class="is-active"></span><span></span><span></span>
                    </div>
                </div>
            </section>

        </div>
    </main>

    <footer class="nova-footer" id="contact">
        <div class="nova-wrap">
            <div class="row g-4 nova-footer-top">
                <div class="col-12 col-md-4 edit" rel="global" field="nova_footer_about">
                    <h4>Website Builder and CMS</h4>
                    <p>Microweber is a website builder and content management system of new generation.</p>
                    <nav class="nova-footer-nav" aria-label="Footer">
                        <a href="{{ site_url() }}">Home</a>
                        <a href="#blog">Blog</a>
                        <a href="#">Shop</a>
                        <a href="#contact">Contact us</a>
                    </nav>
                </div>
                <div class="col-12 col-md-4 edit" rel="global" field="nova_footer_phone">
                    <h4>Phone</h4>
                    <p>123-456-7890</p>
                    <h4>Email</h4>
                    <p>mail@yourcompany.com</p>
                    <div class="nova-footer-social">
                        <module type="social_links" />
                    </div>
                </div>
                <div class="col-12 col-md-4 edit" rel="global" field="nova_footer_address">
                    <h4>California</h4>
                    <p>21 Lebsack Harbor Apt. 276 Palo Alto, CA</p>
                    <h4>New York</h4>
                    <p>74 Howell Islands Suite 834 Rochester, NY</p>
                </div>
            </div>
            <div class="nova-footer-bottom">
                <p>&copy; All Rights Reserved.</p>
                <p>Create a website with Microweber</p>
            </div>
        </div>
    </footer>

    <button id="nova-to-top" class="btn nova-btn nova-btn-fill nova-to-top" type="button" aria-label="Back to top"><i class="mdi mdi-arrow-up"></i></button>

    <script>
    (function () {
        var toggle = document.querySelector('.nova-nav-toggle');
        var nav = document.getElementById('nova-nav');
        if (toggle && nav) {
            toggle.addEventListener('click', function () {
                var open = nav.classList.toggle('open');
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        }
        var toTop = document.getElementById('nova-to-top');
        if (toTop) {
            window.addEventListener('scroll', function () {
                toTop.classList.toggle('show', window.scrollY > 400);
            });
            toTop.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }
    })();
    </script>

</body>
</html>
