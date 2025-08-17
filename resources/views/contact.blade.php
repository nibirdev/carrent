@extends('layout.master')
@section('content')
    <!-- Contact Us Hero Section -->
    <section class="contact-hero">
        <div class="contact-overlay"></div>
        <div class="contact-content">
            <h1>Contact Us</h1>
            <p><a href="#">Home</a> › Contact</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="contact-container">
            <!-- Left: Contact Form -->
            <div class="contact-form">
                <h5>SEND US EMAIL</h5>
                <h2>Feel free to write</h2>
                <form id="contactForm">
                    <div class="form-row">
                        <input type="text" placeholder="Enter Name" required>
                        <input type="email" placeholder="Enter Email" required>
                    </div>
                    <div class="form-row">
                        <input type="text" placeholder="Enter Subject" required>
                        <input type="tel" placeholder="Enter Phone">
                    </div>
                    <textarea placeholder="Enter Message" required></textarea>
                    <div class="form-buttons">
                        <button type="submit" class="btn send">Send message</button>
                        <button type="reset" class="btn reset">Reset</button>
                    </div>
                </form>
            </div>

            <!-- Right: Contact Info -->
            <div class="contact-info">
                <h5>NEED ANY HELP?</h5>
                <h2>Get in touch with us</h2>
                <p>Lorem ipsum is simply free text available dolor sit amet consectetur notted adipisicing elit sed do
                    eiusmod tempor incididunt simply dolore magna.</p>

                <div class="info-box">
                    <div class="icon"><i class="fas fa-phone-alt"></i></div>
                    <div>
                        <h4>Have any question?</h4>
                        <p>Free +92 (020)-9850</p>
                    </div>
                </div>

                <div class="info-box">
                    <div class="icon"><i class="fa-solid fa-phone"></i></div>
                    <div>
                        <h4>Write email</h4>
                        <p>needhelp@company.com</p>
                    </div>
                </div>

                <div class="info-box">
                    <div class="icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div>
                        <h4>Visit anytime</h4>
                        <p>66 broklyn golden street. New York</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script src="{{ asset('Assets/JS/contact.js') }}"></script>
@endsection
