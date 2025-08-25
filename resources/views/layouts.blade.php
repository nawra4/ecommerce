<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lumea</title>
    <style>
        /* Reset & Base Styles */
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; margin: 0; background: #fff; color: #333; line-height: 1.6; }

        /* Navigation */
        nav {
            display: flex; justify-content: space-between; align-items: center;
            padding: 15px 50px; background: white; border-bottom: 1px solid #eee;
            position: sticky; top: 0; z-index: 100;
        }
        .logo {
            font-size: 22px; font-weight: bold; color: #800000;
            display: flex; align-items: center;
        }
        .logo::before {
            content: ''; width: 20px; height: 20px; border-radius: 50%;
            background: #800000; margin-right: 8px;
        }
        .nav-links { display: flex; gap: 20px; }
        .nav-links a {
            text-decoration: none; color: #333; font-weight: 500;
            transition: color 0.3s ease;
        }
        .nav-links a:hover { color: #800000; }
        .shop-btn {
            background: #800000; color: white; padding: 8px 16px;
            border-radius: 5px; text-decoration: none; font-weight: bold;
            transition: background 0.3s ease;
        }
        .shop-btn:hover { background: #b30000; }

        /* Hero Section (for landing page) */
        .hero {
            padding: 80px 50px; text-align: center;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }
        .hero h1 {
            font-size: 3rem; margin: 0 0 20px 0; color: #333;
            font-weight: bold;
        }
        .hero p {
            font-size: 1.2rem; color: #666; margin-bottom: 30px;
            max-width: 600px; margin-left: auto; margin-right: auto;
        }
        .hero-buttons { display: flex; gap: 15px; justify-content: center; flex-wrap: wrap; }
        .btn-primary {
            background: #800000; color: white; padding: 12px 24px;
            text-decoration: none; border-radius: 5px; font-weight: bold;
            transition: background 0.3s ease;
        }
        .btn-primary:hover { background: #b30000; }
        .btn-secondary {
            background: transparent; color: #800000; padding: 12px 24px;
            text-decoration: none; border: 2px solid #800000; border-radius: 5px; font-weight: bold;
            transition: all 0.3s ease;
        }
        .btn-secondary:hover { background: #800000; color: white; }

        /* Products Section */
        .products-section { padding: 60px 50px; }
        .products-section h2 {
            font-size: 2.5rem; text-align: center; margin-bottom: 50px;
            color: #333;
        }
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px; max-width: 1200px; margin: 0 auto;
        }
        .product-card {
            background: white; border-radius: 10px; overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .product-image {
            width: 100%; height: 250px;
            background: linear-gradient(135deg, #f1f3f4 0%, #e1e5e9 100%);
            display: flex; align-items: center; justify-content: center;
            color: #666; font-size: 14px;
        }
        .product-info { padding: 20px; }
        .product-title {
            font-size: 1.2rem; font-weight: bold; margin: 0 0 10px 0;
            color: #333;
        }
        .product-price {
            font-size: 1.1rem; font-weight: bold; color: #800000;
            margin-bottom: 15px;
        }
        .product-description {
            color: #666; font-size: 0.9rem; margin-bottom: 15px;
            line-height: 1.5;
        }
        .add-to-cart {
            background: #800000; color: white; border: none;
            padding: 10px 20px; border-radius: 5px; cursor: pointer;
            font-weight: bold; width: 100%;
            transition: background 0.3s ease;
        }
        .add-to-cart:hover { background: #b30000; }

        /* Landing Page Specific */
        .section { padding: 60px 50px; }
        .section h2 {
            font-size: 2rem; text-align: center; margin-bottom: 40px;
            color: #333;
        }
        .features {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px; max-width: 800px; margin: 0 auto;
        }
        .feature { text-align: center; padding: 20px; }
        .feature-icon {
            width: 60px; height: 60px; margin: 0 auto 15px;
            background: #800000; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 24px; font-weight: bold;
        }

        /* Footer */
        footer {
            background: #333; color: white; text-align: center;
            padding: 40px 20px; margin-top: 60px;
        }
        .copyright { font-size: 0.9rem; color: #ccc; }

        /* Responsive Design */
        @media (max-width: 768px) {
            nav { padding: 15px 20px; }
            .hero { padding: 60px 20px; }
            .hero h1 { font-size: 2rem; }
            .section { padding: 40px 20px; }
            .products-section { padding: 40px 20px; }
            .nav-links { display: none; }
        }

        @media (max-width: 480px) {
            .hero-buttons { flex-direction: column; align-items: center; }
            .products-grid { grid-template-columns: 1fr; }
        }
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
        <a href="{{ route('products') }}" class="shop-btn">Shop Now</a>
    </nav>

    <!-- Content -->
    @yield('content')

    <!-- Footer -->
    <footer>
        <div class="copyright">
            © 2024 Lumea. All rights reserved.
        </div>
    </footer>
</body>
</html>
