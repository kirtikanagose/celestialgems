<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Our Collection - CelestialGems</title>
  <meta name="description" content="Browse our complete collection of astrological gemstones, bracelets, rings, necklaces and loose gemstones.">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<!-- PAGE HEADER -->
<div class="page-header">
  <div class="star-field" style="position:absolute;inset:0;opacity:0.2;"></div>
  <div style="position:relative;z-index:2;">
    <span class="section-label">Our Store</span>
    <h1 class="section-title mt-2">Complete <span class="text-gradient-gold">Collection</span></h1>
    <p class="section-desc">Explore our handpicked gemstones, jewelry and accessories — each certified and cosmically aligned.</p>
  </div>
</div>

<!-- FILTER TABS -->
<section class="py-5 bg-gradient-hero">
<div class="container py-4">

<div class="d-flex flex-wrap justify-content-center gap-2 mb-5 scroll-animate">
  <button class="btn-outline active" onclick="filterProducts('all', this)">All</button>
  <button class="btn-outline" onclick="filterProducts('bracelet', this)">Bracelets</button>
  <button class="btn-outline" onclick="filterProducts('necklace', this)">Necklaces</button>
  <button class="btn-outline" onclick="filterProducts('ring', this)">Rings</button>
  <button class="btn-outline" onclick="filterProducts('gemstone', this)">Gemstones</button>
</div>

<div class="row g-4" id="productGrid">

<!-- PRODUCT 1 -->
<div class="col-md-6 col-lg-4 product-item" data-category="bracelet">
<div class="card product-card scroll-animate">
<div class="card-img-wrapper">
<img src="images/bracelet-1.jpg" alt="Royal Ruby Bracelet">
<span class="product-tag">Bestseller</span>

<div class="product-overlay">
<button class="action-btn"><i class="bi bi-eye"></i></button>
<button class="action-btn wishlist-btn"><i class="bi bi-heart"></i></button>
<button class="action-btn"><i class="bi bi-bag"></i></button>
</div>

</div>
<div class="product-info">
<span class="category">Bracelet</span>
<h3>Royal Ruby Bracelet</h3>
<p class="price">₹12,500</p>
<p class="text-muted" style="font-size:0.8rem;">Handcrafted with natural ruby beads.</p>
</div>
</div>
</div>

<!-- PRODUCT 2 -->
<div class="col-md-6 col-lg-4 product-item" data-category="necklace">
<div class="card product-card scroll-animate">
<div class="card-img-wrapper">
<img src="images/necklace-1.jpg" alt="Ruby Heart Pendant">
<span class="product-tag">New</span>

<div class="product-overlay">
<button class="action-btn"><i class="bi bi-eye"></i></button>
<button class="action-btn wishlist-btn"><i class="bi bi-heart"></i></button>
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

<!-- PRODUCT 3 -->
<div class="col-md-6 col-lg-4 product-item" data-category="ring">
<div class="card product-card scroll-animate">
<div class="card-img-wrapper">
<img src="images/ring-1.jpg" alt="Emerald Crown Ring">
<span class="product-tag">Popular</span>

<div class="product-overlay">
<button class="action-btn"><i class="bi bi-eye"></i></button>
<button class="action-btn wishlist-btn"><i class="bi bi-heart"></i></button>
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
</div>
</section>

<?php include 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/js/main.js"></script>

<script>
function filterProducts(category, btn) {
document.querySelectorAll('.product-item').forEach(item => {
if (category === 'all' || item.dataset.category === category) {
item.style.display = '';
} else {
item.style.display = 'none';
}
});

document.querySelectorAll('.d-flex.flex-wrap .btn-outline').forEach(b => {
b.style.background = 'transparent';
b.style.color = 'var(--primary)';
});

btn.style.background = 'var(--primary)';
btn.style.color = 'var(--primary-fg)';
}
</script>

</body>
</html>