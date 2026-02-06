<!-- Footer -->
    <footer class="bg-dark text-white py-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5 class="font-montserrat mb-3">
                        <i class="fas fa-shopping-cart me-2"></i>Cartup
                    </h5>
                    <p>Your trusted online shopping destination for quality products at great prices.</p>
                    <div class="d-flex">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="font-montserrat mb-3">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="index.php" class="text-white text-decoration-none">Home</a></li>
                        <li class="mb-2"><a href="shop.php" class="text-white text-decoration-none">Shop</a></li>
                        <li class="mb-2"><a href="categories.php" class="text-white text-decoration-none">Categories</a></li>
                        <li class="mb-2"><a href="contact.php" class="text-white text-decoration-none">Contact</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h6 class="font-montserrat mb-3">Customer Service</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">About Us</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Privacy Policy</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Terms of Service</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">FAQ</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h6 class="font-montserrat mb-3">Newsletter</h6>
                    <p>Subscribe to get special offers and updates</p>
                    <form class="d-flex">
                        <input type="email" class="form-control me-2" placeholder="Your email">
                        <button class="btn btn-primary" type="submit">Subscribe</button>
                    </form>
                </div>
            </div>
            
            <hr class="bg-white my-4">
            
            <div class="text-center">
                <p class="mb-0">&copy; 2024 Cartup. All rights reserved. Made with <i class="fas fa-heart text-danger"></i> by Cartup Team</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.1/mdb.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="assets/js/main.js?v=<?php echo time(); ?>"></script>
    
    <?php displayToasts(); ?>
    
    <script>
        // Toast notification function
        function showToast(message, type = 'success') {
            const toastHtml = `
                <div class="toast align-items-center text-white bg-${type === 'success' ? 'success' : 'danger'} border-0" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="d-flex">
                        <div class="toast-body">
                            ${message}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-mdb-dismiss="toast" aria-label="Close"></button>
                    </div>
                </div>
            `;
            
            const toastContainer = document.querySelector('.toast-container');
            const toastElement = document.createElement('div');
            toastElement.innerHTML = toastHtml;
            toastContainer.appendChild(toastElement.firstElementChild);
            
            const toast = new mdb.Toast(toastContainer.lastElementChild, {
                delay: 2000 // Auto-hide after 2 seconds
            });
            toast.show();
            
            // Remove toast after it's hidden
            toastContainer.lastElementChild.addEventListener('hidden.mdb.toast', () => {
                toastContainer.lastElementChild.remove();
            });
        }
        
        // AJAX add to cart function
        function addToCart(productId, quantity = 1) {
            $.ajax({
                url: 'includes/cart_actions.php',
                method: 'POST',
                data: { 
                    action: 'add', 
                    product_id: productId, 
                    quantity: quantity 
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        showToast('Product added to cart successfully!');
                        // Update cart badge
                        $('.cart-badge').text(response.cart_count);
                    } else {
                        showToast(response.message, 'error');
                    }
                },
                error: function() {
                    showToast('Error adding product to cart', 'error');
                }
            });
        }
        
        // Initialize tooltips
        $(document).ready(function() {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-mdb-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new mdb.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
</body>
</html>
