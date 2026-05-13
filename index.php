<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Derrick Hotel - Luxury Accommodation & Premium Services</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.2.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; }
        .navbar { background: rgba(30, 58, 138, 0.95) !important; box-shadow: 0 2px 10px rgba(0,0,0,0.1); padding: 15px 0; }
        .navbar-brand { font-weight: 700; font-size: 28px; color: #fff !important; display: flex; align-items: center; gap: 10px; }
        .navbar-brand i { font-size: 32px; color: #3b82f6; }
        .navbar-nav .nav-link { color: rgba(255,255,255,0.8) !important; margin: 0 10px; transition: all 0.3s; font-weight: 500; }
        .navbar-nav .nav-link:hover { color: #fff !important; border-bottom: 2px solid #3b82f6; }
        .hero { background: linear-gradient(135deg, rgba(30, 58, 138, 0.7) 0%, rgba(59, 130, 246, 0.7) 100%), url('./image/hotel3photo.avif') center/cover no-repeat; background-attachment: fixed; min-height: 600px; display: flex; align-items: center; justify-content: center; color: white; text-align: center; position: relative; }
        .hero::before { content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.3); }
        .hero-content { position: relative; z-index: 2; max-width: 800px; }
        .hero h1 { font-size: 56px; font-weight: 700; margin-bottom: 20px; text-shadow: 2px 2px 4px rgba(0,0,0,0.5); }
        .hero p { font-size: 24px; margin-bottom: 30px; opacity: 0.95; }
        .hero-btn { background: #3b82f6; color: white; padding: 15px 40px; border: none; border-radius: 6px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s; text-decoration: none; display: inline-block; margin: 0 10px; }
        .hero-btn:hover { background: #1e3a8a; transform: translateY(-2px); box-shadow: 0 10px 25px rgba(0,0,0,0.2); }
        section { padding: 60px 0; }
        .section-title { text-align: center; margin-bottom: 50px; }
        .section-title h2 { font-size: 42px; color: #1e3a8a; margin-bottom: 15px; font-weight: 700; }
        .section-title p { font-size: 18px; color: #6b7280; }
        #rooms { background: #f9fafb; }
        .room-card { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: all 0.3s; height: 100%; }
        .room-card:hover { transform: translateY(-8px); box-shadow: 0 8px 25px rgba(0,0,0,0.15); }
        .room-image { width: 100%; height: 250px; object-fit: cover; background: #e5e7eb; }
        .room-info { padding: 25px; }
        .room-info h3 { color: #1e3a8a; font-weight: 700; margin-bottom: 10px; font-size: 22px; }
        .room-price { color: #3b82f6; font-size: 24px; font-weight: 700; margin: 15px 0; }
        .room-features { list-style: none; margin: 15px 0; font-size: 14px; }
        .room-features li { padding: 5px 0; color: #6b7280; }
        .room-features li:before { content: "✓ "; color: #10b981; font-weight: 700; margin-right: 8px; }
        .room-btn { background: #3b82f6; color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; width: 100%; transition: all 0.3s; margin-top: 15px; }
        .room-btn:hover { background: #1e3a8a; }
        #facilities { background: white; }
        .facility-card { text-align: center; padding: 30px; background: white; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); transition: all 0.3s; }
        .facility-card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
        .facility-image { width: 100%; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 20px; }
        .facility-icon { font-size: 48px; color: #3b82f6; margin-bottom: 15px; display: inline-block; }
        .facility-card h3 { color: #1e3a8a; font-weight: 700; margin-bottom: 10px; font-size: 20px; }
        .facility-card p { color: #6b7280; font-size: 14px; }
        #about { background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); color: white; }
        .about-content { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: center; }
        .about-image { width: 100%; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        .about-image img { width: 100%; height: auto; display: block; }
        .about-text h2 { font-size: 36px; margin-bottom: 20px; font-weight: 700; }
        .about-text p { font-size: 16px; margin-bottom: 15px; line-height: 1.8; opacity: 0.95; }
        .about-list { list-style: none; margin: 20px 0; }
        .about-list li { padding: 10px 0; display: flex; align-items: center; gap: 15px; }
        .about-list li:before { content: "★"; font-size: 20px; color: #fbbf24; }
        #contact { background: #f9fafb; }
        .contact-box { background: white; padding: 30px; border-radius: 12px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .contact-icon { font-size: 36px; color: #3b82f6; margin-bottom: 15px; }
        .contact-box h3 { color: #1e3a8a; margin-bottom: 10px; font-weight: 700; }
        .contact-box p { color: #6b7280; }
        footer { background: #1e3a8a; color: white; padding: 40px 0 20px; margin-top: 60px; }
        .footer-content { display: grid; grid-template-columns: repeat(3, 1fr); gap: 40px; margin-bottom: 30px; }
        .footer-section h4 { font-weight: 700; margin-bottom: 20px; font-size: 18px; }
        .footer-section ul { list-style: none; }
        .footer-section ul li { margin-bottom: 10px; }
        .footer-section ul li a { color: rgba(255,255,255,0.8); text-decoration: none; transition: all 0.3s; }
        .footer-section ul li a:hover { color: #fff; padding-left: 5px; }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,0.2); padding-top: 20px; text-align: center; color: rgba(255,255,255,0.8); }
        .cta-section { background: linear-gradient(135deg, #3b82f6 0%, #1e3a8a 100%); color: white; padding: 60px 0; text-align: center; margin: 60px 0; }
        .cta-section h2 { font-size: 42px; margin-bottom: 20px; font-weight: 700; }
        .cta-section p { font-size: 18px; margin-bottom: 30px; opacity: 0.95; }
        .cta-btn { background: white; color: #3b82f6; padding: 15px 40px; border: none; border-radius: 6px; font-size: 16px; font-weight: 700; cursor: pointer; transition: all 0.3s; text-decoration: none; display: inline-block; }
        .cta-btn:hover { background: #f3f4f6; transform: translateY(-2px); }
        @media (max-width: 768px) { .hero h1 { font-size: 36px; } .hero p { font-size: 18px; } .about-content { grid-template-columns: 1fr; } .footer-content { grid-template-columns: 1fr; gap: 20px; } .section-title h2 { font-size: 32px; } }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-hotel"></i>DERRICK</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#rooms">Rooms</a></li>
                    <li class="nav-item"><a class="nav-link" href="#facilities">Facilities</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin/" style="color: #fbbf24 !important;">Admin</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-content">
            <h1>Welcome to Derrick Hotel</h1>
            <p>Experience Luxury, Comfort & Hospitality</p>
            <a href="#rooms" class="hero-btn"><i class="fas fa-door-open"></i> Book a Room</a>
            <a href="#contact" class="hero-btn"><i class="fas fa-phone"></i> Contact Us</a>
        </div>
    </section>

    <!-- Rooms Section -->
    <section id="rooms" class="container-fluid">
        <div class="container">
            <div class="section-title">
                <h2>Our Rooms</h2>
                <p>Choose from our selection of premium accommodations</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="room-card">
                        <img src="./image/hotel1photo.webp" alt="Superior Room" class="room-image">
                        <div class="room-info">
                            <h3>Superior Room</h3>
                            <div class="room-price">$150/night</div>
                            <ul class="room-features">
                                <li>King Size Bed</li>
                                <li>AC & Heating</li>
                                <li>Free WiFi</li>
                                <li>Smart TV</li>
                            </ul>
                            <button class="room-btn" onclick="alert('Book online or contact us for reservations')">Book Now</button>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="room-card">
                        <img src="./image/hotel2photo.jpg" alt="Deluxe Room" class="room-image">
                        <div class="room-info">
                            <h3>Deluxe Room</h3>
                            <div class="room-price">$200/night</div>
                            <ul class="room-features">
                                <li>Double Bed</li>
                                <li>City View</li>
                                <li>Spa Bathtub</li>
                                <li>Mini Bar</li>
                            </ul>
                            <button class="room-btn" onclick="alert('Book online or contact us for reservations')">Book Now</button>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="room-card">
                        <img src="./image/hotel4photo.jpg" alt="Guest House" class="room-image">
                        <div class="room-info">
                            <h3>Guest House</h3>
                            <div class="room-price">$250/night</div>
                            <ul class="room-features">
                                <li>Suite Layout</li>
                                <li>Living Area</li>
                                <li>Kitchen</li>
                                <li>Balcony</li>
                            </ul>
                            <button class="room-btn" onclick="alert('Book online or contact us for reservations')">Book Now</button>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="room-card">
                        <img src="./image/hotel3photo.avif" alt="Single Room" class="room-image">
                        <div class="room-info">
                            <h3>Single Room</h3>
                            <div class="room-price">$100/night</div>
                            <ul class="room-features">
                                <li>Single Bed</li>
                                <li>Compact Design</li>
                                <li>Work Desk</li>
                                <li>Shower</li>
                            </ul>
                            <button class="room-btn" onclick="alert('Book online or contact us for reservations')">Book Now</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Facilities Section -->
    <section id="facilities" class="container-fluid">
        <div class="container">
            <div class="section-title">
                <h2>Our Facilities</h2>
                <p>World-class amenities for your comfort</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="facility-card">
                        <img src="./image/swimingpool.jpg" alt="Swimming Pool" class="facility-image">
                        <i class="fas fa-water facility-icon"></i>
                        <h3>Swimming Pool</h3>
                        <p>Olympic-sized heated pool with professional lifeguards and wellness programs</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="facility-card">
                        <img src="./image/spa.jpg" alt="Spa" class="facility-image">
                        <i class="fas fa-spa facility-icon"></i>
                        <h3>Spa & Wellness</h3>
                        <p>Luxury spa with massage, sauna, and holistic wellness treatments</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="facility-card">
                        <img src="./image/food.jpg" alt="Restaurant" class="facility-image">
                        <i class="fas fa-utensils facility-icon"></i>
                        <h3>24/7 Restaurants</h3>
                        <p>Multiple dining options with international and local cuisines available round the clock</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="facility-card">
                        <img src="./image/gym.jpg" alt="Gym" class="facility-image">
                        <i class="fas fa-dumbbell facility-icon"></i>
                        <h3>24/7 Gym</h3>
                        <p>State-of-the-art fitness center with personal trainers and modern equipment</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="facility-card">
                        <img src="./image/heli.jpg" alt="Helicopter" class="facility-image">
                        <i class="fas fa-helicopter facility-icon"></i>
                        <h3>Helicopter Service</h3>
                        <p>Private helicopter tours and airport transfers for our valued guests</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="facility-card">
                        <i class="fas fa-briefcase facility-icon"></i>
                        <h3>Business Center</h3>
                        <p>Fully equipped conference halls and meeting rooms with high-speed internet</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about">
        <div class="container">
            <div class="about-content">
                <div class="about-image">
                    <img src="./image/hotel1photo.webp" alt="Derrick Hotel">
                </div>
                <div class="about-text">
                    <h2>About Derrick Hotel</h2>
                    <p>At Derrick Hotel, we believe that every guest deserves an unforgettable experience. With over a decade of excellence in hospitality, we've built a reputation for providing world-class service and luxurious accommodations.</p>
                    <p>Our commitment to excellence extends to every detail, from our meticulously maintained rooms to our attentive staff members who work tirelessly to exceed your expectations.</p>
                    <ul class="about-list">
                        <li>Award-winning luxury accommodations</li>
                        <li>Premium customer service 24/7</li>
                        <li>World-class facilities and amenities</li>
                        <li>Strategic locations in prime areas</li>
                        <li>Competitive pricing and special packages</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <div class="cta-section">
        <div class="container">
            <h2>Ready to Experience Luxury?</h2>
            <p>Book your stay at Derrick Hotel today and create unforgettable memories</p>
            <a href="#rooms" class="cta-btn">Reserve Your Room Now</a>
        </div>
    </div>

    <!-- Contact Section -->
    <section id="contact" class="container-fluid">
        <div class="container">
            <div class="section-title">
                <h2>Get In Touch</h2>
                <p>We're here to help you 24/7</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="contact-box">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <h3>Address</h3>
                        <p>123 Main Street<br>Kigali City, Country<br>5-Star District</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="contact-box">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <h3>Phone</h3>
                        <p>+1-555-0100<br>+1-555-0101<br>Available 24/7</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="contact-box">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h3>Email</h3>
                        <p>info@derrickhotel.com<br>reservations@derrickhotel.com<br>support@derrickhotel.com</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4><i class="fas fa-hotel"></i> Derrick Hotel</h4>
                    <p>Your destination for luxury accommodations and exceptional hospitality services.</p>
                </div>

                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="#home">Home</a></li>
                        <li><a href="#rooms">Rooms</a></li>
                        <li><a href="#facilities">Facilities</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h4>Follow Us</h4>
                    <ul>
                        <li><a href="#"><i class="fab fa-facebook"></i> Facebook</a></li>
                        <li><a href="#"><i class="fab fa-twitter"></i> Twitter</a></li>
                        <li><a href="#"><i class="fab fa-instagram"></i> Instagram</a></li>
                        <li><a href="#"><i class="fab fa-linkedin"></i> LinkedIn</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2026 Derrick Hotel. All rights reserved. | Privacy Policy | Terms of Service</p>
            </div>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.2.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>

</html>
