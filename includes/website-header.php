<?php
if(!isset($pageTitle)){
    $pageTitle = "Laksh India Loan Services | Easy Loan Approval";
}

if(!isset($pageDescription)){
    $pageDescription = "Laksh India offers professional loan assistance for personal, business, home, car, education, mortgage, LAP and gold loans.";
}

$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle); ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageDescription); ?>">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#1296DB">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="public-assets/website.css">
</head>
<body>
<header class="site-header" id="top">
    <div class="top-strip">
        <div class="container top-strip-grid">
            <span><i class="fa-solid fa-phone"></i> +91 86990 01754</span>
            <span><i class="fa-solid fa-shield-halved"></i> Secure loan assistance</span>
            <span><i class="fa-solid fa-clock"></i> Mon-Sat, 10 AM - 6:30 PM</span>
        </div>
    </div>

    <div class="container nav-wrap">
        <a href="index.php" class="brand" aria-label="Laksh India home">
            <span class="brand-mark">LI</span>
            <span>
                <strong>Laksh India</strong>
                <small>Loan Services</small>
            </span>
        </a>

        <button class="mobile-nav-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false" aria-controls="main-navigation">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="main-nav" id="main-navigation" aria-label="Main navigation">
            <a href="index.php" class="<?= $currentPage == 'index.php' ? 'active' : ''; ?>">Home</a>
            <a href="services.php" class="<?= $currentPage == 'services.php' ? 'active' : ''; ?>">Services</a>
            <a href="about.php" class="<?= $currentPage == 'about.php' ? 'active' : ''; ?>">About</a>
            <a href="emi-calculator.php" class="<?= $currentPage == 'emi-calculator.php' ? 'active' : ''; ?>">EMI Calculator</a>
            <a href="contact.php" class="<?= $currentPage == 'contact.php' ? 'active' : ''; ?>">Contact</a>
        </nav>

        <div class="nav-actions">
            <a href="admin/index.php" class="nav-login">Login</a>
            <a href="apply.php" class="btn btn-primary nav-apply">Apply Now</a>
        </div>
    </div>
</header>
