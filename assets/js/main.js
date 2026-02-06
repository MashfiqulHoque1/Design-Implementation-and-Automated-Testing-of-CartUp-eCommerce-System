// Main JavaScript file for Cartup eCommerce

$(document).ready(function() {
    // Initialize all tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-mdb-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new mdb.Tooltip(tooltipTriggerEl);
    });

    // Smooth scroll for anchor links
    $('a[href^="#"]').on('click', function(event) {
        var target = $($(this).attr('href'));
        if (target.length) {
            event.preventDefault();
            $('html, body').stop().animate({
                scrollTop: target.offset().top - 70
            }, 1000);
        }
    });

    // Add to cart functionality
    $('.add-to-cart-btn').on('click', function(e) {
        e.preventDefault();
        const productId = $(this).data('product-id');
        const quantity = $(this).data('quantity') || 1;
        
        addToCart(productId, quantity);
    });

    // Quantity selector in product detail and cart
    $('.quantity-minus').on('click', function() {
        const input = $(this).siblings('input[type="number"]');
        const currentVal = parseInt(input.val());
        if (currentVal > 1) {
            input.val(currentVal - 1);
            input.trigger('change');
        }
    });

    $('.quantity-plus').on('click', function() {
        const input = $(this).siblings('input[type="number"]');
        const currentVal = parseInt(input.val());
        const max = parseInt(input.attr('max')) || 999;
        if (currentVal < max) {
            input.val(currentVal + 1);
            input.trigger('change');
        }
    });

    // Update cart quantity
    $('.cart-quantity').on('change', function() {
        const productId = $(this).data('product-id');
        const quantity = $(this).val();
        updateCartQuantity(productId, quantity);
    });

    // Remove from cart
    $('.remove-from-cart').on('click', function() {
        const productId = $(this).data('product-id');
        if (confirm('Are you sure you want to remove this item from cart?')) {
            removeFromCart(productId);
        }
    });

    // Search functionality
    $('#search-input').on('keyup', function(e) {
        if (e.keyCode === 13) {
            const query = $(this).val().trim();
            if (query) {
                window.location.href = `search.php?q=${encodeURIComponent(query)}`;
            }
        }
    });

    // Category filter
    $('.category-filter').on('change', function() {
        const categoryId = $(this).val();
        filterProducts(categoryId);
    });

    // Price range filter
    $('#price-range').on('input', function() {
        const maxPrice = $(this).val();
        $('#price-display').text(`$${maxPrice}`);
        filterByPrice(maxPrice);
    });

    // Sort products
    $('#sort-products').on('change', function() {
        const sortBy = $(this).val();
        sortProducts(sortBy);
    });

    // Form validation
    $('form[data-validate]').on('submit', function(e) {
        if (!validateForm($(this))) {
            e.preventDefault();
        }
    });

    // Image preview for file uploads
    $('.image-upload').on('change', function() {
        previewImage(this);
    });

    // Lazy loading for images
    $('.lazy-load').each(function() {
        const img = $(this);
        const src = img.data('src');
        if (src) {
            img.on('load', function() {
                img.removeClass('lazy-load');
            });
            img.attr('src', src);
        }
    });

    // Auto-hide alerts after 5 seconds
    $('.alert-dismissible').each(function() {
        const alert = $(this);
        setTimeout(function() {
            alert.fadeOut(500, function() {
                alert.remove();
            });
        }, 5000);
    });

    // Initialize carousel auto-play
    $('.carousel').each(function() {
        const carousel = new mdb.Carousel(this, {
            interval: 5000,
            ride: 'carousel'
        });
    });

    // Password strength indicator
    $('.password-input').on('input', function() {
        checkPasswordStrength($(this));
    });

    // Show/hide password
    $('.toggle-password').on('click', function() {
        const input = $($(this).data('target'));
        const icon = $(this).find('i');
        
        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            input.attr('type', 'password');
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });

    // Product image gallery
    $('.product-gallery img').on('click', function() {
        const mainImage = $('#main-product-image');
        mainImage.attr('src', $(this).attr('src'));
        $('.product-gallery img').removeClass('active');
        $(this).addClass('active');
    });

    // Wishlist toggle
    $('.wishlist-btn').on('click', function() {
        const productId = $(this).data('product-id');
        toggleWishlist(productId, $(this));
    });

    // Compare products
    $('.compare-btn').on('click', function() {
        const productId = $(this).data('product-id');
        addToCompare(productId);
    });

    // Newsletter subscription
    $('#newsletter-form').on('submit', function(e) {
        e.preventDefault();
        const email = $(this).find('input[type="email"]').val();
        subscribeNewsletter(email);
    });

    // Back to top button
    $(window).on('scroll', function() {
        if ($(this).scrollTop() > 300) {
            $('#back-to-top').fadeIn();
        } else {
            $('#back-to-top').fadeOut();
        }
    });

    $('#back-to-top').on('click', function() {
        $('html, body').animate({scrollTop: 0}, 800);
        return false;
    });
});

// Helper functions
function validateForm(form) {
    let isValid = true;
    const requiredFields = form.find('[required]');
    
    requiredFields.each(function() {
        const field = $(this);
        const value = field.val().trim();
        
        if (!value) {
            field.addClass('is-invalid');
            isValid = false;
        } else {
            field.removeClass('is-invalid');
        }
        
        // Email validation
        if (field.attr('type') === 'email' && value) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(value)) {
                field.addClass('is-invalid');
                isValid = false;
            }
        }
    });
    
    if (!isValid) {
        showToast('Please fill in all required fields correctly', 'error');
    }
    
    return isValid;
}

function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        const preview = $(input).siblings('.image-preview');
        
        reader.onload = function(e) {
            preview.attr('src', e.target.result);
            preview.show();
        };
        
        reader.readAsDataURL(input.files[0]);
    }
}

function checkPasswordStrength(input) {
    const password = input.val();
    const strengthIndicator = input.siblings('.password-strength');
    let strength = 0;
    
    if (password.length >= 8) strength++;
    if (password.match(/[a-z]+/)) strength++;
    if (password.match(/[A-Z]+/)) strength++;
    if (password.match(/[0-9]+/)) strength++;
    if (password.match(/[$@#&!]+/)) strength++;
    
    strengthIndicator.removeClass('weak medium strong');
    
    if (strength <= 2) {
        strengthIndicator.addClass('weak').text('Weak');
    } else if (strength <= 4) {
        strengthIndicator.addClass('medium').text('Medium');
    } else {
        strengthIndicator.addClass('strong').text('Strong');
    }
}

function updateCartQuantity(productId, quantity) {
    $.ajax({
        url: 'includes/cart_actions.php',
        method: 'POST',
        data: {
            action: 'update',
            product_id: productId,
            quantity: quantity
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                location.reload(); // Reload to update cart totals
            } else {
                showToast(response.message, 'error');
            }
        },
        error: function() {
            showToast('Error updating cart', 'error');
        }
    });
}

function removeFromCart(productId) {
    $.ajax({
        url: 'includes/cart_actions.php',
        method: 'POST',
        data: {
            action: 'remove',
            product_id: productId
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                showToast('Product removed from cart');
                location.reload(); // Reload to update cart
            } else {
                showToast(response.message, 'error');
            }
        },
        error: function() {
            showToast('Error removing product', 'error');
        }
    });
}

function filterProducts(categoryId) {
    const url = new URL(window.location);
    if (categoryId) {
        url.searchParams.set('category', categoryId);
    } else {
        url.searchParams.delete('category');
    }
    window.location.href = url.toString();
}

function filterByPrice(maxPrice) {
    const url = new URL(window.location);
    url.searchParams.set('max_price', maxPrice);
    window.location.href = url.toString();
}

function sortProducts(sortBy) {
    const url = new URL(window.location);
    url.searchParams.set('sort', sortBy);
    window.location.href = url.toString();
}

function toggleWishlist(productId, button) {
    // Temporarily disabled - wishlist table doesn't exist
    showToast('Wishlist feature is currently disabled', 'error');
    return;
    
    /* Original code - commented out
    $.ajax({
        url: 'includes/wishlist_actions.php',
        method: 'POST',
        data: {
            action: 'toggle',
            product_id: productId
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                const icon = button.find('i');
                if (response.action === 'added') {
                    button.addClass('active');
                    icon.removeClass('far').addClass('fas text-danger');
                    showToast('Added to wishlist');
                } else if (response.action === 'removed') {
                    button.removeClass('active');
                    icon.removeClass('fas text-danger').addClass('far');
                    showToast('Removed from wishlist');
                }
            } else {
                showToast(response.message, 'error');
            }
        },
        error: function() {
            showToast('Error updating wishlist', 'error');
        }
    });
    */
}

function addToCompare(productId) {
    $.ajax({
        url: 'includes/compare_actions.php',
        method: 'POST',
        data: {
            action: 'add',
            product_id: productId
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                showToast('Product added to compare');
                updateCompareCount();
            } else {
                showToast(response.message, 'error');
            }
        },
        error: function() {
            showToast('Error adding to compare', 'error');
        }
    });
}

function subscribeNewsletter(email) {
    $.ajax({
        url: 'includes/newsletter.php',
        method: 'POST',
        data: { email: email },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                showToast('Successfully subscribed to newsletter!');
                $('#newsletter-form')[0].reset();
            } else {
                showToast(response.message, 'error');
            }
        },
        error: function() {
            showToast('Error subscribing to newsletter', 'error');
        }
    });
}

function updateCompareCount() {
    $.ajax({
        url: 'includes/compare_actions.php',
        method: 'GET',
        data: { action: 'count' },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                $('.compare-count').text(response.count);
            }
        }
    });
}

// Utility functions for loading states
function showLoading(element) {
    element.prop('disabled', true);
    element.html('<span class="loading-spinner"></span> Loading...');
}

function hideLoading(element, originalText) {
    element.prop('disabled', false);
    element.html(originalText);
}

// Debounce function for search
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Live search with debouncing
const liveSearch = debounce(function(query) {
    if (query.length >= 3) {
        $.ajax({
            url: 'includes/live_search.php',
            method: 'GET',
            data: { q: query },
            dataType: 'json',
            success: function(response) {
                displaySearchResults(response.products);
            }
        });
    } else {
        hideSearchResults();
    }
}, 300);

function displaySearchResults(products) {
    const resultsContainer = $('#search-results');
    resultsContainer.empty();
    
    if (products.length > 0) {
        products.forEach(product => {
            const resultItem = `
                <div class="search-result-item">
                    <img src="assets/images/products/${product.image}" alt="${product.name}">
                    <div class="search-result-info">
                        <h6>${product.name}</h6>
                        <p class="text-muted">${format_price(product.price)}</p>
                    </div>
                </div>
            `;
            resultsContainer.append(resultItem);
        });
        resultsContainer.show();
    } else {
        resultsContainer.hide();
    }
}

function hideSearchResults() {
    $('#search-results').hide();
}

// Initialize on page load
$(window).on('load', function() {
    // Hide loading spinner
    $('.page-loader').fadeOut();
    
    // Initialize animations
    $('.animate-slide-up').each(function(index) {
        const element = $(this);
        setTimeout(function() {
            element.css({
                opacity: 1,
                transform: 'translateY(0)'
            });
        }, index * 100);
    });
});
