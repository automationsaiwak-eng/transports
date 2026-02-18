<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section text-white d-flex align-items-center">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h6 class="text-uppercase text-warning fw-bold mb-3 ls-2">Professional Logistics Solutions</h6>
                <h1 class="display-3 fw-bold mb-4">Reliable & Faster <span class="text-warning">Transport</span> Services</h1>
                <p class="lead mb-5 opacity-75">Streamline your supply chain with our state-of-the-art ERP system. We connect transporters and drivers to deliver excellence across every mile.</p>
                <div class="d-flex gap-3">
                    <a href="/login.php" class="btn btn-primary btn-lg px-4 py-3 rounded-pill fw-bold">Get Started</a>
                    <a href="/services.php" class="btn btn-outline-light btn-lg px-4 py-3 rounded-pill fw-bold">Our Services</a>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block">
                <div class="hero-image-wrapper p-4 bg-white-5 rounded-4 backdrop-blur">
                    <img src="/assets/images/hero-truck.png" alt="Transport Truck" class="img-fluid floating-animation">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Bar -->
<section class="py-5 bg-white shadow-sm position-relative mt-minus-50 rounded-4 mx-2 mx-md-5">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <h2 class="fw-bold text-primary counter">1500+</h2>
                <p class="text-muted mb-0">Satisfied Clients</p>
            </div>
            <div class="col-md-3">
                <h2 class="fw-bold text-primary counter">800+</h2>
                <p class="text-muted mb-0">Active Vehicles</p>
            </div>
            <div class="col-md-3">
                <h2 class="fw-bold text-primary counter">50+</h2>
                <p class="text-muted mb-0">Partner Cities</p>
            </div>
            <div class="col-md-3">
                <h2 class="fw-bold text-primary counter">24/7</h2>
                <p class="text-muted mb-0">Support Available</p>
            </div>
        </div>
    </div>
</section>

<!-- About Preview -->
<section class="py-5 mt-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <img src="/assets/images/transport-intro.jpg" alt="Logistics" class="img-fluid rounded-4 shadow mb-4 mb-md-0">
            </div>
            <div class="col-md-6 ps-md-5">
                <h6 class="text-primary text-uppercase fw-bold">About Transports ERP</h6>
                <h2 class="fw-bold mb-4">The Next Generation of <br>Transport Management</h2>
                <p class="text-muted mb-4">We provide a comprehensive platform that bridges the gap between transporters and their customers. Our ERP system ensures every load is tracked, every driver is managed, and every transaction is accounted for with 100% transparency.</p>
                <ul class="list-unstyled mb-5">
                    <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i> Real-time Fleet Tracking</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i> Role-based Access Control</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i> Secure Financial Ledger</li>
                </ul>
                <a href="/about.php" class="btn btn-outline-primary px-4 fw-bold">Read More About Us</a>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 bg-primary text-white text-center">
    <div class="container">
        <h2 class="fw-bold mb-4">Ready to Grow Your Transport Business?</h2>
        <p class="lead mb-5 opacity-75">Join our network of transporters and start managing your loads more efficiently today.</p>
        <a href="/login.php" class="btn btn-light btn-lg px-5 py-3 rounded-pill fw-bold text-primary">Login to Dashboard</a>
    </div>
</section>

<style>
.hero-section {
    background: linear-gradient(135deg, #0d47a1 0%, #1a237e 100%);
    min-height: 80vh;
}
.hero-image-wrapper {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
}
.mt-minus-50 {
    margin-top: -60px;
    z-index: 10;
}
.floating-animation {
    animation: floating 3s ease-in-out infinite;
}
@keyframes floating {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
    100% { transform: translateY(0px); }
}
.bg-white-5 { background: rgba(255, 255, 255, 0.05); }
</style>

<?php include 'includes/footer.php'; ?>
