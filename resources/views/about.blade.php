@extends('layout.master')
@section('content')
    <!-- About Us Section -->
    <section class="cab-about-section">
        <div class="cab-container">

            <!-- Left: Car Image with Badge -->
            <div class="cab-image-area">
                <div class="service-badge">
                    <span class="badge-icon">🚗</span>
                    <div class="badge-text">
                        <strong>30 Years</strong><br>Of Reliable Service
                    </div>
                </div>
                <div class="car-wrapper">
                    <img src="{{ asset('Assets/Images/assets/car2.webp') }}" alt="Car" class="cab-image">
                </div>
            </div>

            <!-- Right: Text Content -->
            <div class="cab-text-area">
                <p class="cab-section-tag">ABOUT US</p>
                <h2>We Provide Trusted <span>Car Rental Service</span> Across The Country</h2>
                <p class="cab-description">
                    We offer a wide selection of well-maintained cars to make your travel smooth and enjoyable.
                    Our goal is to deliver safe, reliable, and affordable car rental services to all our customers.
                </p>
                <ul class="cab-list">
                    <li>✔ Clean and comfortable vehicles for every purpose.</li>
                    <li>✔ Affordable pricing with no hidden fees.</li>
                    <li>✔ 24/7 customer support for a hassle-free experience.</li>
                </ul>
                <a href="#" class="cab-button">Discover More →</a>
            </div>
        </div>
    </section>



    <!-- Ridek Car Rental Company Section with Carousel -->
    <section class="ridek-section">
        <div class="ridek-header">
            <h1>Start your trip with <br><span>Ridek Car Rental Company!</span></h1>
            <p>We offer vehicles for every travel need, ensuring a comfortable and enjoyable rental experience every time.
            </p>
        </div>

        <div class="ridek-carousel">
            <div class="ridek-cards">
                <div class="ridek-card">
                    <img src="{{ asset('Assets/Images/assets/car1.jpg') }}" alt="Family Trips">
                    <h3>Family Trips</h3>
                    <p>Choose from our spacious cars perfect for family travel and long drives.</p>
                    <a href="#" class="read-more">Read More</a>
                </div>

                <div class="ridek-card">
                    <img src="{{ asset('Assets/Images/assets/car1.jpg') }}" alt="Daily Rental">
                    <h3>Daily Rental</h3>
                    <p>Flexible daily rental options to suit your everyday travel demands.</p>
                    <a href="#" class="read-more">Read More</a>
                </div>

                <div class="ridek-card">
                    <img src="{{ asset('Assets/Images/assets/car1.jpg') }}" alt="Corporate Rental">
                    <h3>Corporate Rental</h3>
                    <p>Professional and reliable cars for your business and corporate travel.</p>
                    <a href="#" class="read-more">Read More</a>
                </div>

                <div class="ridek-card">
                    <img src="{{ asset('Assets/Images/assets/car1.jpg') }}" alt="Airport Pickup">
                    <h3>Airport Pickup</h3>
                    <p>On-time airport pickup & drop services for stress-free travel.</p>
                    <a href="#" class="read-more">Read More</a>
                </div>

                <div class="ridek-card">
                    <img src="{{ asset('Assets/Images/assets/car1.jpg') }}" alt="Airport Pickup">
                    <h3>Airport Pickup</h3>
                    <p>On-time airport pickup & drop services for stress-free travel.</p>
                    <a href="#" class="read-more">Read More</a>
                </div>

                <div class="ridek-card">
                    <img src="{{ asset('Assets/Images/assets/car1.jpg') }}" alt="Airport Pickup">
                    <h3>Airport Pickup</h3>
                    <p>On-time airport pickup & drop services for stress-free travel.</p>
                    <a href="#" class="read-more">Read More</a>
                </div>
            </div>

            <div class="carousel-controls">
                <button id="prevBtn">&#10094;</button>
                <button id="nextBtn">&#10095;</button>
            </div>
        </div>
    </section>



    <!-- About Our Company Section -->
    <section class="about-section">
        <div class="about-container">

            <!-- Left Image Area -->
            <div class="about-image">
                <div class="image-wrapper">
                    <img src="{{ asset('Assets/Images/assets/about1.png') }}" alt="Car Rental" class="main-image">
                    <img src="{{ asset('Assets/Images/assets/about2.jpg') }}" alt="Car Rental" class="overlay-image">
                    <div class="experience-badge">
                        <span>🚗</span>
                        <p>20 Years Experience</p>
                    </div>
                </div>
            </div>

            <!-- Right Text Area -->
            <div class="about-text">
                <p class="section-tag">/// ABOUT OUR COMPANY</p>
                <h2>Enjoy Comfortable and Flexible Trips with <span>Ridek Car Rentals!</span></h2>
                <p class="description">
                    We provide modern vehicles, flexible rental plans, and excellent customer service.
                    Whether it's a vacation trip or a business journey, our fleet has the perfect car for you.
                    Book your car from anywhere today!
                </p>

                <div class="about-footer">
                    <div class="founder">
                        <img src="{{ asset('Assets/Images/assets/profile.jpg') }}" alt="Founder">
                        <div>
                            <strong>Founder - CEO</strong>
                            <p class="signature">Mike Hardson</p>
                        </div>
                    </div>
                    <div class="call-info">
                        <strong>Call For Booking</strong>
                        <p class="phone-number">5267-214-392</p>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- Testimonials Section -->
    <section class="testimonial-section">
        <div class="testimonial-header">
            <p class="section-tag">TESTIMONIALS</p>
            <h2>What Our Clients <span>Say</span></h2>
            <div class="header-underline"></div>
        </div>

        <div class="testimonial-container">
            <div class="testimonial-track">

                <div class="testimonial-card">
                    <img src="{{ asset('Assets/Images/assets/profil.png') }}" alt="Nibir Hossain" class="client-img">
                    <h3>Nibir Hossain</h3>
                    <p class="role">Renter</p>
                    <p class="testimonial-text">The service was amazing, the car was clean and in excellent condition.
                        Highly recommended!</p>
                    <div class="stars">★★★★★</div>
                </div>

                <div class="testimonial-card">
                    <img src="{{ asset('Assets/Images/assets/saim.jpg') }}" alt="Saim Novak" class="client-img">
                    <h3>Saim Novak</h3>
                    <p class="role">Renter</p>
                    <p class="testimonial-text">Great experience! Booking was easy and the car performed perfectly during my
                        trip.</p>
                    <div class="stars">★★★★★</div>
                </div>

                <div class="testimonial-card">
                    <img src="{{ asset('Assets/Images/assets/esrat.jpg') }}" alt="Parker Esrat" class="client-img">
                    <h3>Parker Esrat</h3>
                    <p class="role">Renter</p>
                    <p class="testimonial-text">Very professional service and affordable prices. Will definitely rent again.
                    </p>
                    <div class="stars">★★★★★</div>
                </div>

                <div class="testimonial-card">
                    <img src="{{ asset('Assets/Images/assets/romman.jpg') }}" alt="Romman Jime" class="client-img">
                    <h3>Romman Jime</h3>
                    <p class="role">Renter</p>
                    <p class="testimonial-text">Comfortable car and excellent customer support. I enjoyed the entire
                        experience.</p>
                    <div class="stars">★★★★★</div>
                </div>

                <div class="testimonial-card">
                    <img src="{{ asset('Assets/Images/assets/afsar.jpg') }}" alt="Donald Afsar" class="client-img">
                    <h3>Donald Afsar</h3>
                    <p class="role">Renter</p>
                    <p class="testimonial-text">Fast booking and smooth pickup process. The car was perfect for my business
                        trip.</p>
                    <div class="stars">★★★★★</div>
                </div>

            </div>
        </div>

        <div class="testimonial-controls">
            <button id="prevBtn">❮</button>
            <button id="nextBtn">❯</button>
        </div>
    </section>




    <!-- Our Expert Drivers Section -->
    <section class="drivers-section">
        <div class="section-header">
            <p class="tagline">/// CHOOSE YOUR RIDE!</p>
            <h2>Our Featured Cars</h2>
            <p class="subtext">
                We offer a wide variety of cars so you can choose the one that best suits your travel needs.
            </p>
        </div>

        <div class="drivers-container">
            <!-- Driver 1 -->
            <div class="driver-card">
                <div class="driver-img">
                    <img src="{{ asset('Assets/Images/assets/driver1.jpg') }}" alt="BMW">
                </div>
                <div class="driver-info">
                    <h3>BMW X5</h3>
                    <span class="car-name">2008 Model</span>
                </div>
            </div>

            <!-- Driver 2 -->
            <div class="driver-card">
                <div class="driver-img">
                    <img src="{{ asset('Assets/Images/assets/driver1.jpg') }}" alt="Mercedes-Benz">
                </div>
                <div class="driver-info">
                    <h3>Mercedes-Benz</h3>
                    <span class="car-name">2015 Model</span>
                </div>
            </div>

            <!-- Driver 3 -->
            <div class="driver-card">
                <div class="driver-img">
                    <img src="{{ asset('Assets/Images/assets/driver1.jpg') }}" alt="Hyundai">
                </div>
                <div class="driver-info">
                    <h3>Hyundai</h3>
                    <span class="car-name">2022 Model</span>
                </div>
            </div>

            <!-- Driver 4 -->
            <div class="driver-card">
                <div class="driver-img">
                    <img src="{{ asset('Assets/Images/assets/driver1.jpg') }}" alt="Toyota">
                </div>
                <div class="driver-info">
                    <h3>Toyota Corolla</h3>
                    <span class="car-name">2020 Model</span>
                </div>
            </div>
        </div>
    </section>


    <script src="{{ asset('Assets/JS/frontend_about.js') }}"></script>
@endsection
