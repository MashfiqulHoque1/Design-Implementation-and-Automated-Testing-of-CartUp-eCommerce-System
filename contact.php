<?php
require_once 'includes/db_connect.php';

// Handle contact form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_contact'])) {
    $name = clean_input($_POST['name']);
    $email = clean_input($_POST['email']);
    $subject = clean_input($_POST['subject']);
    $message = clean_input($_POST['message']);
    
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Name is required";
    }
    
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    if (empty($subject)) {
        $errors[] = "Subject is required";
    }
    
    if (empty($message)) {
        $errors[] = "Message is required";
    }
    
    if (empty($errors)) {
        // In a real application, you would send an email or save to database
        // For demo purposes, we'll just show success message
        showToast('Thank you for contacting us! We will get back to you soon.');
        redirect('contact.php');
    }
    
    foreach ($errors as $error) {
        showToast($error, 'error');
    }
}
?>

<?php include 'includes/header.php'; ?>

<!-- Contact Header -->
<section class="py-4 bg-light">
    <div class="container">
        <h1 class="h3 mb-0">Contact Us</h1>
        <p class="text-muted mb-0">Get in touch with our team</p>
    </div>
</section>

<!-- Contact Content -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Contact Information -->
            <div class="col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Get in Touch</h5>
                        
                        <div class="mb-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                                     style="width: 40px; height: 40px;">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0">Address</h6>
                                    <p class="text-muted mb-0">123 Main Street, City, State 12345</p>
                                </div>
                            </div>
                            
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                                     style="width: 40px; height: 40px;">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0">Phone</h6>
                                    <p class="text-muted mb-0">+1 (555) 123-4567</p>
                                </div>
                            </div>
                            
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                                     style="width: 40px; height: 40px;">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0">Email</h6>
                                    <p class="text-muted mb-0">support@cartup.com</p>
                                </div>
                            </div>
                            
                            <div class="d-flex align-items-center">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                                     style="width: 40px; height: 40px;">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0">Business Hours</h6>
                                    <p class="text-muted mb-0">Mon-Fri: 9AM-6PM EST</p>
                                </div>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <h6 class="mb-3">Follow Us</h6>
                        <div class="d-flex gap-3">
                            <a href="#" class="text-primary fs-4"><i class="fab fa-facebook"></i></a>
                            <a href="#" class="text-info fs-4"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="text-danger fs-4"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="text-primary fs-4"><i class="fab fa-linkedin"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Send us a Message</h5>
                        
                        <form method="POST" action="">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Your Name *</label>
                                    <input type="text" name="name" class="form-control" 
                                           value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" 
                                           placeholder="Enter your name" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email Address *</label>
                                    <input type="email" name="email" class="form-control" 
                                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" 
                                           placeholder="Enter your email" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Subject *</label>
                                <input type="text" name="subject" class="form-control" 
                                       value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>" 
                                       placeholder="Enter subject" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Message *</label>
                                <textarea name="message" class="form-control" rows="5" 
                                          placeholder="Enter your message" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                            </div>
                            
                            <button type="submit" name="submit_contact" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-2"></i>Send Message
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- FAQ Section -->
                <div class="card mt-4">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Frequently Asked Questions</h5>
                        
                        <div class="accordion" id="faqAccordion">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-mdb-toggle="collapse" data-mdb-target="#faq1">
                                        How long does shipping take?
                                    </button>
                                </h2>
                                <div id="faq1" class="accordion-collapse collapse show" data-mdb-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Standard shipping typically takes 5-7 business days. Express shipping takes 2-3 business days.
                                    </div>
                                </div>
                            </div>
                            
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#faq2">
                                        What is your return policy?
                                    </button>
                                </h2>
                                <div id="faq2" class="accordion-collapse collapse" data-mdb-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        We offer a 30-day return policy for most items. Products must be unused and in original packaging.
                                    </div>
                                </div>
                            </div>
                            
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#faq3">
                                        Do you offer international shipping?
                                    </button>
                                </h2>
                                <div id="faq3" class="accordion-collapse collapse" data-mdb-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Yes, we ship to most countries worldwide. International shipping rates and times vary by location.
                                    </div>
                                </div>
                            </div>
                            
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#faq4">
                                        How can I track my order?
                                    </button>
                                </h2>
                                <div id="faq4" class="accordion-collapse collapse" data-mdb-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Once your order ships, you'll receive a tracking number via email. You can use this to track your package.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
