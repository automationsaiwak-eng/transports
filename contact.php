<?php include 'includes/header.php'; ?>

<main class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-5">
                <div class="bg-primary text-white p-5 rounded-4 h-100">
                    <h2 class="fw-bold mb-4">Contact Information</h2>
                    <p class="opacity-75 mb-5">Have a question or looking for a quote? Reach out to us and our team will get back to you within 24 hours.</p>
                    
                    <div class="d-flex mb-4">
                        <i class="fas fa-phone-alt fs-4 me-3"></i>
                        <div>
                            <h6 class="mb-0">Call Us</h6>
                            <p class="mb-0">+1 (555) 123-4567</p>
                        </div>
                    </div>
                    <div class="d-flex mb-4">
                        <i class="fas fa-envelope fs-4 me-3"></i>
                        <div>
                            <h6 class="mb-0">Email Us</h6>
                            <p class="mb-0">info@transport-erp.com</p>
                        </div>
                    </div>
                    <div class="d-flex mb-5">
                        <i class="fas fa-map-marker-alt fs-4 me-3"></i>
                        <div>
                            <h6 class="mb-0">Visit Us</h6>
                            <p class="mb-0">123 Logistics Way, Suite 456<br>Transport City, TC 7890</p>
                        </div>
                    </div>

                    <div class="d-flex gap-3 fs-3">
                        <a href="#" class="text-white opacity-75"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-white opacity-75"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white opacity-75"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-7 mt-4 mt-md-0">
                <div class="card shadow border-0 p-4 p-md-5 rounded-4">
                    <h2 class="fw-bold mb-4">Send us a message</h2>
                    <form>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" placeholder="John Doe">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control" placeholder="john@example.com">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Subject</label>
                            <input type="text" class="form-control" placeholder="Inquiry about freight">
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Message</label>
                            <textarea class="form-control" rows="5" placeholder="Your message here..."></textarea>
                        </div>
                        <button type="button" class="btn btn-primary btn-lg w-100">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
