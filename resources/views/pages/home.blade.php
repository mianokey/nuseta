@extends('layouts.app')

@section('title', 'NUSETA | Making Christ Known. Transforming Lives.')
@section('description', 'Together in faith, service and fellowship, NUSETA shares the love of Jesus Christ and transforms communities.')

@section('content')
<section class="hero-section">
    <div class="hero-frame">
    <div class="hero-background"></div>
    <div class="hero-overlay"></div>
    <div class="container hero-container">
        <div class="hero-content reveal">
            <span class="hero-eyebrow">NOBLE USE EVANGELISM TEAM AND ASSOCIATES</span>
            <h1>Making Christ Known.<span>Transforming <em>Lives.</em></span></h1>
            <p>Together, we share the Gospel, serve communities,<br class="d-none d-md-block"> and bring hope to a broken world.</p>
            <div class="hero-actions">
                <a href="#missions" class="btn btn-nuseta">Explore Our Mission <i class="fas fa-arrow-right"></i></a>
                <a href="#stories" class="btn btn-outline-light"><i class="fas fa-play"></i> Watch Our Story</a>
            </div>
        </div>
    </div>
    <div class="hero-caption">Where Love begins <span>and never ends...</span></div>
    <div class="hero-pagination" role="group" aria-label="Choose a hero image">
        <button type="button" class="active" data-hero-image="{{ asset('assets/images/hero-children.jpg') }}" aria-label="Show children celebrating" aria-current="true"></button>
        <button type="button" data-hero-image="{{ asset('assets/images/involve-prayer.jpg') }}" aria-label="Show volunteers praying" aria-current="false"></button>
        <button type="button" data-hero-image="{{ asset('assets/images/gallery-building.jpg') }}" aria-label="Show a community mission" aria-current="false"></button>
    </div>
    </div>
</section>

<section class="inspiration-section" id="daily-inspiration" aria-label="Daily scripture and announcements">
    <div class="container">
        <div class="inspiration-slider" id="inspirationSlider">
            <div class="inspiration-track">
                <article class="inspiration-slide" aria-hidden="true">
                    <div class="scripture-pane">
                        <img src="{{ asset('assets/images/scripture-bible.jpg') }}" alt="An open Bible">
                        <div class="inspiration-content">
                            <div class="inspiration-label"><i class="fas fa-book-open"></i> DAILY SCRIPTURE</div>
                            <h2>“For we walk by faith,<br>not by sight.”</h2>
                            <div class="inspiration-reference">2 Corinthians 5:7</div>
                        </div>
                    </div>
                    <div class="announcement-pane">
                        <div class="inspiration-label"><i class="fas fa-bullhorn"></i> UPCOMING ANNOUNCEMENT</div>
                        <h2>Join us for our next Mission!</h2>
                        <p>Be part of the team as we reach more communities<br class="d-none d-xl-block"> with the love of Christ.</p>
                    </div>
                </article>
                <article class="inspiration-slide" aria-hidden="true">
                    <div class="scripture-pane">
                        <img src="{{ asset('assets/images/scripture-bible.jpg') }}" alt="An open Bible">
                        <div class="inspiration-content">
                            <div class="inspiration-label"><i class="fas fa-book-open"></i> DAILY SCRIPTURE</div>
                            <h2>“Go and make<br>disciples of all nations.”</h2>
                            <div class="inspiration-reference">Matthew 28:19</div>
                        </div>
                    </div>
                    <div class="announcement-pane">
                        <div class="inspiration-label"><i class="fas fa-bullhorn"></i> UPCOMING ANNOUNCEMENT</div>
                        <h2>Serve with us in your community.</h2>
                        <p>Share your gifts and help bring hope through<br class="d-none d-xl-block"> practical acts of service.</p>
                    </div>
                </article>
                <article class="inspiration-slide active" aria-hidden="false">
                    <div class="scripture-pane">
                        <img src="{{ asset('assets/images/scripture-bible.jpg') }}" alt="An open Bible">
                        <div class="inspiration-content">
                            <div class="inspiration-label"><i class="fas fa-book-open"></i> DAILY SCRIPTURE</div>
                            <h2>“Let your light<br>shine before others.”</h2>
                            <div class="inspiration-reference">Matthew 5:16</div>
                        </div>
                    </div>
                    <div class="announcement-pane">
                        <div class="inspiration-label"><i class="fas fa-bullhorn"></i> NUSETA ANNOUNCEMENT</div>
                        <h2>Faith grows when we serve together.</h2>
                        <p>Join the NUSETA community in fellowship,<br class="d-none d-xl-block"> evangelism and service.</p>
                    </div>
                </article>
            </div>
            <div class="inspiration-controls">
                <div class="inspiration-indicators">
                    <button type="button" class="inspiration-dot" data-slide="0" aria-label="Slide 1"></button>
                    <button type="button" class="inspiration-dot" data-slide="1" aria-label="Slide 2"></button>
                    <button type="button" class="inspiration-dot active" data-slide="2" aria-label="Slide 3" aria-current="true"></button>
                </div>
                <div class="inspiration-navigation">
                    <button type="button" id="inspirationPause" aria-label="Pause slideshow"><i class="fas fa-pause"></i></button>
                    <button type="button" id="inspirationPrevious" aria-label="Previous slide"><i class="fas fa-chevron-left"></i></button>
                    <button type="button" id="inspirationNext" aria-label="Next slide"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
            <div class="inspiration-progress"><span id="inspirationProgress"></span></div>
        </div>
    </div>
</section>

<section class="about-section section-padding" id="about">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-lg-4">
                <div class="about-image-wrap reveal">
                    <img src="{{ asset('assets/images/about-community.jpg') }}" alt="NUSETA members serving together">
                </div>
            </div>
            <div class="col-lg-5 about-copy">
                <div class="section-kicker reveal">ABOUT NUSETA</div>
                <h2 class="section-title reveal">A Ministry of Hope<br>and Transformation</h2>
                <p class="section-description reveal">NUSETA is committed to spreading the Gospel of Jesus Christ, serving communities and transforming lives through faith, love and action.</p>
                <a href="#stories" class="text-link reveal">Our Story <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="col-lg-3 about-values">
                <div class="about-value"><i class="fas fa-cross"></i><span>Share the<br>Gospel</span></div>
                <div class="about-value"><i class="fas fa-heart"></i><span>Serve with<br>Compassion</span></div>
                <div class="about-value"><i class="fas fa-users"></i><span>Build Stronger<br>Communities</span></div>
            </div>
        </div>
    </div>
</section>

<section class="impact-section" aria-label="NUSETA impact">
    <div class="container">
        <div class="row text-center align-items-center">
            <div class="col-6 col-lg-2"><div class="impact-item"><i class="fas fa-users"></i><strong class="counter" data-target="50000">0</strong><span>Lives Touched</span></div></div>
            <div class="col-6 col-lg-2"><div class="impact-item"><i class="fas fa-church"></i><strong class="counter" data-target="200">0</strong><span>Church Partnerships</span></div></div>
            <div class="col-6 col-lg-2"><div class="impact-item"><i class="fas fa-globe-africa"></i><strong class="counter" data-target="30">0</strong><span>Communities Served</span></div></div>
            <div class="col-6 col-lg-2"><div class="impact-item"><i class="fas fa-heart"></i><strong>100%</strong><span>Committed to His Mission</span></div></div>
            <div class="col-lg-4 impact-verse"><blockquote>“Therefore, since we have this ministry, as we have received mercy, we do not lose heart.”</blockquote><span>2 Corinthians 4:1</span></div>
        </div>
    </div>
</section>

<section class="missions-section section-padding" id="missions">
    <div class="container">
        <div class="missions-intro">
            <div class="section-kicker">OUR MISSIONS</div>
            <h2 class="section-title">Reaching Communities<br>with the Love of Christ</h2>
            <p class="section-description">From schools outreaches to within Kenyan border missions, we are committed to making Christ Known.</p>
            <a href="#get-involved" class="btn btn-nuseta">View All Missions <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="mission-cards">
            <article class="mission-card reveal"><img src="{{ asset('assets/images/mission-education.jpg') }}" alt="Children learning together"><div class="mission-overlay"><span class="mission-tag">Education</span><h3>Empowering Children</h3></div></article>
            <article class="mission-card reveal"><img src="{{ asset('assets/images/mission-outreach.jpg') }}" alt="Community outreach"><div class="mission-overlay"><span class="mission-tag">Outreach</span><h3>Community Impact</h3></div></article>
            <article class="mission-card reveal"><img src="{{ asset('assets/images/mission-discipleship.jpg') }}" alt="Open Bible"><div class="mission-overlay"><span class="mission-tag">Discipleship</span><h3>Grow in Faith</h3></div></article>
        </div>
    </div>
</section>

<section class="ministry-section section-padding" id="our-work">
    <div class="container">
        <div class="section-kicker">OUR WORK</div>
        <h2 class="section-title">Faith in action, every day.</h2>
        <div class="ministry-list">
            <article class="ministry-card reveal"><div class="ministry-icon"><i class="fas fa-cross"></i></div><h3>Evangelism</h3><p>Sharing the Gospel and making Jesus Christ known.</p></article>
            <article class="ministry-card reveal"><div class="ministry-icon"><i class="fas fa-book-open"></i></div><h3>Discipleship</h3><p>Growing together in faith and the knowledge of Christ.</p></article>
            <article class="ministry-card reveal"><div class="ministry-icon"><i class="fas fa-hands-helping"></i></div><h3>Community Outreach</h3><p>Demonstrating Christ’s love through practical service.</p></article>
            <article class="ministry-card reveal"><div class="ministry-icon"><i class="fas fa-users"></i></div><h3>Fellowship</h3><p>Building meaningful relationships and Christian community.</p></article>
        </div>
    </div>
</section>

<section class="stories-involve" id="stories">
    <div class="involve-panel" id="get-involved">
        <div class="involve-content reveal"><span>YOUR PART MATTERS</span><h2>Get Involved<br>in Our Mission</h2><p>Pray. Serve. Give. Share.</p><a href="#contact" class="btn btn-nuseta">Take Action <i class="fas fa-arrow-right"></i></a></div>
    </div>
    <div class="testimony-panel">
        <div class="section-kicker">TESTIMONIALS</div><h2>Stories of Faith and Impact</h2>
        <div class="testimony-content reveal"><img class="testimony-portrait" src="{{ asset('assets/images/story-portrait.jpg') }}" alt="NUSETA alumna"><i class="fas fa-quote-left testimony-quote"></i><blockquote>“NUSETA has brought hope to our community and strengthened our faith.”</blockquote><strong>— Esther Ndung’u, Associate</strong></div>
    </div>
</section>

<section class="gallery-section" id="gallery">
    <div class="container gallery-row">
        <div class="gallery-heading"><div class="section-kicker">OUR GALLERY</div><h2>Moments of Impact</h2></div>
        <div class="gallery-grid">
            <div class="gallery-image"><img src="{{ asset('assets/images/gallery-community.jpg') }}" alt="Students together"></div>
            <div class="gallery-image"><img src="{{ asset('assets/images/gallery-building.jpg') }}" alt="Community gathering"></div>
            <div class="gallery-image"><img src="{{ asset('assets/images/gallery-youth.jpg') }}" alt="Volunteers serving"></div>
            <div class="gallery-image"><img src="{{ asset('assets/images/gallery-service.jpg') }}" alt="Children at an activity"></div>
            <div class="gallery-image"><img src="{{ asset('assets/images/gallery-worship.jpg') }}" alt="Youth fellowship"></div>
        </div>
        <a href="#gallery" class="text-link">View Gallery <i class="fas fa-arrow-right"></i></a>
    </div>
</section>
@endsection






