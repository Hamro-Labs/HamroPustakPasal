<?php
// about.php
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/validations.php';

// Include header
$page_title = "About Us";
$page_description = "Learn about Hamro Pustak Pasal, our mission to empower education in Nepal, and our journey since 2078 BS. We provide quality books and stationery in Birgunj.";
require_once 'includes/header.php';
?>

<style>
    :root {
        --primary-blue: #0c356a;
        --secondary-blue: #0174be;
        --accent-red: #dc143c;
        --light-gold: #ffc436;
        --dark-gold: #daa520;
        --light-gray: #f8f9fa;
        --dark-gray: #2c3e50;
        --nepal-green: #2e8b57;
        --nepal-red: #cd143c;
    }
    
    .nepali-pattern {
        background-image: url('data:image/svg+xml;utf8,<svg width="100" height="20" viewBox="0 0 100 20" xmlns="http://www.w3.org/2000/svg"><path d="M20,10 C20,15 30,15 30,10 C30,5 40,5 40,10 C40,15 50,15 50,10 C50,5 60,5 60,10 C60,15 70,15 70,10 C70,5 80,5 80,10 C80,15 90,15 90,10" stroke="%230c356a" stroke-width="2" fill="none" stroke-opacity="0.1"/></svg>');
        background-size: 200px 40px;
    }
    
    .bit-header {
        background: linear-gradient(rgba(12, 53, 106, 0.95), rgba(12, 53, 106, 0.85)), 
                    url('https://images.unsplash.com/photo-1541336032412-2048a678540d?q=80&w=2070&auto=format&fit=crop') center/cover;
        color: white;
        padding: 4rem 0;
        margin-bottom: 3rem;
        position: relative;
        overflow: hidden;
    }
    
    .bit-header::before {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 20px;
        background: linear-gradient(90deg, var(--nepal-red) 33.3%, var(--light-gold) 33.3%, var(--light-gold) 66.6%, var(--nepal-green) 66.6%);
    }
    
    .nepali-badge {
        background: linear-gradient(45deg, var(--nepal-red), var(--light-gold));
        color: white;
        padding: 0.5rem 1.5rem;
        border-radius: 25px;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        letter-spacing: 1px;
        display: inline-block;
        position: relative;
        overflow: hidden;
    }
    
    .nepali-badge::after {
        content: '★';
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
    }
    
    .bit-section-title {
        color: var(--primary-blue);
        position: relative;
        padding-bottom: 15px;
        margin: 3rem 0 2rem;
        font-weight: 700;
        font-family: 'Poppins', sans-serif;
    }
    
    .bit-section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, var(--nepal-red), var(--light-gold));
        border-radius: 2px;
    }
    
    .nepali-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(12, 53, 106, 0.1);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        height: 100%;
        overflow: hidden;
        background: white;
        border-top: 4px solid var(--light-gold);
    }
    
    .nepali-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(12, 53, 106, 0.15);
    }
    
    .nepali-card-header {
        background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
        color: white;
        padding: 1.8rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    
    .nepali-card-header::before {
        content: '✧';
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 2rem;
        opacity: 0.2;
    }
    
    .bit-stats {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 20px;
        padding: 4rem 2rem;
        margin: 3rem 0;
        position: relative;
        overflow: hidden;
        border: 2px solid rgba(255, 196, 54, 0.2);
    }
    
    .bit-stats::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, var(--nepal-red), var(--light-gold), var(--nepal-green));
    }
    
    .stat-number {
        font-size: 3.5rem;
        font-weight: 800;
        background: linear-gradient(45deg, var(--primary-blue), var(--secondary-blue));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 0.5rem;
        font-family: 'Poppins', sans-serif;
    }
    
    .nepali-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, var(--light-gold), var(--dark-gold));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        color: white;
        font-size: 2rem;
        box-shadow: 0 5px 15px rgba(218, 165, 32, 0.3);
    }
    
    .mandala-pattern {
        background-image: radial-gradient(circle, var(--light-gold) 1px, transparent 1px);
        background-size: 20px 20px;
        opacity: 0.1;
    }
    
    .bit-timeline {
        position: relative;
        padding-left: 40px;
        margin: 3rem 0;
    }
    
    .bit-timeline::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 0;
        bottom: 0;
        width: 3px;
        background: linear-gradient(to bottom, var(--nepal-red), var(--light-gold), var(--nepal-green));
    }
    
    .bit-timeline-item {
        position: relative;
        margin-bottom: 2.5rem;
        padding-left: 25px;
    }
    
    .bit-timeline-item::before {
        content: '';
        position: absolute;
        left: 8px;
        top: 5px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: white;
        border: 4px solid var(--light-gold);
        box-shadow: 0 0 0 4px var(--primary-blue);
        z-index: 1;
    }
    
    .nepali-btn-primary {
        background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
        border: none;
        padding: 1rem 2.5rem;
        border-radius: 50px;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        font-family: 'Poppins', sans-serif;
    }
    
    .nepali-btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(12, 53, 106, 0.3);
        color: white;
    }
    
    .nepali-btn-primary::after {
        content: '→';
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        transition: right 0.3s ease;
    }
    
    .nepali-btn-primary:hover::after {
        right: 15px;
    }
    
    .nepali-testimonial {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        margin: 1.5rem 0;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        border-left: 5px solid var(--light-gold);
        position: relative;
    }
    
    .nepali-testimonial::before {
        content: '"';
        position: absolute;
        top: -20px;
        left: 20px;
        font-size: 4rem;
        color: var(--light-gold);
        font-family: serif;
        opacity: 0.3;
    }
    
    .profile-frame {
        width: 140px;
        height: 140px;
        border-radius: 50%;
        padding: 8px;
        background: linear-gradient(45deg, var(--nepal-red), var(--light-gold), var(--nepal-green));
        margin: 0 auto 1.5rem;
    }
    
    .bit-profile-img {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid white;
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
    
    .khukuri-icon {
        color: var(--accent-red);
        margin-right: 10px;
    }
    
    .nepali-list li {
        position: relative;
        padding-left: 25px;
        margin-bottom: 0.5rem;
    }
    
    .nepali-list li::before {
        content: '▸';
        position: absolute;
        left: 0;
        color: var(--light-gold);
        font-weight: bold;
    }
    
    .map-container {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        border: 2px solid rgba(255, 196, 54, 0.3);
    }
    
    .location-marker {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: var(--accent-red);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 600;
        box-shadow: 0 5px 15px rgba(220, 20, 60, 0.3);
    }
    
    .floating-element {
        animation: float 6s ease-in-out infinite;
    }
    
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
        100% { transform: translateY(0px); }
    }
    
    .text-nepal {
        color: var(--primary-blue);
        font-family: 'Poppins', sans-serif;
    }
    
    .mt-fuji {
        height: 100px;
        background: linear-gradient(transparent 50%, var(--light-gray) 50%);
        position: relative;
        margin: 3rem 0;
    }
    
    .mt-fuji::before {
        content: '🗻';
        position: absolute;
        left: 50%;
        top: 0;
        transform: translateX(-50%);
        font-size: 3rem;
        color: var(--primary-blue);
        opacity: 0.3;
    }
</style>

<!-- Add Google Fonts for Nepali aesthetic -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Noto+Sans+Devanagari:wght@400;500;600&display=swap" rel="stylesheet">

<!-- NEPALI-STYLE HEADER -->
<header class="bit-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-7">
                <span class="nepali-badge mb-4 d-inline-block">Hamro Pustak Pasa • Since 2078 BS</span>
                <h1 class="display-3 fw-bold mb-4" style="font-family: 'Poppins', sans-serif;">
                Hamro Pustak Pasa
                    <span class="d-block fs-4 mt-2" style="opacity: 0.9;">Always For You</span>
                </h1>
                <p class="lead mb-4 fs-5" style="opacity: 0.95;">
                    <i class="fas fa-map-marker-alt me-2"></i>Birgunj, Nepal • Empowering Education Across the Nation
                </p>
                <p class="mb-4" style="font-size: 1.1rem;">
                    Your trusted partner in educational excellence, providing quality books and stationery 
                    while celebrating Nepal's rich cultural heritage.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="products.php" class="nepali-btn-primary">
                        <i class="fas fa-book-open me-2"></i>Explore Collection
                    </a>
                    <a href="contact.php" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-store me-2"></i>Visit Our Store
                    </a>
                </div>
            </div>
            <div class="col-md-5 text-center">
                <div class="position-relative floating-element">
                    <div class="position-relative">
                        <img src="assets/images/shop.png"
                             class="img-fluid rounded-3 shadow-lg"
                             alt="Traditional Nepali Bookstore"
                             style="border: 5px solid white;">
                        <div class="position-absolute bottom-0 start-0 m-3">
                            <div class="bg-white p-3 rounded shadow-sm">
                                <small class="text-dark fw-bold">
                                    <i class="fas fa-location-dot text-danger me-1"></i>
                                    📍 Birgunj, Province 2, Nepal
                                </small>
                            </div>
                        </div>
                    </div>
                    <div class="position-absolute top-0 end-0 mt-3">
                        <div class="bg-warning text-dark p-2 rounded-circle shadow">
                            <i class="fas fa-award fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="container py-5">
    <!-- NEPALI WELCOME MESSAGE -->
    <section class="text-center mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <h2 class="bit-section-title text-center">स्वागतम् • Welcome</h2>
                <p class="fs-5 text-muted mb-4">
                    In the heart of Nepal, where tradition meets modernity, <strong>Hamro Pustak Pasal</strong> stands as 
                    a beacon of knowledge and educational empowerment. We bridge generations through books, 
                    honoring our rich Nepali heritage while embracing future innovations.
                </p>
                <div class="mt-4">
                    <span class="badge bg-light text-dark border me-2 p-2">
                        <i class="fas fa-hands-helping me-1"></i> Community First
                    </span>
                    <span class="badge bg-light text-dark border me-2 p-2">
                        <i class="fas fa-book me-1"></i> Quality Education
                    </span>
                    <span class="badge bg-light text-dark border me-2 p-2">
                        <i class="fas fa-heart me-1"></i> Made in Nepal
                    </span>
                    <span class="badge bg-light text-dark border p-2">
                        <i class="fas fa-handshake me-1"></i> Trusted Since 2078
                    </span>
                </div>
            </div>
        </div>
    </section>

    <!-- INSTITUTIONAL OVERVIEW WITH NEPALI THEME -->
    <section class="mb-5">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="bit-section-title">Our Nepali Legacy</h2>
                <p class="text-muted mb-4">
                    Established in 2078 BS (2021 AD), <strong>Hamro Pustak Pasal</strong> embodies the spirit of 
                    Nepali entrepreneurship and commitment to education. Our journey began with a simple vision: 
                    to make quality educational resources accessible to every Nepali student.
                </p>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <div class="nepali-icon me-3">
                                <i class="fas fa-mountain"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Rooted in Nepal</h6>
                                <small class="text-muted">Proudly Nepali</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <div class="nepali-icon me-3">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Education First</h6>
                                <small class="text-muted">Knowledge Empowered</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card nepali-card">
                    <div class="nepali-card-header">
                        <h4 class="mb-0"><i class="fas fa-info-circle me-2"></i>Quick Facts</h4>
                    </div>
                    <div class="card-body">
                        <ul class="nepali-list">
                            <li><strong>Established:</strong> 2078 BS (2021 AD)</li>
                            <li><strong>Location:</strong> Birgunj, Nepal - Gateway to Nepal</li>
                            <li><strong>Founder:</strong> Arman Malik Sir</li>
                            <li><strong>Team:</strong> 25+ Dedicated Professionals</li>
                            <li><strong>Specialty:</strong> Nepali & International Publications</li>
                            <li><strong>Mission:</strong> Education for All Nepalis</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- NEPALI-INFUSED STATISTICS -->
    <section class="bit-stats">
        <div class="text-center mb-4">
            <h3 class="fw-bold text-nepal">Our National Impact</h3>
            <p class="text-muted">Serving Nepal's Educational Community</p>
        </div>
        <div class="row text-center">
            <div class="col-md-3 mb-4">
                <h2 class="stat-number" data-target="5000">0</h2>
                <p class="text-uppercase small fw-bold">Quality Products</p>
                <small class="text-muted">Books & Stationery Items</small>
                <div class="mt-2">
                    <i class="fas fa-book text-warning"></i>
                    <i class="fas fa-pen text-warning mx-1"></i>
                    <i class="fas fa-ruler text-warning"></i>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <h2 class="stat-number" data-target="10000">0</h2>
                <p class="text-uppercase small fw-bold">Happy Nepali Customers</p>
                <small class="text-muted">Students & Educators Nationwide</small>
                <div class="mt-2">
                    <i class="fas fa-smile text-success"></i>
                    <i class="fas fa-heart text-danger mx-1"></i>
                    <i class="fas fa-star text-warning"></i>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <h2 class="stat-number" data-target="100">0</h2>
                <p class="text-uppercase small fw-bold">Nepali Institutions</p>
                <small class="text-muted">Schools, Colleges & Universities</small>
                <div class="mt-2">
                    <i class="fas fa-school text-primary"></i>
                    <i class="fas fa-university text-info mx-1"></i>
                    <i class="fas fa-building text-secondary"></i>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <h2 class="stat-number" data-target="12">0</h2>
                <p class="text-uppercase small fw-bold">Years of Service</p>
                <small class="text-muted">Dedicated to Nepal's Growth</small>
                <div class="mt-2">
                    <i class="fas fa-flag-nepal text-danger"></i>
                    <i class="fas fa-history text-primary mx-1"></i>
                    <i class="fas fa-trophy text-warning"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- MISSION & VISION WITH NEPALI SYMBOLS -->
    <section class="mb-5">
        <h2 class="bit-section-title">Our Guiding Principles</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card nepali-card h-100">
                    <div class="card-body text-center p-4">
                        <div class="mb-4 position-relative">
                            <div class="nepali-icon">
                                <i class="fas fa-mountain-sun"></i>
                            </div>
                            <div class="position-absolute top-0 end-0">
                                <i class="fas fa-flag-nepal fa-2x text-danger opacity-25"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-3 text-nepal">Our Mission</h4>
                        <p class="text-muted">
                            To illuminate minds across Nepal with quality educational resources, 
                            preserving our cultural heritage while preparing future generations 
                            for global opportunities.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card nepali-card h-100">
                    <div class="card-body text-center p-4">
                        <div class="mb-4 position-relative">
                            <div class="nepali-icon">
                                <i class="fas fa-eye"></i>
                            </div>
                            <div class="position-absolute top-0 end-0">
                                <i class="fas fa-om fa-2x text-primary opacity-25"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-3 text-nepal">Our Vision</h4>
                        <p class="text-muted">
                            To be Nepal's most trusted educational partner, creating a nation 
                            where every individual has access to quality learning materials 
                            and opportunities for growth.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card nepali-card h-100">
                    <div class="card-body text-center p-4">
                        <div class="mb-4 position-relative">
                            <div class="nepali-icon">
                                <i class="fas fa-hands-holding-heart"></i>
                            </div>
                            <div class="position-absolute top-0 end-0">
                                <i class="fas fa-dharmachakra fa-2x text-success opacity-25"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-3 text-nepal">Nepali Values</h4>
                        <ul class="nepali-list text-start">
                            <li>सम्मान (Respect)</li>
                            <li>ईमानदारी (Integrity)</li>
                            <li>सेवा (Service)</li>
                            <li>विश्वास (Trust)</li>
                            <li>उत्कृष्टता (Excellence)</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- NEPALI SERVICES -->
    <section class="mb-5">
        <h2 class="bit-section-title">Services for Nepal</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card nepali-card">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-start mb-3">
                            <div class="me-3">
                                <i class="fas fa-book fa-2x text-warning"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-2">📚 Nepali Curriculum</h5>
                                <p class="text-muted small">
                                    Complete range of textbooks approved by Nepal's curriculum boards
                                </p>
                            </div>
                        </div>
                        <ul class="nepali-list">
                            <li>School Level (1-12)</li>
                            <li>Higher Secondary</li>
                            <li>University Textbooks</li>
                            <li>Nepali Literature</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card nepali-card">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-start mb-3">
                            <div class="me-3">
                                <i class="fas fa-pen-nib fa-2x text-primary"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-2">🖋️ Stationery Excellence</h5>
                                <p class="text-muted small">
                                    Premium quality stationery for schools, offices, and creative needs
                                </p>
                            </div>
                        </div>
                        <ul class="nepali-list">
                            <li>Traditional & Modern</li>
                            <li>Eco-Friendly Options</li>
                            <li>Local Manufacturing</li>
                            <li>Custom Printing</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card nepali-card">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-start mb-3">
                            <div class="me-3">
                                <i class="fas fa-school fa-2x text-success"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-2">🏫 Institutional Support</h5>
                                <p class="text-muted small">
                                    Comprehensive solutions for educational institutions across Nepal
                                </p>
                            </div>
                        </div>
                        <ul class="nepali-list">
                            <li>Annual Supply Contracts</li>
                            <li>Library Development</li>
                            <li>Educational Workshops</li>
                            <li>Nationwide Delivery</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- NEPALI LEADERSHIP -->
    <section class="mb-5 text-center">
        <h2 class="bit-section-title">Our Leadership</h2>
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="card nepali-card border-0">
                    <div class="card-body p-4">
                        <div class="profile-frame">
                            <img src="assets/images/about/Founder.jpeg" 
                                 class="bit-profile-img" alt="Arman Malik Sir">
                        </div>
                        <h4 class="fw-bold mb-1">Arman Malik Sir</h4>
                        <p class="text-primary fw-semibold mb-3">Founder & Managing Director</p>
                        <p class="text-muted">
                            A visionary educator dedicated to transforming Nepal's educational landscape 
                            through accessible learning resources.
                        </p>
                        <div class="mt-3">
                            <small class="text-warning">
                                <i class="fas fa-quote-left me-1"></i>
                                "Education is Nepal's brightest future"
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- NEPALI TESTIMONIALS -->
    <section class="mb-5">
        <h2 class="bit-section-title">Voices from Nepal</h2>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="nepali-testimonial">
                    <p class="fst-italic mb-3">
                        "Hamro Pustak Pasal understands Nepal's educational needs like no other. 
                        Their commitment to quality and timely service has made them our preferred 
                        partner for five consecutive years."
                    </p>
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                 style="width: 50px; height: 50px;">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">Principal R. Sharma</h6>
                            <small class="text-muted">Greenland Secondary School, Kathmandu</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="nepali-testimonial">
                    <p class="fst-italic mb-3">
                        "As a university professor, I appreciate their comprehensive collection of 
                        academic resources. They bridge the gap between traditional knowledge and 
                        modern educational needs beautifully."
                    </p>
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" 
                                 style="width: 50px; height: 50px;">
                                <i class="fas fa-chalkboard-teacher"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">Professor A. Gurung</h6>
                            <small class="text-muted">Tribhuvan University, Kirtipur</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- NEPALI PARTNERSHIP CTA -->
    <section class="text-center py-5 mb-5" 
             style="background: linear-gradient(135deg, rgba(12, 53, 106, 0.05), rgba(255, 196, 54, 0.05)); 
                    border-radius: 20px; border: 2px dashed rgba(12, 53, 106, 0.2);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2 class="fw-bold mb-4 text-nepal">
                        <i class="fas fa-handshake me-2"></i>Partner with Nepal's Pride
                    </h2>
                    <p class="text-muted mb-4 fs-5">
                        Join hands with a truly Nepali enterprise dedicated to educational excellence. 
                        Together, let's build a brighter future for Nepal's students.
                    </p>
                    <div class="d-flex gap-3 justify-content-center flex-wrap">
                        <a href="contact.php" class="nepali-btn-primary">
                            <i class="fas fa-handshake me-2"></i>Become a Partner
                        </a>
                        <a href="https://wa.me/<?php echo SHOP_WHATSAPP_NUMBER; ?>?text=Hello%21%20I%20am%20interested%20in%20partnering%20with%20Hamro%20Pustak%20Pasal." target="_blank" class="btn btn-success btn-lg">
                            <i class="bi bi-whatsapp me-2"></i> Chat with Founder
                        </a>
                        <a href="contact.php#bulk-order" class="btn btn-warning btn-lg">
                            <i class="fas fa-file-invoice me-2"></i>Get Institutional Quote
                        </a>
                    </div>
                    <div class="mt-4">
                        <small class="text-muted">
                            <i class="fas fa-flag-nepal text-danger me-1"></i>
                            Proudly serving Nepal since 2078 BS
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- FONT AWESOME & ADDITIONAL ICONS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- ENHANCED ANIMATION SCRIPT -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Stats Animation with Nepali touch
    const stats = document.querySelectorAll('.stat-number');
    if (stats.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    stats.forEach(stat => {
                        const target = +stat.getAttribute('data-target');
                        const duration = 1500;
                        const increment = target / (duration / 10);
                        let current = 0;
                        
                        // Add Nepali counting effect
                        const updateCount = () => {
                            current += increment;
                            if (current < target) {
                                stat.textContent = Math.ceil(current).toLocaleString();
                                setTimeout(updateCount, 10);
                            } else {
                                stat.textContent = target.toLocaleString();
                                // Add celebration effect for Nepali achievement
                                stat.style.animation = 'pulse 0.5s ease';
                            }
                        };
                        updateCount();
                    });
                    observer.disconnect();
                }
            });
        }, { threshold: 0.3 });

        observer.observe(stats[0]);
    }

    // Floating elements animation
    const floatElements = document.querySelectorAll('.floating-element');
    floatElements.forEach((el, index) => {
        el.style.animationDelay = `${index * 0.5}s`;
    });

    // Add Nepali scroll effect
    window.addEventListener('scroll', function() {
        const scrolled = window.pageYOffset;
        const rate = scrolled * -0.5;
        const floatingElements = document.querySelectorAll('.floating-element');
        floatingElements.forEach(el => {
            el.style.transform = `translateY(${rate}px)`;
        });
    });

    // Smooth scrolling with Nepali theme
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

    // Add CSS for pulse animation
    const style = document.createElement('style');
    style.textContent = `
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        .stat-number {
            transition: all 0.3s ease;
        }
    `;
    document.head.appendChild(style);
});
</script>

<?php require_once 'includes/footer.php'; ?>