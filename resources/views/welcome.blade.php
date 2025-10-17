<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Kitchencware Appliances Shop</title>

  <link rel="stylesheet" href="{{ asset('css/welcome.css') }}" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body>
  <!-- Top thin bar -->
  <div class="topbar">
    <div class="topbar-inner">
      <div class="left">Welcome to Kitchencware</div>
      <div class="right">
        <span>Call: 12345678910</span>
      </div>
    </div>
  </div>

  <!-- Header -->
  <header class="header">
    <div class="header-inner">
      <div class="brand">
        <img src="{{ asset('images/logo.png') }}" alt="Kitchencware Logo" class="logo">
        <div class="brand-text">
          <div class="brand-title">Kitchencware</div>
          <div class="brand-sub">Appliances & Kitchenware</div>
        </div>
      </div>

      <nav class="nav">
        <a href="#">Home</a>
        <a href="#">Shop</a>
        <a href="#">Collections</a>
        <a href="#">Contact</a>
      </nav>

      <div class="header-actions">
        <div class="search">
          <select class="cat-select" aria-label="category">
            <option>All categories</option>
            <option>Cookware</option>
            <option>Small Appliances</option>
            <option>Utensils</option>
            <option>Storage</option>
          </select>
        </div>

        <div class="icons">
          <a class="icon-btn" href="#"><i class="fa fa-shopping-cart"></i><span class="cart-badge">$0.00</span></a>
        </div>
      </div>

      <div class="auth-links">
        <a href="/register" class="btn-auth register">Register</a>
        <a href="/login" class="btn-auth login">Login</a>
      </div>

    </div>
  </header>

  <!-- Hero -->
  <section class="hero">
    <div class="hero-inner">
      <div class="hero-left">
        <div class="eyebrow">NEW ARRIVAL</div>
        <h1>LogiCook Pro — Smart Induction Cooktop</h1>
        <p class="lead">Precision heat, smart controls and a slim profile — the perfect induction cooktop for modern kitchens.</p>

        <div class="hero-ctas">
          <a class="btn primary" href="#">Shop Now</a>
          <a class="btn ghost" href="#">Learn More</a>
        </div>
      </div>

      <div class="hero-right">
        <div class="hero-image-card">
          <img src="{{ asset('images/product/k1.jpg') }}" alt="Featured product" />
        </div>
      </div>
    </div>

    <div class="feature-pill" aria-hidden="true">
      <div class="feature">
        <i class="fa fa-truck"></i>
        <div>
          <strong>Free Delivery</strong>
          <small>Orders over $50</small>
        </div>
      </div>
      <div class="feature">
        <i class="fa fa-undo"></i>
        <div>
          <strong>30-Day Returns</strong>
          <small>Hassle-free</small>
        </div>
      </div>
      <div class="feature">
        <i class="fa fa-gift"></i>
        <div>
          <strong>Gift Wrapping</strong>
          <small>Available</small>
        </div>
      </div>
      <div class="feature">
        <i class="fa fa-headset"></i>
        <div>
          <strong>Support</strong>
          <small>Mon–Fri 9am–6pm</small>
        </div>
      </div>
    </div>
  </section>

  <!-- Category highlight -->
  <section class="categories">
    <div class="cat-card">
      <img src="{{ asset('images/product/k1.jpg') }}" alt="">
      <div class="cat-info">
        <h4>Cookware</h4>
        <p>Premium pots & pans</p>
      </div>
    </div>

    <div class="cat-card">
      <img src="{{ asset('images/product/k1.jpg') }}" alt="">
      <div class="cat-info">
        <h4>Small Appliances</h4>
        <p>Blenders, Toasters & more</p>
      </div>
    </div>

    <div class="cat-card">
      <img src="{{ asset('images/product/k1.jpg') }}" alt="">
      <div class="cat-info">
        <h4>Utensils</h4>
        <p>Tools for every cook</p>
      </div>
    </div>

    <div class="cat-card">
      <img src="{{ asset('images/product/k1.jpg') }}" alt="">
      <div class="cat-info">
        <h4>Storage</h4>
        <p>Organize with style</p>
      </div>
    </div>
  </section>

  <!-- Featured products -->
  <section class="featured-products">
    <div class="section-head">
      <h2>Featured Products</h2>
      <div class="section-sub">Top picks for your kitchen</div>
    </div>

    <div class="products-grid">
      <!-- repeat product card -->
      <article class="product-card">
        <div class="prod-thumb">
          <img src="{{ asset('images/product/k1.jpg') }}" alt="Product 1">
        </div>
        <div class="prod-body">
          <h3>Cast Iron Skillet 10"</h3>
          <div class="rating">★★★★☆</div>
          <div class="price"><span class="old">$39.00</span> <strong>$29.00</strong></div>
        </div>
        <button class="btn-add-cart"><i class="fa fa-cart-plus"></i> Add to Cart</button>
      </article>

      <article class="product-card">
        <div class="prod-thumb">
          <img src="{{ asset('images/product/k1.jpg') }}" alt="Product 2">
        </div>
        <div class="prod-body">
          <h3>Smart Blender X</h3>
          <div class="rating">★★★★★</div>
          <div class="price"><strong>$129.00</strong></div>
        </div>
        <button class="btn-add-cart"><i class="fa fa-cart-plus"></i> Add to Cart</button>
      </article>

      <article class="product-card">
        <div class="prod-thumb">
          <img src="{{ asset('images/product/k1.jpg') }}" alt="Product 3">
        </div>
        <div class="prod-body">
          <h3>Air Fryer Pro</h3>
          <div class="rating">★★★★☆</div>
          <div class="price"><strong>$99.00</strong></div>
        </div>
        <button class="btn-add-cart"><i class="fa fa-cart-plus"></i> Add to Cart</button>
      </article>

      <article class="product-card">
        <div class="prod-thumb">
          <img src="{{ asset('images/product/k1.jpg') }}" alt="Product 4">
        </div>
        <div class="prod-body">
          <h3>Precision Kettle</h3>
          <div class="rating">★★★★☆</div>
          <div class="price"><strong>$59.00</strong></div>
        </div>
        <button class="btn-add-cart"><i class="fa fa-cart-plus"></i> Add to Cart</button>
      </article>

      <article class="product-card">
        <div class="prod-thumb">
          <img src="{{ asset('images/product/k1.jpg') }}" alt="Product 5">
        </div>
        <div class="prod-body">
          <h3>Stainless Steel Mixer</h3>
          <div class="rating">★★★★★</div>
          <div class="price"><strong>$249.00</strong></div>
        </div>
        <button class="btn-add-cart"><i class="fa fa-cart-plus"></i> Add to Cart</button>
      </article>

      <article class="product-card">
        <div class="prod-thumb">
          <img src="{{ asset('images/product/k1.jpg') }}" alt="Product 6">
        </div>
        <div class="prod-body">
          <h3>Non-stick Pan Set</h3>
          <div class="rating">★★★★☆</div>
          <div class="price"><strong>$89.00</strong></div>
        </div>
        <button class="btn-add-cart"><i class="fa fa-cart-plus"></i> Add to Cart</button>
      </article>
      <!-- end repeat -->
    </div>
  </section>

  <!-- Footer -->
  <footer class="site-footer">
    <div class="footer-inner">
      <div class="footer-left">
        <img src="{{ asset('images/logo.png') }}" alt="logo" class="logo-footer">
        <p>© 2025 Kitchencware.</p>
      </div>

      <div class="footer-right">
        <div class="footer-links">
          <a href="#">About</a>
          <a href="#">Delivery</a>
          <a href="#">Contact</a>
          <a href="#">Privacy</a>
        </div>
      </div>
    </div>
  </footer>
</body>
</html>
