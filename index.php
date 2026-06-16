<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CelestialGems - Astrological Gemstones & Jewelry</title>
  <meta name="description" content="Discover authentic astrological gemstones, bracelets & jewelry. Expert astrologer guidance on which gem aligns with your destiny.">
  <meta name="author" content="ACETECH">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/css/style.css">
  <link rel="icon" href="../favicon.ico" type="image/x-icon">

</head>
<body>
 <?php include 'includes/navbar.php'; ?>
  <!-- ============= HERO ============= -->
  <section id="home" class="hero-section">
    <div class="hero-bg">
      <img src="images/hero-gems.jpg" alt="Precious gemstones collection">
      <div class="hero-overlay"></div>
    </div>
    <div class="hero-stars star-field"></div>
    <div class="hero-content">
      <div class="d-flex align-items-center justify-content-center gap-2 mb-3">
        <i class="bi bi-stars text-primary"></i>
        <span class="section-label" style="letter-spacing:0.3em;">Discover Your Cosmic Gemstone</span>
        <i class="bi bi-stars text-primary"></i>
      </div>
      <h1>
        <span>Where Stars Meet</span><br>
        <span class="text-gradient-gold">Precious Stones</span>
      </h1>
      <p>Unlock the power of celestial gemstones. Our expert astrologers guide you to the perfect stone that aligns with your destiny and transforms your energy.</p>
      <div class="d-flex flex-column flex-sm-row align-items-center justify-content-center gap-3">
        <a href="collection.php" class="btn-gold">Explore Collection</a>
        <a href="contact.php#chatbot" class="btn-outline">Ask Our Astrologer</a>
      </div>
    </div>
    <div class="scroll-indicator">
      <i class="bi bi-chevron-down text-primary" style="font-size:1.25rem;"></i>
    </div>
  </section>
  <!-- ============= FEATURED COLLECTION (preview) ============= -->
  <section id="collection-preview" class="py-5 bg-gradient-hero">
    <div class="container py-5">
      <div class="text-center mb-5 scroll-animate">
        <span class="section-label">Our Collection</span>
        <h2 class="section-title">Exquisite <span class="text-gradient-gold">Treasures</span></h2>
        <p class="section-desc">Each piece is carefully selected and energized by our expert astrologers for maximum cosmic benefit.</p>
      </div>
      <div class="row g-4">
        <div class="col-md-6 col-lg-4 scroll-animate">
          <div class="card product-card">
            <div class="card-img-wrapper">
              <img src="images/bracelet-1.jpg" alt="Royal Ruby Bracelet">
              <span class="product-tag">Bestseller</span>
              <div class="product-overlay">
                <button class="action-btn"><i class="bi bi-eye"></i></button>
                <button class="action-btn"><i class="bi bi-heart"></i></button>
                <button class="action-btn"><i class="bi bi-bag"></i></button>
              </div>
            </div>
            <div class="product-info">
              <span class="category">Bracelet</span>
              <h3>Royal Ruby Bracelet</h3>
              <p class="price">₹12,500</p>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-4 scroll-animate">
          <div class="card product-card">
            <div class="card-img-wrapper">
              <img src="images/necklace-1.jpg" alt="Ruby Heart Pendant">
              <span class="product-tag">New</span>
              <div class="product-overlay">
                <button class="action-btn"><i class="bi bi-eye"></i></button>
                <button class="action-btn"><i class="bi bi-heart"></i></button>
                <button class="action-btn"><i class="bi bi-bag"></i></button>
              </div>
            </div>
            <div class="product-info">
              <span class="category">Necklace</span>
              <h3>Ruby Heart Pendant</h3>
              <p class="price">₹18,000</p>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-4 scroll-animate">
          <div class="card product-card">
            <div class="card-img-wrapper">
              <img src="images/ring-1.jpg" alt="Emerald Crown Ring">
              <span class="product-tag">Popular</span>
              <div class="product-overlay">
                <button class="action-btn"><i class="bi bi-eye"></i></button>
                <button class="action-btn"><i class="bi bi-heart"></i></button>
                <button class="action-btn"><i class="bi bi-bag"></i></button>
              </div>
            </div>
            <div class="product-info">
              <span class="category">Ring</span>
              <h3>Emerald Crown Ring</h3>
              <p class="price">₹15,800</p>
            </div>
          </div>
        </div>
      </div>
      <div class="text-center mt-5 scroll-animate">
        <a href="collection.php" class="btn-gold">View Full Collection</a>
      </div>
    </div>
  </section>
  <!-- ============= WHY CHOOSE US (short) ============= -->
  <section class="py-5">
    <div class="container py-5">
      <div class="text-center mb-5 scroll-animate">
        <span class="section-label">Why CelestialGems</span>
        <h2 class="section-title">Trusted by <span class="text-gradient-gold">Thousands</span></h2>
      </div>
      <div class="row g-4 text-center">
        <div class="col-6 col-md-3 scroll-animate">
          <div class="stat-icon mx-auto mb-3"><i class="bi bi-clock text-primary" style="font-size:1.5rem;"></i></div>
          <h3 class="h2 fw-bold" style="color:var(--fg);">15+</h3>
          <p class="text-muted small">Years Experience</p>
        </div>
        <div class="col-6 col-md-3 scroll-animate">
          <div class="stat-icon mx-auto mb-3"><i class="bi bi-people text-primary" style="font-size:1.5rem;"></i></div>
          <h3 class="h2 fw-bold" style="color:var(--fg);">10,000+</h3>
          <p class="text-muted small">Happy Customers</p>
        </div>
        <div class="col-6 col-md-3 scroll-animate">
          <div class="stat-icon mx-auto mb-3"><i class="bi bi-gem text-primary" style="font-size:1.5rem;"></i></div>
          <h3 class="h2 fw-bold" style="color:var(--fg);">500+</h3>
          <p class="text-muted small">Gem Varieties</p>
        </div>
        <div class="col-6 col-md-3 scroll-animate">
          <div class="stat-icon mx-auto mb-3"><i class="bi bi-award text-primary" style="font-size:1.5rem;"></i></div>
          <h3 class="h2 fw-bold" style="color:var(--fg);">100%</h3>
          <p class="text-muted small">Certified Gems</p>
        </div>
      </div>
      <div class="text-center mt-5 scroll-animate">
        <a href="about.php" class="btn-outline">Learn More About Us</a>
      </div>
    </div>
  </section>
  <!-- ============= QUICK TESTIMONIAL ============= -->
  <section class="py-5 bg-gradient-hero">
    <div class="container py-5">
      <div class="text-center mb-5 scroll-animate">
        <span class="section-label">What Clients Say</span>
        <h2 class="section-title">Hear from <span class="text-gradient-gold">Our Clients</span></h2>
      </div>
      <div class="row g-4">
        <div class="col-md-4 scroll-animate">
          <div class="card testimonial-card">
            <span class="quote-icon">"</span>
            <div class="stars mb-3"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
            <p style="color:var(--fg); font-size:0.875rem; line-height:1.7;">"After wearing the Yellow Sapphire recommended by CelestialGems, my business grew 3x in just 6 months. The energy shift was remarkable!"</p>
            <h4 class="mt-4 mb-0" style="font-size:1rem;">Priya Sharma</h4>
            <small class="text-muted">Business Owner</small>
          </div>
        </div>
        <div class="col-md-4 scroll-animate">
          <div class="card testimonial-card">
            <span class="quote-icon">"</span>
            <div class="stars mb-3"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
            <p style="color:var(--fg); font-size:0.875rem; line-height:1.7;">"I was skeptical at first, but the Emerald stone they suggested improved my focus and communication at work. Got promoted within 4 months!"</p>
            <h4 class="mt-4 mb-0" style="font-size:1rem;">Rahul Verma</h4>
            <small class="text-muted">Software Engineer</small>
          </div>
        </div>
        <div class="col-md-4 scroll-animate">
          <div class="card testimonial-card">
            <span class="quote-icon">"</span>
            <div class="stars mb-3"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
            <p style="color:var(--fg); font-size:0.875rem; line-height:1.7;">"The Pearl pendant brought so much peace and emotional balance to my life. Their astrologer consultation was incredibly accurate and helpful."</p>
            <h4 class="mt-4 mb-0" style="font-size:1rem;">Anita Desai</h4>
            <small class="text-muted">Teacher</small>
          </div>
        </div>
      </div>
      <div class="text-center mt-5 scroll-animate">
        <a href="testimonials.php" class="btn-outline">Read All Reviews</a>
      </div>
    </div>
  </section>
  <?php include 'includes/footer.php'; ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="/js/main.js"></script>
</body>
</html>
