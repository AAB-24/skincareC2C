<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SkinCare SA – C2C Skincare Marketplace</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />

    <style>
        /* ===== ALL STYLES ===== */
        :root {
            --primary: #5a6e5c;
            --primary-dark: #3e4d40;
            --primary-light: #e8f0e8;
            --secondary: #f5f0eb;
            --text-dark: #2c2c2c;
            --text-muted: #6b6b6b;
            --white: #ffffff;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            --shadow-hover: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: var(--text-dark);
            background-color: var(--white);
        }

        /* ---- Navbar ---- */
        .navbar {
            background-color: rgba(255, 255, 255, 0.98);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, var(--primary) 0%, #8ba888 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .nav-link {
            font-weight: 500;
            color: var(--text-dark) !important;
            transition: color 0.2s ease;
        }

        .nav-link:hover {
            color: var(--primary) !important;
        }

        /* ---- Hero Section ---- */
        .hero {
            background: linear-gradient(135deg, #f9fbf9 0%, #f0f5f0 100%);
            padding: 5rem 0;
            margin-bottom: 2rem;
            border-radius: 0 0 2rem 2rem;
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, var(--primary) 0%, #8ba888 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .hero .highlight {
            color: #e88b9c;
            background: none;
            -webkit-background-clip: unset;
            background-clip: unset;
        }

        /* ---- Product Cards ---- */
        .product-card {
            border: none;
            border-radius: 1rem;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background: var(--white);
            box-shadow: var(--shadow);
            height: 100%;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }

        .product-img {
            height: 220px;
            object-fit: cover;
            width: 100%;
            transition: transform 0.5s ease;
        }

        .product-card:hover .product-img {
            transform: scale(1.03);
        }

        .product-title {
            font-weight: 600;
            font-size: 0.95rem;
            margin-bottom: 0.25rem;
        }

        .product-price {
            font-weight: 700;
            color: var(--primary);
            font-size: 1.1rem;
        }

        /* ---- Category Cards ---- */
        .category-card {
            text-align: center;
            padding: 1.5rem;
            border-radius: 1rem;
            background: var(--secondary);
            transition: transform 0.3s ease;
            margin-bottom: 1rem;
            cursor: pointer;
        }

        .category-card:hover {
            transform: translateY(-5px);
        }

        .category-icon {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }

        .category-name {
            font-weight: 600;
            margin-bottom: 0.25rem;
            font-size: 0.95rem;
        }

        /* ---- Buttons ---- */
        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
            padding: 0.5rem 1.5rem;
            font-weight: 500;
            border-radius: 2rem;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .btn-outline-primary {
            border-color: var(--primary);
            color: var(--primary);
            border-radius: 2rem;
        }

        .btn-outline-primary:hover {
            background-color: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }

        .btn-outline-secondary {
            border-color: #ced4da;
            color: #6c757d;
            border-radius: 2rem;
        }

        .btn-outline-secondary:hover {
            background-color: #6c757d;
            border-color: #6c757d;
            color: #fff;
        }

        /* ---- Footer ---- */
        .footer {
            background-color: #1a1a1a;
            color: #a0a0a0;
            padding: 3rem 0;
            margin-top: 4rem;
        }

        .footer a {
            color: #a0a0a0;
            text-decoration: none;
        }

        .footer a:hover {
            color: #fff;
        }

        /* ---- Cart Badge ---- */
        .cart-badge {
            background-color: #e88b9c;
            color: #fff;
            border-radius: 50%;
            padding: 0.1rem 0.5rem;
            font-size: 0.7rem;
            margin-left: 0.2rem;
        }

        /* ---- Toast ---- */
        .toast-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 9999;
        }

        .toast-custom {
            background: #28a745;
            color: #fff;
            padding: 12px 24px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            font-weight: 500;
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.3s ease, transform 0.3s ease;
        }

        .toast-custom.show {
            opacity: 1;
            transform: translateY(0);
        }

        .toast-custom.error {
            background: #dc3545;
        }

        /* ---- Responsive ---- */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2rem;
            }
            .hero {
                padding: 3rem 0;
            }
        }
    </style>
</head>

<body>

    <!-- ===== NAVBAR ===== -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#">✨ SkinCare SA</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" id="cartLink">
                            🛒 Cart <span id="cart-count" class="cart-badge">0</span>
                        </a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="#">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Register</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ===== HERO ===== -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1>Discover <span class="highlight">The Ordinary</span><br />Skincare Range</h1>
                    <p class="lead text-muted mb-4">
                        Shop premium skincare products from trusted sellers.
                        From gentle acids to potent serums, find everything you need.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="#products" class="btn btn-primary btn-lg rounded-pill px-4">Shop Now →</a>
                        <a href="#categories" class="btn btn-outline-secondary btn-lg rounded-pill px-4">Browse Categories</a>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    <img src="https://images.unsplash.com/photo-1556228578-8c89e6adf883?w=600&h=400&fit=crop&crop=center"
                    alt="Skincare Products"
                    class="img-fluid rounded-4 shadow-lg"
                    style="max-height: 400px; object-fit: cover; width: 100%;" />
                </div>
            </div>
        </div>
    </section>

    <!-- ===== CATEGORIES ===== -->
    <div class="container mb-5" id="categories">
        <h2 class="text-center mb-4">Shop by Category</h2>
        <div class="row" id="categoryGrid"></div>
    </div>

    <!-- ===== PRODUCTS ===== -->
    <div class="container" id="products">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Featured Products</h2>
            <a href="#" class="text-decoration-none view-all">View All →</a>
        </div>
        <div class="row" id="productGrid"></div>
    </div>

    <!-- ===== TESTIMONIAL ===== -->
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <div class="p-4 bg-light rounded-4">
                    <i class="fas fa-quote-left fa-2x text-muted mb-3"></i>
                    <p class="lead fst-italic">
                        "The best place to find authentic skincare products. I've discovered so many amazing serums and acids here!"
                    </p>
                    <p class="fw-bold mb-0">— Sarah Johnson</p>
                    <small class="text-muted">Verified Buyer</small>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== NEWSLETTER ===== -->
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <div class="p-5 rounded-4" style="background: linear-gradient(135deg, #e8f0e8 0%, #ffffff 100%);">
                    <h3>Get Skincare Tips & Offers</h3>
                    <p class="text-muted mb-4">Subscribe to our newsletter for exclusive deals and skincare advice.</p>
                    <div class="input-group mx-auto" style="max-width: 400px;">
                        <input type="email" class="form-control" placeholder="Your email address" />
                        <button class="btn btn-primary" type="button">Subscribe</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== FOOTER ===== -->
    <footer class="footer">
        <div class="container text-center">
            <p class="mb-2">
                <a href="#"><i class="fab fa-facebook me-2"></i></a>
                <a href="#"><i class="fab fa-instagram me-2"></i></a>
                <a href="#"><i class="fab fa-tiktok"></i></a>
            </p>
            <p class="mb-0">&copy; 2025 SkinCare SA. All rights reserved.</p>
        </div>
    </footer>

    <!-- ===== TOAST ===== -->
    <div class="toast-container">
        <div class="toast-custom" id="toastMessage">Added to cart!</div>
    </div>

    <!-- ===== SCRIPTS ===== -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js">
    </script>

    <script>
        // ============================================================
        //  JAVASCRIPT – SkinCare SA Interactive Features
        // ============================================================

        $(document).ready(function() {

            // ---- PRODUCTS DATA ----
            const products = [{
                id: 1,
                title: 'Glycolic Acid 7% Toner',
                price: 65.00,
                category: 'AHAs',
                seller: 'Sample Seller',
                image: 'https://images.unsplash.com/photo-1620916566390-f9b3b1b5f4c8?w=300&h=300&fit=crop&crop=center'
            }, {
                id: 2,
                title: 'Salicylic Acid 2% Serum',
                price: 75.00,
                category: 'BHAs',
                seller: 'Sample Seller',
                image: 'https://images.unsplash.com/photo-1556228720-195a672e8a03?w=300&h=300&fit=crop&crop=center'
            }, {
                id: 3,
                title: 'Retinol 0.5% Cream',
                price: 85.00,
                category: 'Retinoids',
                seller: 'Sample Seller',
                image: 'https://images.unsplash.com/photo-1556228720-195a672e8a03?w=300&h=300&fit=crop&crop=center'
            }, {
                id: 4,
                title: 'Vitamin C + E Ferulic Serum',
                price: 70.00,
                category: 'Vitamin C',
                seller: 'Sample Seller',
                image: 'https://images.unsplash.com/photo-1556228578-8c89e6adf883?w=300&h=300&fit=crop&crop=center'
            }, {
                id: 5,
                title: 'Hyaluronic Acid 2% + B5',
                price: 60.00,
                category: 'Hyaluronic Acid',
                seller: 'Sample Seller',
                image: 'https://images.unsplash.com/photo-1556228578-8c89e6adf883?w=300&h=300&fit=crop&crop=center'
            }, {
                id: 6,
                title: 'Niacinamide 10% + Zinc 1%',
                price: 55.00,
                category: 'Niacinamide',
                seller: 'Sample Seller',
                image: 'https://images.unsplash.com/photo-1556228720-195a672e8a03?w=300&h=300&fit=crop&crop=center'
            }, {
                id: 7,
                title: 'Natural Moisturizing Factors + HA',
                price: 50.00,
                category: 'Ceramides',
                seller: 'Sample Seller',
                image: 'https://images.unsplash.com/photo-1620916566390-f9b3b1b5f4c8?w=300&h=300&fit=crop&crop=center'
            }, {
                id: 8,
                title: 'AHA 30% + BHA 2% Peeling Solution',
                price: 80.00,
                category: 'AHAs',
                seller: 'Sample Seller',
                image: 'https://images.unsplash.com/photo-1556228720-195a672e8a03?w=300&h=300&fit=crop&crop=center'
            }];

            // ---- CATEGORIES DATA ----
            const categories = [
                { name: 'AHAs', icon: '✨', description: 'Exfoliating, brightening' },
                { name: 'BHAs', icon: '💧', description: 'Pore clearing, anti-inflammatory' },
                { name: 'Retinoids', icon: '🌙', description: 'Anti-aging, cell turnover' },
                { name: 'Vitamin C', icon: '🍊', description: 'Antioxidant, brightening' },
                { name: 'Hyaluronic Acid', icon: '💎', description: 'Hydrating, plumping' },
                { name: 'Niacinamide', icon: '🌿', description: 'Oil control, barrier repair' },
                { name: 'Peptides', icon: '🧴', description: 'Collagen production' },
                { name: 'Ceramides', icon: '☀️', description: 'Restores skin barrier' }
            ];

            // ---- CART ----
            let cart = JSON.parse(localStorage.getItem('skincareCart')) || [];

            // ---- RENDER CATEGORIES ----
            function renderCategories() {
                let html = '';
                categories.forEach((cat) => {
                    html += `
                            <div class="col-md-3 col-6">
                                <div class="category-card" data-category="${cat.name}">
                                    <div class="category-icon">${cat.icon}</div>
                                    <h5 class="category-name">${cat.name}</h5>
                                    <small class="text-muted">${cat.description}</small>
                                </div>
                            </div>
                        `;
                });
                $('#categoryGrid').html(html);
            }

            // ---- RENDER PRODUCTS ----
            function renderProducts(productList) {
                const list = productList || products;
                let html = '';
                list.forEach(p => {
                    html += `
                            <div class="col-md-3 col-6 mb-4">
                                <div class="product-card">
                                    <img src="${p.image}" class="product-img" alt="${p.title}" />
                                    <div class="p-3">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="product-title mb-0">${p.title}</h6>
                                            <span class="badge bg-light text-dark">${p.category}</span>
                                        </div>
                                        <p class="product-price mb-2">R ${p.price.toFixed(2)}</p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">by ${p.seller}</small>
                                            <button class="btn btn-sm btn-outline-primary rounded-pill add-to-cart" 
                                                    data-id="${p.id}" 
                                                    data-title="${p.title}" 
                                                    data-price="${p.price}">
                                                Add to Cart
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                });
                $('#productGrid').html(html);
            }

            // ---- FILTER PRODUCTS ----
            $(document).on('click', '.category-card', function() {
                const category = $(this).data('category');
                const filtered = products.filter(p => p.category === category);
                renderProducts(filtered);
                document.getElementById('products').scrollIntoView({ behavior: 'smooth' });
            });

            // ---- UPDATE CART COUNT ----
            function updateCartCount() {
                const total = cart.reduce((sum, item) => sum + item.quantity, 0);
                $('#cart-count').text(total);
                localStorage.setItem('skincareCart', JSON.stringify(cart));
            }

            // ---- TOAST ----
            function showToast(message, isError = false) {
                const toast = $('#toastMessage');
                toast.text(message);
                toast.removeClass('error');
                if (isError) toast.addClass('error');
                toast.addClass('show');
                setTimeout(() => {
                    toast.removeClass('show');
                }, 2500);
            }

            // ---- ADD TO CART ----
            $(document).on('click', '.add-to-cart', function() {
                const id = parseInt($(this).data('id'));
                const title = $(this).data('title');
                const price = parseFloat($(this).data('price'));

                const existing = cart.find(item => item.id === id);
                if (existing) {
                    existing.quantity += 1;
                } else {
                    cart.push({ id, title, price, quantity: 1 });
                }

                updateCartCount();
                showToast(`✅ ${title} added to cart!`);
            });

            // ---- VIEW CART ----
            $('#cartLink').click(function(e) {
                e.preventDefault();
                if (cart.length === 0) {
                    showToast('🛒 Your cart is empty!', true);
                } else {
                    let msg = '🛒 Your Cart:\n';
                    cart.forEach(item => {
                        msg += `- ${item.title} x${item.quantity} = R${(item.price * item.quantity).toFixed(2)}\n`;
                    });
                    const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                    msg += `\nTotal: R${total.toFixed(2)}`;
                    alert(msg);
                }
            });

            // ---- VIEW ALL ----
            $(document).on('click', '.view-all', function(e) {
                e.preventDefault();
                renderProducts(products);
                document.getElementById('products').scrollIntoView({ behavior: 'smooth' });
            });

            // ---- INIT ----
            renderCategories();
            renderProducts(products);
            updateCartCount();

            console.log('✅ SkinCare SA loaded successfully!');
        });
    </script>

</body>
</html>