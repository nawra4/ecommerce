<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lumea</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #fff; color: #333; }

        /* Navbar */
        nav {
            display: flex; justify-content: space-between; align-items: center;
            padding: 15px 50px; background: white; border-bottom: 1px solid #eee;
            position: sticky; top: 0; z-index: 100;
        }
        .logo { font-size: 22px; font-weight: bold; color: #800000; display: flex; align-items: center; }
        .logo::before { content: ''; width: 20px; height: 20px; border-radius: 50%; background: #800000; margin-right: 8px; }
        .nav-links { display: flex; gap: 20px; }
        .nav-links a { text-decoration: none; color: #333; font-weight: 500; }
        .nav-links a:hover { color: #800000; }
        .shop-btn { background: #800000; color: white; padding: 8px 16px; border-radius: 5px; text-decoration: none; font-weight: bold; }
        .shop-btn:hover { background: #b30000; }

        /* Hero */
        .hero { text-align: center; padding: 80px 20px; background: #fdf7f7; }
        .hero h1 { font-size: 42px; font-weight: bold; }
        .hero h1 span { color: #800000; }
        .hero p { font-size: 16px; color: #555; margin: 20px 0; }
        .hero .buttons { margin-top: 20px; }
        .hero .buttons a {
            display: inline-block; margin: 0 10px; padding: 12px 24px; border-radius: 5px;
            text-decoration: none; font-weight: bold;
        }
        .btn-primary { background: #800000; color: white; }
        .btn-primary:hover { background: #b30000; }
        .btn-secondary { background: white; border: 1px solid #ccc; color: #333; }
        .btn-secondary:hover { background: #f2f2f2; }

        /* Products */
        .products { padding: 50px; background: #fff; }
        .products h2 { text-align: center; margin-bottom: 10px; font-size: 28px; color: #800000; }
        .products p { text-align: center; color: #555; margin-bottom: 40px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; }
        .card {
            border: 1px solid #eee; border-radius: 10px; overflow: hidden; background: #fff5f5;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05); transition: transform 0.2s;
        }
        .card:hover { transform: translateY(-5px); }
        .card img { width: 100%; height: 220px; object-fit: cover; }
        .card-body { padding: 15px; }
        .card-body h3 { font-size: 18px; margin: 10px 0; }
        .price { font-weight: bold; color: #800000; margin: 8px 0; }
        .rating { color: #ffb400; font-size: 14px; }
        .add-btn {
            background: #800000; color: white; padding: 8px 14px; border-radius: 5px; border: none;
            cursor: pointer; font-size: 14px; float: right;
        }
        .add-btn:hover { background: #b30000; }
        .view-more { text-align: center; margin-top: 30px; }
        .view-more a {
            display: inline-block; padding: 10px 20px; border: 1px solid #ccc;
            border-radius: 5px; text-decoration: none; color: #333;
        }
        .view-more a:hover { background: #f2f2f2; }

        /* Footer */
        footer { background: #fff5f5; padding: 40px 60px; margin-top: 40px; }
        .footer-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; }
        .footer-logo { font-size: 20px; font-weight: bold; color: #800000; display: flex; align-items: center; }
        .footer-logo::before { content: ''; width: 22px; height: 22px; border-radius: 50%; background: #800000; margin-right: 10px; }
        .footer-links h4 { margin-bottom: 10px; }
        .footer-links a { display: block; color: #333; text-decoration: none; margin: 5px 0; }
        .footer-links a:hover { color: #800000; }
        .social-icons a { margin-right: 10px; color: #333; text-decoration: none; font-size: 18px; }
        .social-icons a:hover { color: #800000; }
        .copyright { text-align: center; margin-top: 30px; color: #666; font-size: 14px; }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav>
        <div class="logo">Lumea</div>
        <div class="nav-links">
            <a href="{{ route('landing') }}">Home</a>
            <a href="{{ route('products') }}">Products</a>
            <a href="#">About</a>
            <a href="#">Contact</a>
        </div>
        <a href="#products" class="shop-btn">Shop Now</a>
    </nav>

    <!-- Hero -->
    <section class="hero">
        <h1>Discover Premium <br><span>Quality Products</span></h1>
        <p>Experience exceptional shopping with our curated collection of premium products.<br>
           Quality, style, and value in every purchase.</p>
        <div class="buttons">
            <a href="#products" class="btn-primary">Shop Now</a>
            <a href="#" class="btn-secondary">Learn More</a>
        </div>
    </section>

    <!-- Products -->
    <section class="products" id="products">
        <h2>Featured Products</h2>
        <p>Discover our handpicked selection of premium products that combine quality,<br>
           style, and exceptional value.</p>
        <div class="grid">
            @foreach($products as $product)
                <div class="card">
                    <img src="{{ $product['images'][0] ?? 'https://via.placeholder.com/300' }}" alt="{{ $product['title'] }}">
                    <div class="card-body">
                        <h3>{{ $product['title'] }}</h3>
                        <div class="rating">⭐⭐⭐⭐☆ (4.5)</div>
                        <p class="price">${{ $product['price'] }}</p>
                        <button class="add-btn">Add to Cart</button>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="view-more">
            <a href="{{ route('products') }}">View All Products</a>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <div>
                <div class="footer-logo">MaroonShop</div>
                <p>Your trusted destination for quality products<br>with exceptional service.</p>
            </div>
            <div class="footer-links">
                <h4>Quick Links</h4>
                <a href="#">Home</a>
                <a href="#products">Products</a>
                <a href="#">About Us</a>
                <a href="#">Contact</a>
            </div>
            <div class="footer-links">
                <h4>Customer Service</h4>
                <a href="#">FAQ</a>
                <a href="#">Shipping Info</a>
                <a href="#">Returns</a>
                <a href="#">Support</a>
            </div>
            <div>
                <h4>Follow Us</h4>
                <div class="social-icons">
                    <a href="#">📘</a>
                    <a href="#">📷</a>
                    <a href="#">🐦</a>
                </div>
            </div>
        </div>
        <div class="copyright">
            © 2024 MaroonShop. All rights reserved.
        </div>
    </footer>
</body>
</html>
