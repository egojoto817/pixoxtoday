<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PixoxToday - Professional Exterior Design Solutions</title>
    <meta name="description" content="PixoxToday specializes in innovative exterior design solutions for residential and commercial properties. Transform your outdoor spaces with our expert team of landscape architects and exterior specialists.">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .px7main-container {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
        }

        .px7header-nav {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .px7nav-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .px7logo-brand {
            font-size: 1.8rem;
            font-weight: bold;
            color: #ecf0f1;
            text-decoration: none;
        }

        .px7nav-menu {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .px7nav-item a {
            color: #ecf0f1;
            text-decoration: none;
            transition: color 0.3s;
            font-weight: 500;
        }

        .px7nav-item a:hover {
            color: #3498db;
        }

        .px7hero-section {
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://images.pexels.com/photos/106399/pexels-photo-106399.jpeg') center/cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-top: 70px;
        }

        .px7hero-content {
            max-width: 800px;
            padding: 2rem;
        }

        .px7hero-title {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .px7hero-subtitle {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .px7cta-button {
            background: #e74c3c;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 5px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: background 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .px7cta-button:hover {
            background: #c0392b;
        }

        .px9services-grid {
            padding: 80px 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .px9section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #2c3e50;
        }

        .px9grid-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .px9service-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .px9service-card:hover {
            transform: translateY(-5px);
        }

        .px9card-icon {
            width: 60px;
            height: 60px;
            background: #3498db;
            border-radius: 50%;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
        }

        .px11about-section {
            background: #f8f9fa;
            padding: 80px 2rem;
        }

        .px11about-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .px11about-text h2 {
            font-size: 2.2rem;
            margin-bottom: 1.5rem;
            color: #2c3e50;
        }

        .px11about-text p {
            margin-bottom: 1rem;
            font-size: 1.1rem;
            line-height: 1.8;
        }

        .px11about-image {
            border-radius: 10px;
            overflow: hidden;
        }

        .px11about-image img {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }

        .px13history-timeline {
            padding: 80px 2rem;
            max-width: 1000px;
            margin: 0 auto;
        }

        .px13timeline-item {
            display: flex;
            margin-bottom: 3rem;
            position: relative;
        }

        .px13timeline-year {
            background: #e74c3c;
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: bold;
            margin-right: 2rem;
            min-width: 80px;
            text-align: center;
        }

        .px13timeline-content {
            flex: 1;
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .px15reviews-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 80px 2rem;
            color: white;
        }

        .px15reviews-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .px15reviews-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .px15review-card {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            border-radius: 10px;
            backdrop-filter: blur(10px);
        }

        .px15stars {
            color: #f1c40f;
            margin-bottom: 1rem;
            font-size: 1.2rem;
        }

        .px15reviewer-info {
            margin-top: 1rem;
            font-weight: bold;
        }

        .px17process-section {
            padding: 80px 2rem;
            background: #ecf0f1;
        }

        .px17process-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .px17process-steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .px17step-card {
            text-align: center;
            background: white;
            padding: 2rem;
            border-radius: 10px;
            position: relative;
        }

        .px17step-number {
            background: #2ecc71;
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .px19footer-section {
            background: #2c3e50;
            color: #ecf0f1;
            padding: 60px 2rem 20px;
        }

        .px19footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 3rem;
        }

        .px19footer-column h3 {
            margin-bottom: 1rem;
            color: #3498db;
        }

        .px19footer-column p, .px19footer-column a {
            color: #bdc3c7;
            text-decoration: none;
            margin-bottom: 0.5rem;
            display: block;
        }

        .px19footer-column a:hover {
            color: #3498db;
        }

        .px19phone-link {
            color: #e74c3c !important;
            font-weight: bold;
        }

        .px19copyright {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #34495e;
        }

        .px21modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 2000;
        }

        .px21modal-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 2rem;
            border-radius: 10px;
            max-width: 800px;
            max-height: 80vh;
            overflow-y: auto;
            width: 90%;
        }

        .px21close-btn {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 2rem;
            cursor: pointer;
            color: #999;
        }

        .px21close-btn:hover {
            color: #333;
        }

        .px23specialty-section {
            padding: 80px 2rem;
            background: linear-gradient(45deg, #f39c12, #e67e22);
            color: white;
        }

        .px23specialty-container {
            max-width: 1200px;
            margin: 0 auto;
            text-align: center;
        }

        .px23specialty-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .px23specialty-item {
            background: rgba(255,255,255,0.1);
            padding: 1.5rem;
            border-radius: 8px;
            backdrop-filter: blur(5px);
        }

        .px25team-section {
            padding: 80px 2rem;
        }

        .px25team-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .px25team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .px25team-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
        }

        .px25team-image {
            height: 250px;
            background: #bdc3c7;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            color: white;
        }

        .px25team-info {
            padding: 1.5rem;
        }

        @media (max-width: 768px) {
            .px7nav-menu {
                display: none;
            }
            
            .px7hero-title {
                font-size: 2.5rem;
            }
            
            .px11about-container {
                grid-template-columns: 1fr;
            }
            
            .px13timeline-item {
                flex-direction: column;
            }
            
            .px13timeline-year {
                margin-right: 0;
                margin-bottom: 1rem;
                align-self: flex-start;
            }
        }
    </style>
</head>
<body>
    <div class="px7main-container">
        <!-- Navigation -->
        <header class="px7header-nav">
            <div class="px7nav-content">
                <a href="#" class="px7logo-brand">PixoxToday</a>
                <nav>
                    <ul class="px7nav-menu">
                        <li class="px7nav-item"><a href="#home">Home</a></li>
                        <li class="px7nav-item"><a href="#services">Services</a></li>
                        <li class="px7nav-item"><a href="#about">About</a></li>
                        <li class="px7nav-item"><a href="#history">History</a></li>
                        <li class="px7nav-item"><a href="#reviews">Reviews</a></li>
                        <li class="px7nav-item"><a href="#process">Process</a></li>
                        <li class="px7nav-item"><a href="#specialties">Specialties</a></li>
                        <li class="px7nav-item"><a href="#team">Team</a></li>
                        <li class="px7nav-item"><a href="#contact">Contact</a></li>
                    </ul>
                </nav>
            </div>
        </header>

        <!-- Hero Section -->
        <section id="home" class="px7hero-section">
            <div class="px7hero-content">
                <h1 class="px7hero-title">Transform Your Outdoor Spaces</h1>
                <p class="px7hero-subtitle">Professional exterior design solutions that bring your vision to life with innovative landscaping and architectural excellence</p>
                <a href="#contact" class="px7cta-button">Get Started Today</a>
            </div>
        </section>

        <!-- Services Section -->
        <section id="services" class="px9services-grid">
            <h2 class="px9section-title">Our Services</h2>
            <div class="px9grid-container">
                <div class="px9service-card">
                    <div class="px9card-icon">🏡</div>
                    <h3>Residential Landscaping</h3>
                    <p>Complete outdoor transformations for homes including garden design, hardscaping, and sustainable plant selections that enhance your property's natural beauty.</p>
                </div>
                <div class="px9service-card">
                    <div class="px9card-icon">🏢</div>
                    <h3>Commercial Exterior Design</h3>
                    <p>Professional outdoor spaces for businesses that create welcoming environments while maintaining functionality and aesthetic appeal for customers and employees.</p>
                </div>
                <div class="px9service-card">
                    <div class="px9card-icon">🌿</div>
                    <h3>Sustainable Gardens</h3>
                    <p>Eco-friendly landscape solutions featuring native plants, water-efficient irrigation systems, and organic gardening practices that benefit the environment.</p>
                </div>
                <div class="px9service-card">
                    <div class="px9card-icon">🪨</div>
                    <h3>Hardscape Installation</h3>
                    <p>Expert installation of patios, walkways, retaining walls, and outdoor structures using quality materials and proven construction techniques.</p>
                </div>
                <div class="px9service-card">
                    <div class="px9card-icon">💧</div>
                    <h3>Water Features</h3>
                    <p>Custom fountains, ponds, and irrigation systems designed to add tranquility and functionality to your outdoor environment.</p>
                </div>
                <div class="px9service-card">
                    <div class="px9card-icon">🌙</div>
                    <h3>Outdoor Lighting</h3>
                    <p>Strategic lighting design that enhances safety, security, and ambiance while highlighting your landscape's best features during evening hours.</p>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="px11about-section">
            <div class="px11about-container">
                <div class="px11about-text">
                    <h2>About PixoxToday</h2>
                    <p>PixoxToday has been transforming outdoor spaces for over two decades, combining artistic vision with practical expertise to create stunning exterior environments. Our team of certified landscape architects and design specialists work closely with each client to understand their unique needs and preferences.</p>
                    <p>We believe that every outdoor space has the potential to become a beautiful, functional extension of your living or working environment. From small residential gardens to large commercial developments, we approach each project with the same level of dedication and attention to detail.</p>
                    <p>Our commitment to sustainability and environmental responsibility guides our plant selections, material choices, and installation practices. We strive to create landscapes that not only look beautiful today but will thrive for years to come.</p>
                </div>
                <div class="px11about-image">
                    <img src="https://images.pexels.com/photos/1643383/pexels-photo-1643383.jpeg" alt="Beautiful landscaped garden">
                </div>
            </div>
        </section>

        <!-- History Section -->
        <section id="history" class="px13history-timeline">
            <h2 class="px9section-title">Our Journey</h2>
            <div class="px13timeline-item">
                <div class="px13timeline-year">2001</div>
                <div class="px13timeline-content">
                    <h3>Company Founded</h3>
                    <p>PixoxToday was established by landscape architect Maria Rodriguez with a vision to create sustainable and beautiful outdoor spaces. Starting with residential projects in the local community, we quickly gained recognition for our innovative designs.</p>
                </div>
            </div>
            <div class="px13timeline-item">
                <div class="px13timeline-year">2005</div>
                <div class="px13timeline-content">
                    <h3>First Major Commercial Project</h3>
                    <p>We completed our first large-scale commercial landscaping project for the downtown business district, establishing our reputation in the commercial sector and leading to numerous corporate partnerships.</p>
                </div>
            </div>
            <div class="px13timeline-item">
                <div class="px13timeline-year">2010</div>
                <div class="px13timeline-content">
                    <h3>Sustainability Initiative Launch</h3>
                    <p>Launched our comprehensive sustainability program, becoming one of the first landscape companies in the region to achieve green certification and implement water-conservation practices across all projects.</p>
                </div>
            </div>
            <div class="px13timeline-item">
                <div class="px13timeline-year">2015</div>
                <div class="px13timeline-content">
                    <h3>Regional Expansion</h3>
                    <p>Expanded operations to serve three additional states, opening satellite offices and building partnerships with local nurseries and suppliers to maintain our high standards across all locations.</p>
                </div>
            </div>
            <div class="px13timeline-item">
                <div class="px13timeline-year">2020</div>
                <div class="px13timeline-content">
                    <h3>Digital Innovation</h3>
                    <p>Introduced 3D design visualization technology and virtual consultation services, allowing clients to see their projects before installation and making our services more accessible during challenging times.</p>
                </div>
            </div>
        </section>

        <!-- Reviews Section -->
        <section id="reviews" class="px15reviews-section">
            <div class="px15reviews-container">
                <h2 class="px9section-title" style="color: white;">Client Reviews</h2>
                <div class="px15reviews-grid">
                    <div class="px15review-card">
                        <div class="px15stars">★★★★★</div>
                        <p>"The team at PixoxToday transformed our backyard into an amazing outdoor living space. Their attention to detail and creative vision exceeded our expectations. The project was completed on time and within budget."</p>
                        <div class="px15reviewer-info">- Sarah Johnson, Homeowner</div>
                    </div>
                    <div class="px15review-card">
                        <div class="px15stars">★★★★★</div>
                        <p>"Professional, reliable, and incredibly talented. They redesigned our office complex landscaping and the results are stunning. Our employees and visitors constantly compliment the beautiful outdoor spaces."</p>
                        <div class="px15reviewer-info">- Michael Chen, Property Manager</div>
                    </div>
                    <div class="px15review-card">
                        <div class="px15stars">★★★★★</div>
                        <p>"Working with PixoxToday was a pleasure from start to finish. They listened to our ideas, provided expert guidance, and delivered a landscape design that perfectly matches our home's architecture."</div>
                        <div class="px15reviewer-info">- Emily Rodriguez, Homeowner</div>
                    </div>
                    <div class="px15review-card">
                        <div class="px15stars">★★★★★</div>
                        <p>"The sustainable garden they created for us is not only beautiful but also environmentally responsible. We've seen a significant reduction in our water usage while maintaining a lush, vibrant landscape."</p>
                        <div class="px15reviewer-info">- David Thompson, Business Owner</div>
                    </div>
                    <div class="px15review-card">
                        <div class="px15stars">★★★★★</div>
                        <p>"Their expertise in hardscaping is exceptional. The patio and walkway installation was flawless, and the materials they recommended have held up beautifully through multiple seasons."</p>
                        <div class="px15reviewer-info">- Lisa Martinez, Homeowner</div>
                    </div>
                    <div class="px15review-card">
                        <div class="px15stars">★★★★★</div>
                        <p>"From the initial consultation to the final walkthrough, PixoxToday demonstrated professionalism and creativity. Our commercial property has never looked better, and maintenance is surprisingly easy."</p>
                        <div class="px15reviewer-info">- Robert Kim, Facility Director</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Process Section -->
        <section id="process" class="px17process-section">
            <div class="px17process-container">
                <h2 class="px9section-title">Our Design Process</h2>
                <div class="px17process-steps">
                    <div class="px17step-card">
                        <div class="px17step-number">1</div>
                        <h3>Initial Consultation</h3>
                        <p>We meet with you to discuss your vision, assess your space, and understand your specific needs and budget requirements.</p>
                    </div>
                    <div class="px17step-card">
                        <div class="px17step-number">2</div>
                        <h3>Site Analysis</h3>
                        <p>Our team conducts a thorough evaluation of your property, including soil conditions, drainage, sunlight patterns, and existing vegetation.</p>
                    </div>
                    <div class="px17step-card">
                        <div class="px17step-number">3</div>
                        <h3>Design Development</h3>
                        <p>We create detailed design plans and 3D visualizations, incorporating your feedback and our professional recommendations.</p>
                    </div>
                    <div class="px17step-card">
                        <div class="px17step-number">4</div>
                        <h3>Project Planning</h3>
                        <p>Once the design is approved, we develop a comprehensive project timeline, secure permits, and coordinate material deliveries.</p>
                    </div>
                    <div class="px17step-card">
                        <div class="px17step-number">5</div>
                        <h3>Installation</h3>
                        <p>Our skilled installation team brings your design to life, maintaining high quality standards and keeping you informed throughout the process.</p>
                    </div>
                    <div class="px17step-card">
                        <div class="px17step-number">6</div>
                        <h3>Final Walkthrough</h3>
                        <p>We conduct a comprehensive review of the completed project with you and provide maintenance guidelines to ensure long-term success.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Specialties Section -->
        <section id="specialties" class="px23specialty-section">
            <div class="px23specialty-container">
                <h2 class="px9section-title" style="color: white;">Our Specialties</h2>
                <div class="px23specialty-grid">
                    <div class="px23specialty-item">
                        <h3>Native Plant Gardens</h3>
                        <p>Expertise in selecting and arranging indigenous plants that thrive in local conditions</p>
                    </div>
                    <div class="px23specialty-item">
                        <h3>Xerophytic Landscapes</h3>
                        <p>Water-efficient designs featuring drought-resistant plants and smart irrigation systems</p>
                    </div>
                    <div class="px23specialty-item">
                        <h3>Therapeutic Gardens</h3>
                        <p>Healing environments designed for healthcare facilities and wellness centers</p>
                    </div>
                    <div class="px23specialty-item">
                        <h3>Rooftop Gardens</h3>
                        <p>Innovative solutions for urban spaces and green roof installations</p>
                    </div>
                    <div class="px23specialty-item">
                        <h3>Edible Landscapes</h3>
                        <p>Beautiful and productive gardens combining ornamental and food-producing plants</p>
                    </div>
                    <div class="px23specialty-item">
                        <h3>Storm Water Management</h3>
                        <p>Sustainable drainage solutions including rain gardens and bioswales</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Team Section -->
        <section id="team" class="px25team-section">
            <div class="px25team-container">
                <h2 class="px9section-title">Meet Our Team</h2>
                <div class="px25team-grid">
                    <div class="px25team-card">
                        <div class="px25team-image">👩‍💼</div>
                        <div class="px25team-info">
                            <h3>Maria Rodriguez</h3>
                            <p><strong>Founder & Lead Designer</strong></p>
                            <p>Licensed landscape architect with over 25 years of experience in sustainable design and project management.</p>
                        </div>
                    </div>
                    <div class="px25team-card">
                        <div class="px25team-image">👨‍🔧</div>
                        <div class="px25team-info">
                            <h3>James Wilson</h3>
                            <p><strong>Installation Manager</strong></p>
                            <p>Expert in hardscape construction and irrigation systems with certifications in sustainable landscaping practices.</p>
                        </div>
                    </div>
                    <div class="px25team-card">
                        <div class="px25team-image">👩‍🌾</div>
                        <div class="px25team-info">
                            <h3>Amanda Foster</h3>
                            <p><strong>Plant Specialist</strong></p>
                            <p>Horticulturist specializing in native plants and sustainable gardening with a master's degree in botany.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer id="contact" class="px19footer-section">
            <div class="px19footer-container">
                <div class="px19footer-column">
                    <h3>Contact Information</h3>
                    <p>📍 4892 Greenwood Avenue<br>Springfield, IL 62701</p>
                    <a href="tel:+12175559847" class="px19phone-link">📞 (217) 555-9847</a>
                    <a href="mailto:info@pixoxtoday.com">✉️ info@pixoxtoday.com</a>
                </div>
                <div class="px19footer-column">
                    <h3>Business Hours</h3>
                    <p>Monday - Friday: 8:00 AM - 6:00 PM</p>
                    <p>Saturday: 9:00 AM - 4:00 PM</p>
                    <p>Sunday: By Appointment</p>
                    <p>Emergency Services Available</p>
                </div>
                <div class="px19footer-column">
                    <h3>Service Areas</h3>
                    <p>Springfield Metropolitan Area</p>
                    <p>Sangamon County</p>
                    <p>Menard County</p>
                    <p>Logan County</p>
                </div>
                <div class="px19footer-column">
                    <h3>Legal</h3>
                    <a href="#" onclick="openModal('privacy')">Privacy Policy</a>
                    <a href="#" onclick="openModal('terms')">Terms of Service</a>
                    <p>Licensed & Insured</p>
                    <p>License #IL-2024-7839</p>
                </div>
            </div>
            <div class="px19copyright">
                <p>© 2024 PixoxToday. All rights reserved. Professional exterior design services.</p>
            </div>
        </footer>

        <!-- Privacy Policy Modal -->
        <div id="privacyModal" class="px21modal-overlay">
            <div class="px21modal-content">
                <span class="px21close-btn" onclick="closeModal('privacy')">×</span>
                <h2>Privacy Policy</h2>
                <p><strong>Effective Date:</strong> January 1, 2024</p>
                
                <h3>Information We Collect</h3>
                <p>PixoxToday collects information you provide when requesting our services, including name, contact information, property details, and project preferences. We may also collect information about your website usage through cookies and analytics tools.</p>
            <h3>How We Use Your Information</h3>
            <p>We use your information to provide exterior design services, communicate about your project, schedule consultations, and improve our services. We may also use your information to send you relevant updates about our services with your consent.</p>

            <h3>Information Sharing</h3>
            <p>We do not sell or rent your personal information to third parties. We may share information with trusted service providers who assist in our operations, such as scheduling software providers or payment processors, under strict confidentiality agreements.</p>

            <h3>Data Security</h3>
            <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. However, no internet transmission is completely secure.</p>

            <h3>Your Rights</h3>
            <p>You have the right to access, update, or delete your personal information. You may also opt out of marketing communications at any time by contacting us directly.</p>

            <h3>Contact Us</h3>
            <p>If you have questions about this Privacy Policy, please contact us at info@pixoxtoday.com or (217) 555-9847.</p>
        </div>
    </div>

    <!-- Terms of Service Modal -->
    <div id="termsModal" class="px21modal-overlay">
        <div class="px21modal-content">
            <span class="px21close-btn" onclick="closeModal('terms')">×</span>
            <h2>Terms of Service</h2>
            <p><strong>Effective Date:</strong> January 1, 2024</p>

            <h3>Service Agreement</h3>
            <p>By engaging PixoxToday for exterior design services, you agree to these terms. Our services include consultation, design, installation, and maintenance as specified in individual project contracts.</p>

            <h3>Project Scope and Changes</h3>
            <p>Project scope will be clearly defined in written contracts. Any changes to the original scope must be approved in writing and may result in additional charges. We reserve the right to refuse projects that are not feasible or safe.</p>

            <h3>Payment Terms</h3>
            <p>Payment schedules will be outlined in individual contracts. Generally, we require a deposit to begin work, with progress payments due at specified milestones. Final payment is due upon project completion and your approval.</p>

            <h3>Warranties and Guarantees</h3>
            <p>We provide warranties on our workmanship and guarantee plant materials for specified periods as outlined in individual contracts. Warranties do not cover damage from weather, pests, or improper maintenance.</p>

            <h3>Liability Limitations</h3>
            <p>Our liability is limited to the value of services provided. We maintain appropriate insurance coverage and are licensed professionals. Clients are responsible for maintaining installed landscapes according to our guidelines.</p>

            <h3>Cancellation Policy</h3>
            <p>Projects may be cancelled with written notice. Cancellation fees may apply based on work completed and materials ordered. Deposits may be non-refundable depending on project stage.</p>

            <h3>Dispute Resolution</h3>
            <p>Any disputes will be resolved through mediation or arbitration in Springfield, Illinois. These terms are governed by Illinois state law.</p>

            <h3>Contact Information</h3>
            <p>For questions about these terms, contact us at info@pixoxtoday.com or (217) 555-9847.</p>
        </div>
    </div>
</div>

<script>
    // Modal functionality
    function openModal(type) {
        if (type === 'privacy') {
            document.getElementById('privacyModal').style.display = 'block';
        } else if (type === 'terms') {
            document.getElementById('termsModal').style.display = 'block';
        }
    }

    function closeModal(type) {
        if (type === 'privacy') {
            document.getElementById('privacyModal').style.display = 'none';
        } else if (type === 'terms') {
            document.getElementById('termsModal').style.display = 'none';
        }
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        const privacyModal = document.getElementById('privacyModal');
        const termsModal = document.getElementById('termsModal');
        
        if (event.target === privacyModal) {
            privacyModal.style.display = 'none';
        }
        if (event.target === termsModal) {
            termsModal.style.display = 'none';
        }
    }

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

    // Add scroll effect to navigation
    window.addEventListener('scroll', function() {
        const nav = document.querySelector('.px7header-nav');
        if (window.scrollY > 100) {
            nav.style.background = 'linear-gradient(135deg, #1a252f, #2c3e50)';
        } else {
            nav.style.background = 'linear-gradient(135deg, #2c3e50, #34495e)';
        }
    });

    // Add animation to service cards on scroll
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

    // Observe service cards
    document.querySelectorAll('.px9service-card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(card);
    });

    // Observe timeline items
    document.querySelectorAll('.px13timeline-item').forEach(item => {
        item.style.opacity = '0';
        item.style.transform = 'translateX(-20px)';
        item.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(item);
    });

    // Observe review cards
    document.querySelectorAll('.px15review-card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(card);
    });

    // Add hover effects to team cards
    document.querySelectorAll('.px25team-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px) scale(1.02)';
            this.style.transition = 'transform 0.3s ease';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });

    // Add click tracking for phone number
    document.querySelector('.px19phone-link').addEventListener('click', function() {
        // Track phone click for analytics if needed
        console.log('Phone number clicked');
    });

    // Form validation and interaction enhancements
    document.addEventListener('DOMContentLoaded', function() {
        // Add loading animation to CTA button
        const ctaButton = document.querySelector('.px7cta-button');
        ctaButton.addEventListener('click', function(e) {
            if (this.getAttribute('href') === '#contact') {
                e.preventDefault();
                document.querySelector('#contact').scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });

        // Add dynamic year to copyright
        const currentYear = new Date().getFullYear();
        const copyrightText = document.querySelector('.px19copyright p');
        copyrightText.innerHTML = copyrightText.innerHTML.replace('2024', currentYear);

        // Add keyboard navigation for modals
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal('privacy');
                closeModal('terms');
            }
        });
    });

    // Add parallax effect to hero section
    window.addEventListener('scroll', function() {
        const scrolled = window.pageYOffset;
        const hero = document.querySelector('.px7hero-section');
        const rate = scrolled * -0.5;
        hero.style.backgroundPosition = `center ${rate}px`;
    });

    // Add counter animation for statistics (if needed)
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

    // Add mobile menu toggle functionality
    function createMobileMenu() {
        const nav = document.querySelector('.px7nav-content');
        const menuToggle = document.createElement('button');
        menuToggle.innerHTML = '☰';
        menuToggle.className = 'px7mobile-toggle';
        menuToggle.style.cssText = `
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            @media (max-width: 768px) {
                display: block;
            }
        `;
        
        nav.appendChild(menuToggle);
        
        menuToggle.addEventListener('click', function() {
            const menu = document.querySelector('.px7nav-menu');
            menu.style.display = menu.style.display === 'flex' ? 'none' : 'flex';
        });
    }

    // Initialize mobile menu
    if (window.innerWidth <= 768) {
        createMobileMenu();
    }

    // Handle window resize
    window.addEventListener('resize', function() {
        const menu = document.querySelector('.px7nav-menu');
        if (window.innerWidth > 768) {
            menu.style.display = 'flex';
        } else {
            menu.style.display = 'none';
        }
    });
</script>
</body>
</html>
