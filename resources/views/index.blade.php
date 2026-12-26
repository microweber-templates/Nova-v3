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
    {!! meta_tags_head() !!}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('packages/microweber-css-framework-bootstrap/css/mw-framework.css') }}" type="text/css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}">
    <link rel="stylesheet" href="{{ template_asset('css/nova.css') }}?v=nova2">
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
                    <module type="menu" template="navbar" />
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
                    <h1>We make brands impossible to ignore</h1>
                    <p>Nova is a small, sharp studio building brand identities, websites and motion for people with big ideas and no time to waste.</p>
                    <a class="btn nova-btn nova-btn-fill" href="#features">See our work</a>
                </div>
            </section>

            <section class="nova-section nova-features" id="features">
                <div class="nova-wrap">
                    <h2 class="nova-heading">What we do, done properly</h2>
                    <div class="row g-4">
                        <div class="col-12 col-md-4 nova-feature">
                            <i class="mdi mdi-account-plus-outline"></i>
                            <p>Identity systems with a point of view &mdash; logos, type and colour that actually hold up in the wild.</p>
                            <a class="btn nova-btn nova-btn-outline" href="#features">Learn More</a>
                        </div>
                        <div class="col-12 col-md-4 nova-feature">
                            <i class="mdi mdi-account-star-outline"></i>
                            <p>Fast, beautiful websites built to convert, launch on time and be easy to run after we leave.</p>
                            <a class="btn nova-btn nova-btn-outline" href="#features">Learn More</a>
                        </div>
                        <div class="col-12 col-md-4 nova-feature">
                            <i class="mdi mdi-account-outline"></i>
                            <p>Motion and film that give your launch the energy it deserves, from teaser to full campaign.</p>
                            <a class="btn nova-btn nova-btn-outline" href="#features">Learn More</a>
                        </div>
                    </div>
                </div>
            </section>

            <section class="nova-section nova-video">
                <div class="nova-wrap">
                    <h2 class="nova-heading">Share your story<br>with a video</h2>
                    <p class="nova-sub">Authenticity is key. Share your journey, your passion, and the real reason behind your venture. People connect with genuine stories.</p>
                    <a class="nova-video-frame ratio ratio-16x9" href="#blog" style="display:block;border-radius:16px;overflow:hidden;background:#111 center/cover url('{{ template_asset('img/video-poster.jpg') }}');text-decoration:none">
                        <span style="position:absolute;inset:0;background:rgba(17,17,17,.35)"></span>
                        <span style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:84px;height:84px;border-radius:50%;background:#f4a261;display:flex;align-items:center;justify-content:center;box-shadow:0 10px 30px rgba(0,0,0,.35)"><span style="width:0;height:0;border-style:solid;border-width:15px 0 15px 26px;border-color:transparent transparent transparent #fff;margin-left:6px"></span></span>
                    </a>
                </div>
            </section>

            <section class="nova-section nova-gallery">
                <div class="nova-wrap">
                    <div class="row g-4">
                        <div class="col-12 col-md-4 nova-gallery-card">
                            <img src="{{ template_asset('img/gallery/g1.jpg') }}" alt="Selected studio work">
                            <h3>Orbit &mdash; brand identity</h3>
                            <p>A full rebrand for a fintech startup &mdash; new name, logo system and a voice that finally fit.</p>
                            <a class="btn nova-btn nova-btn-fill" href="#features">View project</a>
                        </div>
                        <div class="col-12 col-md-4 nova-gallery-card">
                            <img src="{{ template_asset('img/gallery/g2.jpg') }}" alt="Selected studio work">
                            <h3>Lumen &mdash; website</h3>
                            <p>A conversion-focused site for a DTC brand that doubled signups in the first month.</p>
                            <a class="btn nova-btn nova-btn-fill" href="#features">View project</a>
                        </div>
                        <div class="col-12 col-md-4 nova-gallery-card">
                            <img src="{{ template_asset('img/gallery/g3.jpg') }}" alt="Selected studio work">
                            <h3>Pulse &mdash; launch film</h3>
                            <p>A 60-second launch film that racked up a million views in its first week.</p>
                            <a class="btn nova-btn nova-btn-fill" href="#features">View project</a>
                        </div>
                    </div>
                </div>
            </section>

            <section class="nova-section nova-story">
                <div class="nova-wrap nova-narrow">
                    <i class="mdi mdi-anchor nova-story-icon"></i>
                    <h2 class="nova-heading">A studio, not a factory</h2>
                    <p class="nova-sub">We take on a handful of projects at a time so every one gets our best thinking &mdash; senior people, start to finish, no handoffs to a junior team.</p>
                </div>
            </section>

            <section class="nova-section nova-blog" id="blog">
                <div class="nova-wrap">
                    <h2 class="nova-heading">From the journal</h2>
                    <div class="row g-4">
                        <div class="col-12 col-md-4 nova-gallery-card">
                            <img src="{{ template_asset('img/gallery/j1.jpg') }}" alt="Design process notes">
                            <h3>Branding is a decision, not a logo</h3>
                            <p>Why the hardest part of a rebrand happens long before anyone opens a design tool.</p>
                            <a class="btn nova-btn nova-btn-outline" href="#blog">Read more</a>
                        </div>
                        <div class="col-12 col-md-4 nova-gallery-card">
                            <img src="{{ template_asset('img/gallery/j2.jpg') }}" alt="Studio workspace">
                            <h3>Five sites, one week, zero drama</h3>
                            <p>How we ship fast without cutting the corners that actually matter.</p>
                            <a class="btn nova-btn nova-btn-outline" href="#blog">Read more</a>
                        </div>
                        <div class="col-12 col-md-4 nova-gallery-card">
                            <img src="{{ template_asset('img/gallery/j3.jpg') }}" alt="Colour samples on a desk">
                            <h3>The colour talk nobody asks for</h3>
                            <p>A short, opinionated guide to picking a palette your brand won't outgrow.</p>
                            <a class="btn nova-btn nova-btn-outline" href="#blog">Read more</a>
                        </div>
                    </div>
                </div>
            </section>

            <section class="nova-section nova-testimonials">
                <div class="nova-wrap nova-narrow">
                    <h2 class="nova-heading">Kind words from good people</h2>
                    <p class="nova-sub">We&rsquo;d rather let the work &mdash; and the people we did it with &mdash; speak for us.</p>
                    <figure class="nova-testimonial">
                        <img class="nova-avatar" src="{{ template_asset('img/gallery/g4.jpg') }}" alt="Hattie Nelson">
                        <blockquote>Nova rebranded us in six weeks and it changed how the whole market sees us. Sharp, fast and genuinely lovely to work with.</blockquote>
                        <figcaption>
                            <strong>Hattie Nelson</strong>
                            <span>CMO &middot; Northwind</span>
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
                    <h4>Nova Studio</h4>
                    <p>A small creative studio for brands with big ideas &mdash; identity, web and motion under one roof.</p>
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
