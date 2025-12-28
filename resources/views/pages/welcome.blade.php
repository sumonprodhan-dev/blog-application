@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/homepage/style.css') }}">
@endpush

@section('content')

    <section class="container my-5">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <h1 class="hero-title">Transform Your Ideas Into Engaging Content</h1>
                <p class="hero-subtitle">Join thousands of writers and readers on our professional blogging platform.
                    Discover insights, share knowledge, and grow your audience with our modern tools.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#featured" class="btn btn-primary btn-lg">Explore Articles</a>
                    <a href="#newsletter" class="btn btn-outline-primary btn-lg">Start Reading</a>
                </div>

                <div class="hero-stats">
                    <div class="stat-item">
                        <div class="stat-number">2,500+</div>
                        <div class="stat-label">Published Articles</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">50K+</div>
                        <div class="stat-label">Monthly Readers</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">150+</div>
                        <div class="stat-label">Expert Writers</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1499750310107-5fef28a66643?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80"
                        alt="Blog Hero" class="img-fluid rounded-3 shadow-lg">
                    <div class="position-absolute bottom-0 start-0 bg-white p-3 rounded-3 shadow m-3" data-aos="fade-up"
                        data-aos-delay="300">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary rounded-circle p-2 me-3">
                                <i class="bi bi-trophy text-white"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">Featured Article of the Week</h6>
                                <small class="text-muted">"Future of Web Development"</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Posts -->
    <section class="featured-section" id="featured">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="section-title center" data-aos="fade-up">Featured Articles</h2>
                    <p class="text-muted" data-aos="fade-up" data-aos-delay="100">Discover our most popular and
                        insightful articles from expert writers</p>
                </div>
            </div>

            <div class="row g-4">
                @foreach ($featuredPosts as $post)
                    <div class="col-lg-4 col-md-6" data-aos="fade-up">
                        <div class="featured-card">
                            <img src="{{ asset('images/blogs/' . $post->image) }}" class="featured-card-img"
                                alt="{{ $post->title }}">
                            <div class="featured-card-content">
                                <span class="post-category">{{ $post->category->name }}</span>
                                <h4>{{ Str::limit($post->title, 40) }}</h4>
                                <p class="text-muted">{{ Str::limit(strip_tags($post->description), 100) }}</p>
                                <div class="post-meta">
                                    <span><i class="bi bi-person"></i> {{ $post->user->name }}</span>
                                    <span><i class="bi bi-calendar"></i> {{ $post->created_at->format('M d, Y') }}</span>
                                </div>
                                <a href="{{ route('admin.posts.index') }}"
                                    class="text-decoration-none text-primary fw-semibold">Read More →</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-5" data-aos="fade-up">
                <a href="{{ route('blog') }}" class="btn btn-outline-primary btn-lg">View All Blogs</a>
            </div>
        </div>
    </section>

    <!-- Newsletter -->
    <section class="newsletter-section" id="newsletter">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center position-relative z-1" data-aos="fade-up">
                    <h2 class="newsletter-title">Stay Updated</h2>
                    <p class="newsletter-subtitle">Subscribe to our newsletter and never miss our latest articles,
                        updates, and exclusive content.</p>

                    <div class="newsletter-form">
                        <div class="input-group mb-3">
                            <input type="email" class="form-control" placeholder="Enter your email address">
                            <button class="btn btn-light" type="button">
                                <i class="bi bi-send me-2"></i>Subscribe
                            </button>
                        </div>
                        <p class="text-white-50 small">By subscribing, you agree with our Privacy Policy</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="testimonials-section" id="testimonials">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="section-title center" data-aos="fade-up">What Our Readers Say</h2>
                    <p class="text-muted" data-aos="fade-up" data-aos-delay="100">Join thousands of satisfied readers
                        and writers</p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="0">
                    <div class="testimonial-card">
                        <div class="testimonial-text">
                            The quality of articles on ModernBlog is exceptional. I've learned so much about web
                            development from the expert writers here.
                        </div>
                        <div class="testimonial-author">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=200&q=80"
                                alt="Alex Johnson" class="author-img">
                            <div>
                                <h5 class="mb-0">Alex Johnson</h5>
                                <p class="text-muted mb-0">Frontend Developer</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="testimonial-card">
                        <div class="testimonial-text">
                            As a content writer, I find endless inspiration here. The platform is clean, professional,
                            and the community is amazing.
                        </div>
                        <div class="testimonial-author">
                            <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=200&q=80"
                                alt="Maria Garcia" class="author-img">
                            <div>
                                <h5 class="mb-0">Maria Garcia</h5>
                                <p class="text-muted mb-0">Content Strategist</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="testimonial-card">
                        <div class="testimonial-text">
                            ModernBlog has become my go-to resource for staying updated with industry trends. The
                            articles are always well-researched.
                        </div>
                        <div class="testimonial-author">
                            <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=200&q=80"
                                alt="David Kim" class="author-img">
                            <div>
                                <h5 class="mb-0">David Kim</h5>
                                <p class="text-muted mb-0">Tech Entrepreneur</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @push('scripts')
        <!-- AOS Animation Library -->
        <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

        <script>
            // Initialize AOS Animation
            AOS.init({
                duration: 1000,
                once: true,
                offset: 100
            });

            // Navbar scroll effect
            window.addEventListener('scroll', function() {
                const navbar = document.querySelector('.navbar');
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            });

            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();

                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;

                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 80,
                            behavior: 'smooth'
                        });
                    }
                });
            });

            // Newsletter form submission
            document.querySelector('.newsletter-form button').addEventListener('click', function() {
                const emailInput = document.querySelector('.newsletter-form input[type="email"]');
                const email = emailInput.value;

                if (email && email.includes('@')) {
                    alert(`Thank you for subscribing with email: ${email}`);
                    emailInput.value = '';
                } else {
                    alert('Please enter a valid email address');
                }
            });

            // Fade-in animation on scroll
            function checkFadeIn() {
                const fadeElements = document.querySelectorAll('.fade-in');

                fadeElements.forEach(element => {
                    const elementTop = element.getBoundingClientRect().top;
                    const elementVisible = 150;

                    if (elementTop < window.innerHeight - elementVisible) {
                        element.classList.add('visible');
                    }
                });
            }

            // Add fade-in class to elements
            document.addEventListener('DOMContentLoaded', function() {
                const sections = document.querySelectorAll('section');
                sections.forEach(section => {
                    section.classList.add('fade-in');
                });

                // Initial check
                checkFadeIn();
            });

            // Check on scroll
            window.addEventListener('scroll', checkFadeIn);
        </script>
    @endpush
@endsection
