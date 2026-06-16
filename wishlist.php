<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Wishlist - CelestialGems</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<style>
body{
background:#0b0e1a;
color:white;
}

.wishlist-card{
background:#111528;
border-radius:15px;
padding:15px;
transition:0.3s;
}

.wishlist-card:hover{
transform:translateY(-5px);
}

.price{
color:#ffd700;
font-weight:600;
}

.remove-btn{
color:red;
cursor:pointer;
}
</style>
</head>

<body>
 <?php include 'includes/navbar.php'; ?>
<div class="container py-5">

<h2 class="text-center mb-5">
<i class="bi bi-heart-fill text-danger"></i>
My Wishlist
</h2>

<div class="row g-4">

<div class="col-md-3">
<div class="wishlist-card">
<img src="images/bracelet-1.jpg" class="img-fluid mb-2">
<h5>Royal Ruby Bracelet</h5>
<p class="price">₹12,500</p>
<i class="bi bi-trash remove-btn"></i>
</div>
</div>

<div class="col-md-3">
<div class="wishlist-card">
<img src="images/ring-1.jpg" class="img-fluid mb-2">
<h5>Emerald Crown Ring</h5>
<p class="price">₹15,800</p>
<i class="bi bi-trash remove-btn"></i>
</div>
</div>

<div class="col-md-3">
<div class="wishlist-card">
<img src="images/necklace-1.jpg" class="img-fluid mb-2">
<h5>Ruby Heart Pendant</h5>
<p class="price">₹18,000</p>
<i class="bi bi-trash remove-btn"></i>
</div>
</div>

</div>

</div>
<?php include 'includes/footer.php'; ?>
</body>
</html>  