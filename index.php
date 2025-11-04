<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RetailiqToday - Fresh Flowers & Floral Arrangements | Local Florist</title>
    <meta name="description" content="RetailiqToday offers beautiful fresh flowers, custom floral arrangements, wedding bouquets, and seasonal decorations. Expert florists serving the community with quality blooms for every occasion.">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Georgia', serif;
            line-height: 1.6;
            color: #2c3e50;
            background-color: #fefefe;
        }

        .nav-container-x9k2 {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .nav-wrapper-b7m3 {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo-section-p4q8 {
            font-size: 1.8rem;
            font-weight: bold;
            color: white;
            text-decoration: none;
        }

        .nav-menu-r5t1 {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-item-w3z7 a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .nav-item-w3z7 a:hover {
            color: #f1c40f;
        }

        .hero-section-d8n4 {
            background: linear-gradient(rgba(46, 204, 113, 0.8), rgba(39, 174, 96, 0.8)), url('https://images.pexels.com/photos/1070850/pexels-photo-1070850.jpeg') center/cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-top: 70px;
        }

        .hero-content-k6j9 {
            max-width: 800px;
            padding: 2rem;
        }

        .hero-title-m2l5 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .hero-subtitle-v8x1 {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .cta-button-h4c6 {
            background: #f39c12;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .cta-button-h4c6:hover {
            background: #e67e22;
            transform: translateY(-2px);
        }

        .about-section-q9w2 {
            padding: 80px 0;
            background: #ecf0f1;
        }

        .container-fluid-a7s4 {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .section-title-n3f8 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #2c3e50;
        }

        .about-grid-u5y7 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .about-text-z1k3 {
            font-size: 1.1rem;
            line-height: 1.8;
        }

        .about-image-e6r9 {
            text-align: center;
        }

        .about-image-e6r9 img {
            max-width: 100%;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .services-section-t2b5 {
            padding: 80px 0;
            background: white;
        }

        .services-grid-i8o4 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 3rem;
            margin-top: 3rem;
        }

        .service-card-j7p1 {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            transition: transform 0.3s ease;
            border: 2px solid transparent;
        }

        .service-card-j7p1:hover {
            transform: translateY(-5px);
            border-color: #27ae60;
        }

        .service-icon-x4m8 {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #27ae60;
        }

        .history-section-l9v3 {
            padding: 80px 0;
            background: linear-gradient(135deg, #74b9ff, #0984e3);
            color: white;
        }

        .history-timeline-c5n2 {
            max-width: 800px;
            margin: 0 auto;
        }

        .timeline-item-g8h4 {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            margin: 2rem 0;
            border-radius: 15px;
            border-left: 5px solid #f39c12;
        }

        .timeline-year-f2k7 {
            font-size: 1.5rem;
            font-weight: bold;
            color: #f39c12;
            margin-bottom: 0.5rem;
        }

        .reviews-section-s6d1 {
            padding: 80px 0;
            background: #2c3e50;
            color: white;
        }

        .reviews-grid-y3q9 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .review-card-p8w5 {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            border-radius: 15px;
            position: relative;
        }

        .review-stars-k1m7 {
            color: #f39c12;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .review-author-n4x6 {
            font-weight: bold;
            margin-top: 1rem;
            color: #f39c12;
        }

        .specialty-section-r7t2 {
            padding: 80px 0;
            background: #e8f5e8;
        }

        .specialty-grid-b9v4 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .specialty-item-h5c8 {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .contact-section-m3l6 {
            padding: 80px 0;
            background: #34495e;
            color: white;
        }

        .contact-grid-w8j1 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            margin-top: 3rem;
        }

        .contact-info-q2n5 h3 {
            color: #f39c12;
            margin-bottom: 1rem;
        }

        .contact-item-z7k4 {
            margin: 1rem 0;
            font-size: 1.1rem;
        }

        .phone-link-d6p3 {
            color: #f39c12;
            text-decoration: none;
        }

        .phone-link-d6p3:hover {
            color: #e67e22;
        }

        .footer-section-v1s9 {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 2rem 0;
            border-top: 3px solid #27ae60;
        }

        .modal-overlay-x8f2 {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 2000;
        }

        .modal-content-y4g7 {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 2rem;
            border-radius: 15px;
            max-width: 800px;
            max-height: 80vh;
            overflow-y: auto;
            color: #2c3e50;
        }

        .modal-close-k9h3 {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 2rem;
            cursor: pointer;
            color: #e74c3c;
        }

        .seasonal-section-a4b8 {
            padding: 80px 0;
            background: linear-gradient(45deg, #ff9a9e, #fecfef);
        }

        .seasonal-grid-c7d2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .seasonal-card-e3f6 {
            background: rgba(255,255,255,0.9);
            padding: 2rem;
            border-radius: 20px;
            text-align: center;
            backdrop-filter: blur(10px);
        }

        @media (max-width: 768px) {
            .nav-menu-r5t1 {
                flex-direction: column;
                gap: 1rem;
            }
            
            .hero-title-m2l5 {
                font-size: 2.5rem;
            }
            
            .about-grid-u5y7,
            .contact-grid-w8j1 {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
        }
    </style>
</head>
<body>
    <nav class="nav-container-x9k2">
        <div class="nav-wrapper-b7m3">
            <a href="#home" class="logo-section-p4q8">RetailiqToday</a>
            <ul class="nav-menu-r5t1">
                <li class="nav-item-w3z7"><a href="#home">Home</a></li>
                <li class="nav-item-w3z7"><a href="#about">About</a></li>
                <li class="nav-item-w3z7"><a href="#services">Services</a></li>
                <li class="nav-item-w3z7"><a href="#history">Our Story</a></li>
                <li class="nav-item-w3z7"><a href="#seasonal">Seasonal</a></li>
                <li class="nav-item-w3z7"><a href="#specialty">Specialties</a></li>
                <li class="nav-item-w3z7"><a href="#reviews">Reviews</a></li>
                <li class="nav-item-w3z7"><a href="#contact">Contact</a></li>
                <li class="nav-item-w3z7"><a href="#" onclick="showPrivacy()">Privacy</a></li>
                <li class="nav-item-w3z7"><a href="#" onclick="showTerms()">Terms</a></li>
            </ul>
        </div>
    </nav>

    <section id="home" class="hero-section-d8n4">
        <div class="hero-content-k6j9">
            <h1 class="hero-title-m2l5">Beautiful Blooms for Every Moment</h1>
            <p class="hero-subtitle-v8x1">Creating stunning floral arrangements that bring joy and elegance to your special occasions</p>
            <a href="#contact" class="cta-button-h4c6">Order Your Flowers Today</a>
        </div>
    </section>

    <section id="about" class="about-section-q9w2">
        <div class="container-fluid-a7s4">
            <h2 class="section-title-n3f8">About RetailiqToday</h2>
            <div class="about-grid-u5y7">
                <div class="about-text-z1k3">
                    <p>At RetailiqToday, we believe that flowers have the power to transform any space and touch hearts in the most meaningful ways. Our passionate team of skilled florists combines artistic vision with fresh, quality blooms to create arrangements that tell your unique story.</p>
                    <br>
                    <p>Whether you're celebrating a wedding, expressing sympathy, or simply brightening someone's day, we carefully select each stem to ensure your floral gift conveys exactly the right sentiment. Our commitment to excellence and attention to detail has made us a trusted name in the community.</p>
                    <br>
                    <p>From classic roses to exotic orchids, seasonal wildflowers to elegant lilies, we work with nature's finest offerings to bring your vision to life.</p>
                </div>
                <div class="about-image-e6r9">
                    <img src="https://images.pexels.com/photos/1070850/pexels-photo-1070850.jpeg" alt="Beautiful flower arrangement">
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="services-section-t2b5">
        <div class="container-fluid-a7s4">
            <h2 class="section-title-n3f8">Our Floral Services</h2>
            <div class="services-grid-i8o4">
                <div class="service-card-j7p1">
                    <div class="service-icon-x4m8">🌹</div>
                    <h3>Wedding Flowers</h3>
                    <p>Create the perfect atmosphere for your special day with custom bridal bouquets, centerpieces, and ceremony decorations that reflect your personal style and love story.</p>
                </div>
                <div class="service-card-j7p1">
                    <div class="service-icon-x4m8">🎉</div>
                    <h3>Event Arrangements</h3>
                    <p>Transform any celebration with stunning floral displays. From birthday parties to corporate events, we design arrangements that make every occasion memorable.</p>
                </div>
                <div class="service-card-j7p1">
                    <div class="service-icon-x4m8">💐</div>
                    <h3>Daily Fresh Bouquets</h3>
                    <p>Brighten someone's day with our carefully crafted daily bouquets featuring the freshest seasonal flowers, perfect for any spontaneous gesture of love or appreciation.</p>
                </div>
                <div class="service-card-j7p1">
                    <div class="service-icon-x4m8">🏠</div>
                    <h3>Home Decorations</h3>
                    <p>Enhance your living space with beautiful floral arrangements designed to complement your home's aesthetic and bring natural beauty indoors.</p>
                </div>
                <div class="service-card-j7p1">
                    <div class="service-icon-x4m8">🕊️</div>
                    <h3>Sympathy Flowers</h3>
                    <p>Express your condolences with tasteful and respectful floral tributes that provide comfort during difficult times and honor the memory of loved ones.</p>
                </div>
                <div class="service-card-j7p1">
                    <div class="service-icon-x4m8">🎁</div>
                    <h3>Custom Arrangements</h3>
                    <p>Work directly with our designers to create one-of-a-kind arrangements tailored to your specific needs, preferences, and the message you want to convey.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="history" class="history-section-l9v3">
        <div class="container-fluid-a7s4">
            <h2 class="section-title-n3f8">Our Blooming Story</h2>
            <div class="history-timeline-c5n2">
                <div class="timeline-item-g8h4">
                    <div class="timeline-year-f2k7">2018</div>
                    <p>RetailiqToday began as a small family dream in a cozy corner shop. Sarah Martinez, a passionate horticulturist, opened our doors with just a handful of local flower varieties and an unwavering commitment to quality.</p>
                </div>
                <div class="timeline-item-g8h4">
                    <div class="timeline-year-f2k7">2019</div>
                    <p>Our reputation for exceptional service grew rapidly. We expanded our team to include three skilled florists and began offering wedding consultation services, quickly becoming a favorite among local couples.</p>
                </div>
                <div class="timeline-item-g8h4">
                    <div class="timeline-year-f2k7">2020</div>
                    <p>Despite challenging times, we adapted by launching contactless delivery services and creating hope-filled arrangements for healthcare workers. Our community support initiatives touched hundreds of families.</p>
                </div>
                <div class="timeline-item-g8h4">
                    <div class="timeline-year-f2k7">2021</div>
                    <p>We moved to our current spacious location, featuring a design studio and expanded cooler space. This allowed us to work with exotic flowers and create larger installations for corporate clients.</p>
                </div>
                <div class="timeline-item-g8h4">
                    <div class="timeline-year-f2k7">2023</div>
                    <p>Today, RetailiqToday serves over 500 satisfied customers monthly. Our team of eight dedicated professionals continues to innovate while maintaining the personal touch that started our journey.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="seasonal" class="seasonal-section-a4b8">
        <div class="container-fluid-a7s4">
            <h2 class="section-title-n3f8">Seasonal Collections</h2>
            <div class="seasonal-grid-c7d2">
                <div class="seasonal-card-e3f6">
                    <h3>Spring Awakening</h3>
                    <p>Celebrate renewal with fresh tulips, daffodils, and cherry blossoms. Our spring collection captures the essence of new beginnings with vibrant colors and delicate fragrances that awaken the senses.</p>
                </div>
                <div class="seasonal-card-e3f6">
                    <h3>Summer Radiance</h3>
                    <p>Embrace the warmth with sunflowers, peonies, and garden roses. Bold, cheerful arrangements that reflect the joy and energy of summer days, perfect for outdoor celebrations and bright home decor.</p>
                </div>
                <div class="seasonal-card-e3f6">
                    <h3>Autumn Harvest</h3>
                    <p>Rich chrysanthemums, marigolds, and seasonal foliage create warm, inviting displays. Our fall arrangements incorporate natural elements like pinecones and berries for a cozy, rustic charm.</p>
                </div>
                <div class="seasonal-card-e3f6">
                    <h3>Winter Elegance</h3>
                    <p>Sophisticated arrangements featuring white roses, evergreen branches, and silver accents. Create magical winter wonderlands with our holiday-inspired designs and festive centerpieces.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="specialty" class="specialty-section-r7t2">
        <div class="container-fluid-a7s4">
            <h2 class="section-title-n3f8">Our Specialties</h2>
            <div class="specialty-grid-b9v4">
                <div class="specialty-item-h5c8">
                    <h3>Orchid Collections</h3>
                    <p>Exotic orchids sourced from trusted growers worldwide. These elegant blooms add sophistication to any space and make extraordinary gifts for discerning recipients.</p>
                </div>
                <div class="specialty-item-h5c8">
                    <h3>Wildflower Meadows</h3>
                    <p>Natural, organic arrangements featuring locally foraged wildflowers. Perfect for rustic weddings and those who appreciate the untamed beauty of nature.</p>
                </div>
                <div class="specialty-item-h5c8">
                    <h3>Succulent Gardens</h3>
                    <p>Low-maintenance succulent arrangements that bring modern style to homes and offices. These living sculptures require minimal care while providing lasting beauty.</p>
                </div>
                <div class="specialty-item-h5c8">
                    <h3>Herb & Flower Blends</h3>
                    <p>Unique combinations of aromatic herbs and flowers that engage multiple senses. These arrangements offer both visual appeal and delightful fragrances.</p>
                </div>
                <div class="specialty-item-h5c8">
                    <h3>Vintage Style Bouquets</h3>
                    <p>Romantic arrangements inspired by classic garden styles. Featuring soft pastels, delicate textures, and timeless flower varieties that never go out of style.</p>
                </div>
                <div class="specialty-item-h5c8">
                    <h3>Tropical Paradise</h3>
                    <p>Bold, vibrant tropical flowers including birds of paradise, anthuriums, and proteas. These striking arrangements bring exotic beauty to any environment.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="reviews" class="reviews-section-s6d1">
        <div class="container-fluid-a7s4">
            <h2 class="section-title-n3f8">What Our Customers Say</h2>
            <div class="reviews-grid-y3q9">
                <div class="review-card-p8w5">
                    <div class="review-stars-k1m7">★★★★★</div>
                    <p>"The wedding bouquet exceeded all my expectations! Sarah and her team captured exactly what I envisioned. Every guest commented on how beautiful the flowers were. RetailiqToday made our special day even more magical."</p>
                    <div class="review-author-n4x6">- Emily Chen</div>
                </div>
                <div class="review-card-p8w5">
                    <div class="review-stars-k1m7">★★★★★</div>
                    <p>"I order flowers monthly for our office reception area. The arrangements are always fresh, creative, and perfectly sized for our space. The team remembers our preferences and consistently delivers excellence."</p>
                    <div class="review-author-n4x6">- Michael Rodriguez</div>
                </div>
                <div class="review-card-p8w5">
                    <div class="review-stars-k1m7">★★★★★</div>
                    <p>"When my grandmother passed away, RetailiqToday created the most beautiful sympathy arrangement. It was tasteful, elegant, and brought comfort to our family during a difficult time. Their compassion meant everything to us."</p>
                    <div class="review-author-n4x6">- Jennifer Thompson</div>
                </div>
                <div class="review-card-p8w5">
                    <div class="review-stars-k1m7">★★★★★</div>
                    <p>"The surprise bouquet I sent to my wife was absolutely stunning! The delivery was prompt, and the flowers stayed fresh for over a week. RetailiqToday helped me make a perfect romantic gesture."</p>
                    <div class="review-author-n4x6">- David Park</div>
                </div>
                <div class="review-card-p8w5">
                    <div class="review-stars-k1m7">★★★★★</div>
                    <p>"Their seasonal arrangements for our restaurant have become a signature feature. Customers always ask about the beautiful flowers. The team understands our aesthetic perfectly and delivers consistently."</p>
                    <div class="review-author-n4x6">- Maria Gonzalez</div>
                </div>
                <div class="review-card-p8w5">
                    <div class="review-stars-k1m7">★★★★★</div>
                    <p>"I'm not usually a flower person, but RetailiqToday changed my mind completely. Their succulent arrangements are modern, stylish, and perfect for my minimalist home. Great customer service too!"</p>
                    <div class="review-author-n4x6">- Alex Johnson</div>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="contact-section-m3l6">
        <div class="container-fluid-a7s4">
            <h2 class="section-title-n3f8">Get In Touch</h2>
            <div class="contact-grid-w8j1">
                <div class="contact-info-q2n5">
                    <h3>Visit Our Flower Shop</h3>
                    <div class="contact-item-z7k4">
                        <strong>Address:</strong><br>
                        1247 Blossom Avenue<br>
                        Garden District, FL 33156
                    </div>
                    <div class="contact-item-z7k4">
                        <strong>Phone:</strong><br>
                        <a href="tel:+1-305-892-4567" class="phone-link-d6p3">+1 (305) 892-4567</a>
                    </div>
                    <div class="contact-item-z7k4">
                        <strong>Email:</strong><br>
                        hello@retailiqtoday.com
                    </div>
                    <div class="contact-item-z7k4">
                        <strong>Business Hours:</strong><br>
                        Monday - Friday: 8:00 AM - 7:00 PM<br>
                        Saturday: 9:00 AM - 6:00 PM<br>
                        Sunday: 10:00 AM - 4:00 PM
                    </div>
                </div>
                <div class="contact-form-section-l8p2">
                    <h3>Send Us a Message</h3>
                    <p>Planning something special? Have questions about our services? We'd love to hear from you! Our team typically responds within 2 hours during business hours.</p>
                    <br>
                    <p>For urgent orders or same-day delivery requests, please call us directly. We're here to help make your floral dreams come true!</p>
                    <br>
                    <p><strong>Emergency Contact:</strong> For after-hours funeral arrangements, please call <a href="tel:+1-305-892-4567" class="phone-link-d6p3">+1 (305) 892-4567</a> and leave a detailed message.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer-section-v1s9">
        <div class="container-fluid-a7s4">
            <p>© 2024 RetailiqToday. All rights reserved. | Creating beautiful moments with fresh flowers since 2018.</p>
        </div>
    </footer>

    <!-- Privacy Policy Modal -->
    <div id="privacyModal" class="modal-overlay-x8f2">
        <div class="modal-content-y4g7">
            <span class="modal-close-k9h3" onclick="closeModal('privacyModal')">×</span>
            <h2>Privacy Policy</h2>
            <p><strong>Effective Date:</strong> January 1, 2024</p>
            
            <h3>Information We Collect</h3>
            <p>RetailiqToday collects information you provide directly to us, such as when you place an order, create an account, or contact us. This may include your name, email address, phone number, delivery address, and payment information.</p>
            
            <h3>How We Use Your Information</h3>
            <p>We use the information we collect to process your orders, communicate with you about your purchases, provide customer service, and improve our services. We may also use your information to send you promotional materials about our products and services.</p>
            
            <h3>Information Sharing</h3>
            <p>We do not sell, trade, or otherwise transfer your personal information to third parties except as described in this policy. We may share your information with service providers who assist us in operating our business, such as payment processors and delivery services.</p>
            
            <h3>Data Security</h3>
            <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. However, no method of transmission over the internet is 100% secure.</p>
            
            <h3>Contact Us</h3>
            <p>If you have any questions about this Privacy Policy, please contact us at hello@retailiqtoday.com or call +1 (305) 892-4567.</p>
        </div>
    </div>

    <!-- Terms of Service Modal -->
    <div id="termsModal" class="modal-overlay-x8f2">
        <div class="modal-content-y4g7">
            <span class="modal-close-k9h3" onclick="closeModal('termsModal')">×</span>
            <h2>Terms of Service</h2>
            <p><strong>Effective Date:</strong> January 1, 2024</p>
            
            <h3>Acceptance of Terms</h3>
            <p>By using RetailiqToday's services, you agree to be bound by these Terms of Service. If you do not agree to these terms, please do not use our services.</p>
            
            <h3>Orders and Payment</h3>
            <p>All orders are subject to acceptance by RetailiqToday. We reserve the right to refuse or cancel any order at our discretion. Payment is due at the time of order placement. We accept major credit cards and cash for in-store purchases.</p>
        <h3>Delivery Policy</h3>
        <p>We strive to deliver all orders on time and in excellent condition. However, delivery times are estimates and may be affected by weather, traffic, or other circumstances beyond our control. We are not liable for delays in delivery.</p>
        
        <h3>Product Quality</h3>
        <p>Fresh flowers are natural products and may vary in appearance from photos or descriptions. We guarantee the freshness and quality of our flowers at the time of delivery. If you are not satisfied with your order, please contact us within 24 hours of delivery.</p>
        
        <h3>Cancellation Policy</h3>
        <p>Orders may be cancelled up to 2 hours before scheduled delivery time. Cancellations made less than 2 hours before delivery may be subject to a cancellation fee. Custom arrangements and wedding orders have different cancellation policies.</p>
        
        <h3>Limitation of Liability</h3>
        <p>RetailiqToday's liability is limited to the purchase price of the products ordered. We are not liable for any indirect, incidental, or consequential damages arising from the use of our products or services.</p>
        
        <h3>Contact Information</h3>
        <p>For questions about these Terms of Service, please contact us at hello@retailiqtoday.com or call +1 (305) 892-4567.</p>
    </div>
</div>

<script>
    // Smooth scrolling for navigation links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Modal functions
    function showPrivacy() {
        document.getElementById('privacyModal').style.display = 'block';
        document.body.style.overflow = 'hidden';
    }

    function showTerms() {
        document.getElementById('termsModal').style.display = 'block';
        document.body.style.overflow = 'hidden';
    }

    function closeModal(modalId) {
        document.getElementById(modalId).style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    // Close modal when clicking outside
    window.addEventListener('click', function(event) {
        const privacyModal = document.getElementById('privacyModal');
        const termsModal = document.getElementById('termsModal');
        
        if (event.target === privacyModal) {
            closeModal('privacyModal');
        }
        if (event.target === termsModal) {
            closeModal('termsModal');
        }
    });

    // Add scroll effect to navigation
    window.addEventListener('scroll', function() {
        const nav = document.querySelector('.nav-container-x9k2');
        if (window.scrollY > 100) {
            nav.style.background = 'linear-gradient(135deg, rgba(39, 174, 96, 0.95), rgba(46, 204, 113, 0.95))';
            nav.style.backdropFilter = 'blur(10px)';
        } else {
            nav.style.background = 'linear-gradient(135deg, #27ae60, #2ecc71)';
            nav.style.backdropFilter = 'none';
        }
    });

    // Add animation to service cards
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observe service cards for animation
    document.querySelectorAll('.service-card-j7p1, .seasonal-card-e3f6, .specialty-item-h5c8').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(card);
    });

    // Add hover effect to review cards
    document.querySelectorAll('.review-card-p8w5').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.02)';
            this.style.transition = 'transform 0.3s ease';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });

    // Add typing effect to hero title
    function typeWriter(element, text, speed = 100) {
        let i = 0;
        element.innerHTML = '';
        
        function type() {
            if (i < text.length) {
                element.innerHTML += text.charAt(i);
                i++;
                setTimeout(type, speed);
            }
        }
        type();
    }

    // Initialize typing effect when page loads
    window.addEventListener('load', function() {
        const heroTitle = document.querySelector('.hero-title-m2l5');
        const originalText = heroTitle.textContent;
        typeWriter(heroTitle, originalText, 80);
    });

    // Add parallax effect to hero section
    window.addEventListener('scroll', function() {
        const scrolled = window.pageYOffset;
        const hero = document.querySelector('.hero-section-d8n4');
        const rate = scrolled * -0.5;
        
        if (hero) {
            hero.style.transform = `translateY(${rate}px)`;
        }
    });

    // Add counter animation for business stats
    function animateCounter(element, target, duration = 2000) {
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

    // Mobile menu toggle functionality
    function createMobileMenu() {
        const nav = document.querySelector('.nav-wrapper-b7m3');
        const menu = document.querySelector('.nav-menu-r5t1');
        
        if (window.innerWidth <= 768) {
            if (!document.querySelector('.mobile-toggle-btn')) {
                const toggleBtn = document.createElement('button');
                toggleBtn.className = 'mobile-toggle-btn';
                toggleBtn.innerHTML = '☰';
                toggleBtn.style.cssText = `
                    background: none;
                    border: none;
                    color: white;
                    font-size: 1.5rem;
                    cursor: pointer;
                    display: block;
                `;
                
                toggleBtn.addEventListener('click', function() {
                    menu.style.display = menu.style.display === 'flex' ? 'none' : 'flex';
                    menu.style.position = 'absolute';
                    menu.style.top = '100%';
                    menu.style.left = '0';
                    menu.style.width = '100%';
                    menu.style.background = 'rgba(39, 174, 96, 0.95)';
                    menu.style.padding = '1rem';
                    menu.style.flexDirection = 'column';
                });
                
                nav.appendChild(toggleBtn);
            }
        }
    }

    // Initialize mobile menu on resize
    window.addEventListener('resize', createMobileMenu);
    window.addEventListener('load', createMobileMenu);

    // Add loading animation
    window.addEventListener('load', function() {
        document.body.style.opacity = '0';
        document.body.style.transition = 'opacity 0.5s ease';
        
        setTimeout(function() {
            document.body.style.opacity = '1';
        }, 100);
    });

    // Add seasonal greeting based on current date
    function addSeasonalGreeting() {
        const month = new Date().getMonth();
        const greetingElement = document.querySelector('.hero-subtitle-v8x1');
        let seasonalText = '';
        
        if (month >= 2 && month <= 4) {
            seasonalText = ' Celebrate spring with our fresh seasonal blooms!';
        } else if (month >= 5 && month <= 7) {
            seasonalText = ' Brighten your summer with vibrant floral arrangements!';
        } else if (month >= 8 && month <= 10) {
            seasonalText = ' Embrace autumn with our warm, cozy arrangements!';
        } else {
            seasonalText = ' Create winter magic with our elegant holiday flowers!';
        }
        
        if (greetingElement) {
            greetingElement.textContent += seasonalText;
        }
    }

    // Initialize seasonal greeting
    addSeasonalGreeting();

    // Add form validation for contact
    function validateContactForm() {
        // This would be implemented if there was an actual contact form
        // For now, we'll add a simple alert for the CTA button
        document.querySelector('.cta-button-h4c6').addEventListener('click', function(e) {
            if (this.getAttribute('href') === '#contact') {
                e.preventDefault();
                document.querySelector('#contact').scrollIntoView({
                    behavior: 'smooth'
                });
                
                // Add a subtle highlight effect to the contact section
                const contactSection = document.querySelector('#contact');
                contactSection.style.animation = 'pulse 2s ease-in-out';
                
                setTimeout(() => {
                    contactSection.style.animation = '';
                }, 2000);
            }
        });
    }

    // Add CSS animation for pulse effect
    const style = document.createElement('style');
    style.textContent = `
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.02); }
            100% { transform: scale(1); }
        }
    `;
    document.head.appendChild(style);

    // Initialize contact form validation
    validateContactForm();

    // Add accessibility improvements
    function improveAccessibility() {
        // Add skip link
        const skipLink = document.createElement('a');
        skipLink.href = '#main-content';
        skipLink.textContent = 'Skip to main content';
        skipLink.style.cssText = `
            position: absolute;
            top: -40px;
            left: 6px;
            background: #000;
            color: #fff;
            padding: 8px;
            text-decoration: none;
            z-index: 1000;
        `;
        skipLink.addEventListener('focus', function() {
            this.style.top = '6px';
        });
        skipLink.addEventListener('blur', function() {
            this.style.top = '-40px';
        });
        document.body.insertBefore(skipLink, document.body.firstChild);

        // Add main content ID
        document.querySelector('.hero-section-d8n4').id = 'main-content';

        // Add aria labels to navigation
        document.querySelector('.nav-menu-r5t1').setAttribute('aria-label', 'Main navigation');
        
        // Add alt text to images that might be missing it
        document.querySelectorAll('img').forEach(img => {
            if (!img.alt) {
                img.alt = 'Decorative flower arrangement';
            }
        });
    }

    // Initialize accessibility improvements
    improveAccessibility();
</script>
</body> 
</html>
