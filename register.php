<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - CelestialGems</title>
 

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<style>
body{
background:#0b0e1a;
color:white;
}

.auth-card{
background:#111528;
border-radius:15px;
padding:40px;
box-shadow:0 0 30px rgba(255,215,0,0.15);
}

.btn-gold{
background:linear-gradient(45deg,#d4af37,#ffd700);
border:none;
color:black;
font-weight:600;
}

.btn-gold:hover{
opacity:0.9;
}
</style>
</head>

<body>
 <?php include 'includes/navbar.php'; ?>
<div class="container d-flex justify-content-center align-items-center vh-100">
<div class="col-md-5">
<div class="auth-card">

<h3 class="text-center mb-4">
<i class="bi bi-gem"></i> Create Account
</h3>

<form>
<input type="text" class="form-control mb-3" placeholder="Full Name">
<input type="email" class="form-control mb-3" placeholder="Email">
<input type="password" class="form-control mb-3" placeholder="Password">
<input type="password" class="form-control mb-4" placeholder="Confirm Password">

<button class="btn btn-gold w-100">Register</button>

<p class="text-center mt-3">
Already have account? 
<a href="login.php" class="text-warning">Login</a>
</p>

</form>

</div>
</div>
</div>
<?php include 'includes/footer.php'; ?>
</body>
</html>