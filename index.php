<?php
/**
 * MTUMBA SHOP - Homepage
 * Children's Second-Hand Clothes E-Commerce Platform
 */

require_once 'includes/db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - <?php echo SITE_DESCRIPTION; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="header-container">
            <a href="index.php" class="logo">
                <div class="logo-icon">
                    <i class="fas fa-child"></i>
                </div>
                <span><?php echo SITE_NAME; ?></span>
            </a>
            
            <nav>
                <a href="index.php">Home</a>
                <a href="products.php">Shop</a>
                <a href="faq.php">FAQ</a>
                <a href="contact.php">Contact</a>
                <?php if (is_logged_in()): ?>
                    <a href="profile.php">Profile</a>
                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="register.php">Register</a>
                <?php endif; ?>
            </nav>
            
            <div class="nav-icons">
                <div class="nav-icon">
                    <i class="fas fa-search"></i>
                </div>
                <a href="cart.php" class="nav-icon">
                    <i class="fas fa-shopping-cart"></i>
                    <?php if (is_logged_in() && get_cart_count() > 0): ?>
                        <span class="cart-badge"><?php echo get_cart_count(); ?></span>
                    <?php endif; ?>
                </a>
                <div class="nav-icon" onclick="toggleDarkMode()">
                    <i class="fas fa-moon"></i>
                </div>
                <button class="menu-toggle" onclick="toggleMenu()">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-image">
            <i class="fas fa-shopping-bags"></i>
        </div>
        <h1>Welcome to MTUMBA SHOP</h1>
        <p>Quality second-hand children's clothes at affordable prices</p>
        <a href="products.php" class="btn btn-primary btn-large">
            <i class="fas fa-shopping-bag"></i> Shop Now
        </a>
    </section>

    <!-- Categories Section -->
    <section class="container">
        <div class="section-title">
            <h2>Browse by Category</h2>
            <p>Find the perfect clothes for your child</p>
        </div>
        
        <div class="grid grid-4">
            <div class="card">
                <div class="card-header">
                    <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #4FC3F7, #81C784); display: flex; align-items: center; justify-content: center; font-size: 3rem; color: white;">
                        <i class="fas fa-child"></i>
                    </div>
                </div>
                <div class="card-body">
                    <h3 class="card-title">Boys</h3>
                    <p class="card-text">Stylish clothing for boys</p>
                    <a href="products.php?gender=boys" class="btn btn-primary btn-small">Browse</a>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #FFD54F, #FF8A65); display: flex; align-items: center; justify-content: center; font-size: 3rem; color: white;">
                        <i class="fas fa-child"></i>
                    </div>
                </div>
                <div class="card-body">
                    <h3 class="card-title">Girls</h3>
                    <p class="card-text">Beautiful clothing for girls</p>
                    <a href="products.php?gender=girls" class="btn btn-primary btn-small">Browse</a>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #81C784, #4FC3F7); display: flex; align-items: center; justify-content: center; font-size: 3rem; color: white;">
                        <i class="fas fa-baby"></i>
                    </div>
                </div>
                <div class="card-body">
                    <h3 class="card-title">Newborn</h3>
                    <p class="card-text">Soft clothes for newborns</p>
                    <a href="products.php?age=newborn" class="btn btn-primary btn-small">Browse</a>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #FF8A65, #FFD54F); display: flex; align-items: center; justify-content: center; font-size: 3rem; color: white;">
                        <i class="fas fa-shoe-prints"></i>
                    </div>
                </div>
                <div class="card-body">
                    <h3 class="card-title">Shoes</h3>
                    <p class="card-text">Comfortable footwear</p>
                    <a href="products.php?category=shoes" class="btn btn-primary btn-small">Browse</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section style="background-color: var(--light-gray);">
        <div class="container">
            <div class="section-title">
                <h2>Featured Products</h2>
                <p>Check out our newest arrivals</p>
            </div>
            
            <div class="grid grid-4">
                <?php
                $query = "SELECT p.*, u.first_name as farmer_name FROM products p LEFT JOIN users u ON p.created_by = u.id WHERE p.is_featured = TRUE AND p.is_active = TRUE LIMIT 8";
                $result = $conn->query($query);
                
                if ($result && $result->num_rows > 0) {
                    while ($product = $result->fetch_assoc()) {
                        ?>
                        <div class="card fade-in">
                            <div class="card-header">
                                <div style="width: 100%; height: 100%; background-color: var(--light-gray); display: flex; align-items: center; justify-content: center; font-size: 3rem; color: var(--medium-gray);">
                                    <i class="fas fa-image"></i>
                                </div>
                                <span class="card-badge"><?php echo ucfirst($product['condition']); ?></span>
                            </div>
                            <div class="card-body">
                                <h3 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                                <p class="card-text"><?php echo htmlspecialchars(substr($product['description'], 0, 50)) . '...'; ?></p>
                                <div class="card-price"><?php echo format_currency($product['price']); ?></div>
                                <div class="card-rating">
                                    <span class="stars">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star-half-alt"></i>
                                    </span>
                                    <span style="color: var(--text-light);">(24 reviews)</span>
                                </div>
                                <div class="card-footer">
                                    <a href="product-details.php?id=<?php echo $product['id']; ?>" class="btn btn-primary" style="flex: 1;">View</a>
                                    <button class="btn btn-outline" style="flex: 1;">
                                        <i class="fas fa-heart"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="container">
        <div class="section-title">
            <h2>What Parents Say</h2>
            <p>Real reviews from happy customers</p>
        </div>
        
        <div class="grid grid-3">
            <div class="card">
                <div class="card-body">
                    <div class="card-rating" style="margin-bottom: var(--spacing-lg);">
                        <span class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </span>
                    </div>
                    <p class="card-text">"Great quality clothes at affordable prices. My kids love their new outfits!"</p>
                    <strong>- Jane Mwangi</strong>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <div class="card-rating" style="margin-bottom: var(--spacing-lg);">
                        <span class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </span>
                    </div>
                    <p class="card-text">"Fast delivery and excellent customer service. Highly recommended!"</p>
                    <strong>- David Kipchoge</strong>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <div class="card-rating" style="margin-bottom: var(--spacing-lg);">
                        <span class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </span>
                    </div>
                    <p class="card-text">"Love the variety and eco-friendly approach. Will definitely shop again!"</p>
                    <strong>- Sarah Omondi</strong>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3><?php echo SITE_NAME; ?></h3>
                <p>Quality second-hand children's clothes for every budget.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            
            <div class="footer-section">
                <h3>Quick Links</h3>
                <a href="index.php">Home</a>
                <a href="products.php">Shop</a>
                <a href="faq.php">FAQ</a>
                <a href="contact.php">Contact</a>
            </div>
            
            <div class="footer-section">
                <h3>Customer Service</h3>
                <a href="#">Shipping Info</a>
                <a href="#">Returns</a>
                <a href="#">Track Order</a>
                <a href="#">Support</a>
            </div>
            
            <div class="footer-section">
                <h3>Legal</h3>
                <a href="#">Terms & Conditions</a>
                <a href="#">Privacy Policy</a>
                <a href="#">Cookie Policy</a>
                <a href="#">Disclaimer</a>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; 2024 <?php echo SITE_NAME; ?>. All rights reserved.</p>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>
