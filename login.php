<?php

require_once "includes/header.php";

if ($is_logged_in) {
    header("Location: index.php");
    exit;
}

$status = $_GET["status"] ?? "";

?>

<style>

    .auth-section {
        min-height: 75vh;
        padding: 80px 20px;
        background: #f5f5f5;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .auth-box {
        width: 100%;
        max-width: 450px;
        background: #ffffff;
        padding: 45px 40px;
        border-radius: 8px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.08);
    }

    .auth-heading {
        text-align: center;
        margin-bottom: 30px;
    }

    .auth-heading span {
        color: #e50914;
        font-size: 12px;
        font-weight: bold;
        letter-spacing: 3px;
    }

    .auth-heading h1 {
        font-size: 30px;
        margin: 10px 0 5px;
    }

    .auth-heading p {
        color: #666666;
        font-size: 14px;
    }

    .auth-form .form-group {
        margin-bottom: 20px;
    }

    .auth-form label {
        display: block;
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .auth-form input {
        width: 100%;
        padding: 13px 15px;
        border: 1px solid #dddddd;
        border-radius: 5px;
        outline: none;
        font-family: inherit;
        font-size: 15px;
    }

    .auth-form input:focus {
        border-color: #e50914;
        box-shadow: 0 0 0 2px rgba(229,9,20,0.08);
    }

    .auth-form .btn {
        width: 100%;
        border: none;
        margin-top: 5px;
        font-size: 15px;
    }

    .auth-alert {
        margin-bottom: 20px;
        padding: 13px 15px;
        border-radius: 5px;
        font-size: 14px;
        border-left: 4px solid #e50914;
        background: #fdecec;
        color: #333333;
    }

    .auth-alert.success {
        border-left-color: #1a9c53;
        background: #e7f8ee;
    }

    .auth-switch {
        text-align: center;
        margin-top: 22px;
        font-size: 14px;
        color: #555555;
    }

    .auth-switch a {
        color: #e50914;
        font-weight: 600;
    }

    [data-theme="dark"] .auth-section {
        background: #101113;
    }

    [data-theme="dark"] .auth-box {
        background: #17181a;
    }

    [data-theme="dark"] .auth-heading h1 {
        color: #ececec;
    }

    [data-theme="dark"] .auth-heading p {
        color: #b3b3b3;
    }

    [data-theme="dark"] .auth-form label {
        color: #ececec;
    }

    [data-theme="dark"] .auth-form input {
        background: #1e1f21;
        color: #f2f2f2;
        border-color: #333333;
    }

    [data-theme="dark"] .auth-switch {
        color: #b3b3b3;
    }

</style>

<section class="auth-section">

    <div class="auth-box">

        <div class="auth-heading">
            <span>WELCOME BACK</span>
            <h1>Login to Your Account</h1>
            <p>Login to manage your immigration journey with us.</p>
        </div>

        <?php if ($status === "empty"): ?>
            <div class="auth-alert">Please fill all required fields.</div>
        <?php endif; ?>

        <?php if ($status === "invalid"): ?>
            <div class="auth-alert">Incorrect email or password.</div>
        <?php endif; ?>

        <?php if ($status === "registered"): ?>
            <div class="auth-alert success">Registration successful! Please login below.</div>
        <?php endif; ?>

        <?php if ($status === "loggedout"): ?>
            <div class="auth-alert success">You have been logged out successfully.</div>
        <?php endif; ?>

        <form class="auth-form" action="login_process.php" method="POST">

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>

            <button type="submit" class="btn">Login</button>

        </form>

        <div class="auth-switch">
            Don't have an account? <a href="register.php">Register here</a>
        </div>

    </div>

</section>

<?php require_once "includes/footer.php"; ?>
