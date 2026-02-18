<?php include 'includes/header.php'; ?>

<main class="py-5">
    <div class="container text-center mb-5">
        <h6 class="text-primary text-uppercase fw-bold ls-1">Our Assets</h6>
        <h1 class="display-5 fw-bold mb-3">Modern & Efficient Fleet</h1>
        <p class="text-muted mx-auto" style="max-width: 600px;">Our fleet consists of the latest vehicle models, regularly maintained to ensure the highest standards of safety and performance.</p>
    </div>

    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                 <div class="card fleet-card border-0 shadow overflow-hidden">
                    <img src="/assets/images/fleet-1.jpg" class="card-img-top" alt="Heavy Truck">
                    <div class="card-body">
                        <h5 class="fw-bold">Heavy Duty Trailers</h5>
                        <ul class="list-unstyled text-muted small">
                            <li><i class="fas fa-tachometer-alt me-2"></i> Capacity: 40+ Tons</li>
                            <li><i class="fas fa-expand me-2"></i> Length: 40ft / 45ft</li>
                        </ul>
                        <button class="btn btn-primary btn-sm w-100">Booking Inquiry</button>
                    </div>
                 </div>
            </div>
            <div class="col-md-4">
                 <div class="card fleet-card border-0 shadow overflow-hidden">
                    <img src="/assets/images/fleet-2.jpg" class="card-img-top" alt="Container Truck">
                    <div class="card-body">
                        <h5 class="fw-bold">Container Carriers</h5>
                        <ul class="list-unstyled text-muted small">
                            <li><i class="fas fa-tachometer-alt me-2"></i> Capacity: 20-30 Tons</li>
                            <li><i class="fas fa-lock me-2"></i> Weather Proof / High Security</li>
                        </ul>
                        <button class="btn btn-primary btn-sm w-100">Booking Inquiry</button>
                    </div>
                 </div>
            </div>
            <div class="col-md-4">
                 <div class="card fleet-card border-0 shadow overflow-hidden">
                    <img src="/assets/images/fleet-3.jpg" class="card-img-top" alt="Light Truck">
                    <div class="card-body">
                        <h5 class="fw-bold">E-Commerce Vans</h5>
                        <ul class="list-unstyled text-muted small">
                            <li><i class="fas fa-tachometer-alt me-2"></i> Capacity: 1-5 Tons</li>
                            <li><i class="fas fa-bolt me-2"></i> Quick City Delivery</li>
                        </ul>
                        <button class="btn btn-primary btn-sm w-100">Booking Inquiry</button>
                    </div>
                 </div>
            </div>
        </div>
    </div>
</main>

<style>
.fleet-card img {
    height: 200px;
    object-fit: cover;
    transition: transform 0.3s ease;
}
.fleet-card:hover img {
    transform: scale(1.1);
}
</style>

<?php include 'includes/footer.php'; ?>
