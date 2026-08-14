<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_page = basename($_SERVER['PHP_SELF']);
$is_logged_in = isset($_SESSION['user_id']);
$logged_in_user_name = $_SESSION['user_name'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>GlobalPath Immigration - Immigration & Visa Consultants</title>

    <link rel="stylesheet" href="css/style.css">
    <script>
    // Apply saved theme before paint to avoid a light/dark flash
    (function () {
        var saved = localStorage.getItem("theme");
        var theme = saved ? saved : (window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light");
        document.documentElement.setAttribute("data-theme", theme);
    })();
</script>
</head>

<body>

<header class="navbar">

    <div class="container nav-container">

        <a href="index.php" class="logo">
            Global<span>Path</span>
        </a>

        <nav>
            <a href="index.php" class="<?php echo ($current_page === 'index.php' || $current_page === '') ? 'active' : ''; ?>">Home</a>
            <a href="index.php#about">About</a>
            <a href="services.php" class="<?php echo ($current_page === 'services.php') ? 'active' : ''; ?>">Services</a>
            <a href="track.php">Track Application</a>
            <a href="index.php#faq">FAQ</a>
            <a href="index.php#contact">Contact</a>
        </nav>
<div class="nav-right">
            <button type="button" class="theme-toggle" id="themeToggle" aria-label="Toggle dark mode" title="Toggle dark / light mode">
                <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="4"></circle>
                    <line x1="12" y1="2" x2="12" y2="4"></line>
                    <line x1="12" y1="20" x2="12" y2="22"></line>
                    <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                    <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                    <line x1="2" y1="12" x2="4" y2="12"></line>
                    <line x1="20" y1="12" x2="22" y2="12"></line>
                    <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                    <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                </svg>
                <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                </svg>
            </button>

            <?php if ($is_logged_in): ?>

                <span class="nav-user">
                    Hi, <?php echo htmlspecialchars($logged_in_user_name); ?>
                </span>

                <a href="logout.php" class="nav-btn btn-outline">
                    Logout
                </a>

            <?php else: ?>

                <a href="login.php" class="nav-btn btn-outline">
                    Login
                </a>

            <?php endif; ?>

        <a href="index.php#contact" class="nav-btn">
            Get Consultation
        </a>

    </div>

</header>
