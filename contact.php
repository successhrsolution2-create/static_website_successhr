<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require 'admin/common/db_connection.php';
    $conn->execute_query('INSERT INTO contact_submissions (name, phone, email, message) VALUES (?, ?, ?, ?)',
        [field('name', 255, true), phoneField('phone'), emailField('email'), field('message', 10000, true)]);
    header('Location: /thankyou.php?form=contact', true, 303);
    exit;
}
include 'comman/header.php';
?>

<!-- Page Header -->
<div class="container-fluid page-header py-5 mb-5"
    style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url(assets/img/banner_2.jpeg) center center/cover no-repeat;">
    <div class="container py-5">
        <h1 class="display-3 text-white mb-3 animated slideInDown">Contact Us</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb text-uppercase">
                <li class="breadcrumb-item"><a class="text-white" href="index.php">Home</a></li>
                <li class="breadcrumb-item text-white active">Contact</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Contact Info + Form -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width: 700px;">
            <h1 class="display-5">Get In Touch</h1>
            <hr class="w-25 mx-auto bg-primary">
            <p class="fs-5">Need manpower? Looking for a job? We're just one call/message away!</p>
        </div>

        <div class="row g-5">
            <!-- Contact Details -->
            <div class="col-lg-5">
                <div class="bg-white rounded shadow-sm p-5 h-100">
                    <h3 class="mb-4">Visit Our Offices</h3>

                    <!-- Sinnar Branch -->
                    <div class="d-flex align-items-start mb-4">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-4"
                            style="width: 60px; height: 60px;">
                            <i class="fa fa-map-marker-alt fa-2x"></i>
                        </div>
                        <div>
                            <h5>Sinnar Branch Address</h5>
                            <p class="mb-0 text-dark">
                                Near Sinnar Bus Stand,<br>
                                Below Hotel Yashraj,<br>
                                Beside Waje Petrol Pump,<br>
                                Sinnar - 422103, Maharashtra
                            </p>
                        </div>
                    </div>

                    <!-- Nashik Branch -->
                    <div class="d-flex align-items-start mb-4">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-4"
                            style="width: 60px; height: 60px;">
                            <i class="fa fa-map-marker-alt fa-2x"></i>
                        </div>
                        <div>
                            <h5>Nashik Branch Address</h5>
                            <p class="mb-0 text-dark">
                                Shop No. 311, 3rd Floor,<br>
                                Beside Technical Instrumentation / Saish Capital,<br>
                                Below Singus Hospital,
                                Atlanta Shoppers, Wasan Nagar,<br>
                                Pathardi Phata, Nashik – 422010, Maharashtra
                            </p>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="d-flex align-items-start mb-4">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-4"
                            style="width: 60px; height: 60px;">
                            <i class="fa fa-phone-alt fa-2x"></i>
                        </div>
                        <div>
                            <h5>Call Us</h5>
                            <p class="mb-0 text-dark">
                                8698221997/
                                8483821714<br>
                                7057670439/
                                8600463218
                            </p>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="d-flex align-items-start mb-4">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-4"
                            style="width: 60px; height: 60px;">
                            <i class="fa fa-envelope fa-2x"></i>
                        </div>
                        <div>
                            <h5>Email Us</h5>
                            <p class="mb-0 text-dark">
                                info@successhrjobplacement.com<br>
                                career@successhrjobplacement.com
                            </p>
                        </div>
                    </div>

                    <!-- Office Hours -->
                    <div class="d-flex align-items-start mb-4">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-4"
                            style="width: 60px; height: 60px;">
                            <i class="fa fa-clock fa-2x"></i>
                        </div>
                        <div>
                            <h5>Office Hours</h5>
                            <p class="mb-0 text-dark">
                                9:00 AM – 6:00 PM (7 Days – No Off Day)
                            </p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-7">
                <div class="bg-white rounded shadow-sm p-5">
                    <h3 class="mb-4">Send us a Message</h3>
                    <form method="post" action="/contact.php">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <input type="text" class="form-control form-control-lg" name="name" placeholder="Your Name" required>
                            </div>
                            <div class="col-md-6">
                                <input type="text" class="form-control form-control-lg" name="phone" placeholder="Your Phone" required>
                            </div>
                            <div class="col-md-12">
                                <input type="email" class="form-control form-control-lg" name="email" placeholder="Your Email (Optional)">
                            </div>
                            <div class="col-md-12">
                                <textarea name="message" class="form-control form-control-lg" rows="5"
                                    placeholder="Your Message / Requirement" required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary btn-lg px-5 w-100">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Branch Locations Side by Side -->
        <div class="mt-5">
            <h3 class="text-center mb-4">Our Branch Locations</h3>

            <div class="row g-4">
                <!-- Sinnar Branch -->
                <div class="col-lg-6 col-md-12">
                    <div class="bg-white rounded shadow-sm p-3 h-100">
                        <h5 class="mb-3 text-center">Sinnar Branch</h5>
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2966.135990797497!2d73.98859987397319!3d19.845428327370016!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bddbbfb43b42513%3A0x15d11e48e6a66796!2sSuccess%20Job%20Placement%20%26%20Multi%20Services%20Hub!5e1!3m2!1sen!2sin!4v1751857536546!5m2!1sen!2sin"
                            width="100%"
                            height="350"
                            style="border:0; border-radius:12px;"
                            allowfullscreen=""
                            loading="lazy">
                        </iframe>
                    </div>
                </div>

                <!-- Nashik Branch -->
                <div class="col-lg-6 col-md-12">
                    <div class="bg-white rounded shadow-sm p-3 h-100">
                        <h5 class="mb-3 text-center">Nashik Branch</h5>
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d60004.90230693284!2d73.69454462167967!3d19.953612900000007!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bddeb4b46622245%3A0xaeabdc23f8dd9daa!2sAtlanta%20Shoppers%20Mall!5e0!3m2!1sen!2sin!4v1766286370827!5m2!1sen!2sin"
                            width="100%"
                            height="350"
                            style="border:0; border-radius:12px;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include 'comman/footer.php'; ?>
