
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect already logged-in users
if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] === true) {
    header("Location: dashboard.php");
    exit;
}

// Get login error
$error = $_SESSION["login_error"] ?? "";
unset($_SESSION["login_error"]);

// Preserve employee ID after failed login
$employeeId = $_POST["employee_id"] ?? "";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="theme-color" content="#0b1f38">

    <title>SSP | Vehicle Requisition Management System</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/login.css">

</head>

<body>

<div class="login-container">

    <!-- Background Decorations -->
    <div class="background-grid"></div>
    <div class="glow glow-one"></div>
    <div class="glow glow-two"></div>

    <!-- Main Login Card -->
    <main class="login-card">

        <!-- LEFT BRANDING PANEL -->
        <section class="login-brand">

            <div class="brand-content">

                <!-- Top Branding -->
                <div class="brand-top">

                    <div class="logo-wrapper">

                        <img
                            src="../assets/images/SAIL.png"
                            alt="SAIL Logo"
                            class="brand-logo"
                        >

                    </div>

                    <div class="brand-name">

                        <span class="brand-subtitle">
                            STEEL AUTHORITY OF INDIA LIMITED
                        </span>

                        <h2>SAIL</h2>

                        <span class="brand-location">
                            SALEM STEEL PLANT
                        </span>

                    </div>

                </div>

                <!-- Main Branding Content -->
                <div class="brand-main">

                    <span class="brand-label">
                        <span class="status-dot"></span>
                        OFFICIAL MANAGEMENT PORTAL
                    </span>

                    <h1>
                        Vehicle Requisition
                        <span>Management System</span>
                    </h1>

                    <div class="brand-divider"></div>

                    <p class="brand-description">
                        A centralized digital platform designed to
                        simplify official vehicle requests, streamline
                        approval workflows and manage transportation
                        operations efficiently.
                    </p>

                </div>

                <!-- Bottom Information -->
                <div class="brand-bottom">

                    <div class="brand-bottom-line"></div>

                    <div class="brand-bottom-content">

                        <div>
                            <span class="bottom-heading">SYSTEM</span>
                            <span class="bottom-value">VRMS PORTAL</span>
                        </div>

                        <div>
                            <span class="bottom-heading">ACCESS</span>
                            <span class="bottom-value">AUTHORIZED USERS</span>
                        </div>

                    </div>

                </div>

            </div>

            <!-- Decorative Shapes -->
            <div class="brand-circle circle-one"></div>
            <div class="brand-circle circle-two"></div>

        </section>


        <!-- RIGHT LOGIN PANEL -->
        <section class="login-form-section">

            <div class="form-content">

                <!-- Login Heading -->
                <div class="login-heading">

                    <div class="welcome-icon">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>

                    <span class="welcome-tag">
                        EMPLOYEE PORTAL
                    </span>

                    <h2>Welcome Back</h2>

                    <p>
                        Sign in to continue to your
                        vehicle management dashboard.
                    </p>

                </div>


                <!-- Login Form -->
                <form
                    action="../../backend/auth/login_process.php"
                    method="POST"
                    autocomplete="on"
                >

                    <!-- Employee ID -->
                    <div class="form-group">

                        <label for="employee_id">
                            Employee ID
                        </label>

                        <div class="input-wrapper">

                            <span class="field-icon">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="8" r="4"
                                        stroke="currentColor" stroke-width="1.7"/>
                                    <path d="M4 21C4 17.13 7.13 14 11 14H13C16.87 14 20 17.13 20 21"
                                        stroke="currentColor" stroke-width="1.7"
                                        stroke-linecap="round"/>
                                </svg>
                            </span>

                            <input
                                type="text"
                                id="employee_id"
                                name="employee_id"
                                placeholder="Enter your Employee ID"
                                value="<?php echo htmlspecialchars($employeeId, ENT_QUOTES, 'UTF-8'); ?>"
                                autocomplete="username"
                                required
                            >

                        </div>

                    </div>


                    <!-- Password -->
                    <div class="form-group">

                        <div class="label-row">

                            <label for="password">
                                Password
                            </label>

                            <span class="required-label">
                                REQUIRED
                            </span>

                        </div>

                        <div class="input-wrapper">

                            <span class="field-icon">

                                <svg viewBox="0 0 24 24" fill="none">
                                    <rect x="4" y="10" width="16" height="11" rx="2"
                                        stroke="currentColor" stroke-width="1.7"/>
                                    <path d="M8 10V7C8 4.79 9.79 3 12 3C14.21 3 16 4.79 16 7V10"
                                        stroke="currentColor" stroke-width="1.7"
                                        stroke-linecap="round"/>
                                    <circle cx="12" cy="15.5" r="1"
                                        fill="currentColor"/>
                                </svg>

                            </span>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                placeholder="Enter your password"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                class="show-password"
                                id="togglePassword"
                                aria-label="Show password"
                                aria-pressed="false"
                            >

                                <svg id="eyeIcon" viewBox="0 0 24 24" fill="none">

                                    <path d="M2 12S5.5 5 12 5S22 12 22 12S18.5 19 12 19S2 12 2 12Z"
                                        stroke="currentColor"
                                        stroke-width="1.7"/>

                                    <circle cx="12" cy="12" r="3"
                                        stroke="currentColor"
                                        stroke-width="1.7"/>

                                </svg>

                            </button>

                        </div>

                    </div>


                    <!-- Error Message -->
                    <?php if (!empty($error)) { ?>

                        <div class="login-message" role="alert">

                            <span class="error-icon">!</span>

                            <span>
                                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                            </span>

                        </div>

                    <?php } ?>


                    <!-- Login Button -->
                    <button type="submit" class="login-btn">

                        <span>Sign In to Dashboard</span>

                        <span class="button-arrow">

                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M5 12H19M12 5L19 12L12 19"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"/>
                            </svg>

                        </span>

                    </button>

                </form>


                <!-- Security Information -->
                <div class="security-note">

                    <div class="security-icon">

                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M12 22S20 18 20 11V5L12 2L4 5V11C4 18 12 22 12 22Z"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linejoin="round"/>
                            <path d="M9 12L11 14L15 10"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linecap="round"
                                stroke-linejoin="round"/>
                        </svg>

                    </div>

                    <div>
                        <strong>Secure Authentication</strong>
                        <p>Authorized employees only</p>
                    </div>

                </div>


                <!-- Footer -->
                <footer class="login-footer">

                    <p>
                        Vehicle Requisition Management System
                    </p>

                    <span>
                        SAIL · SALEM STEEL PLANT
                    </span>

                </footer>

            </div>

        </section>

    </main>


    <!-- Copyright -->
    <div class="page-copyright">
        © <?php echo date("Y"); ?> Salem Steel Plant. All rights reserved.
    </div>

</div>


<!-- PASSWORD VISIBILITY SCRIPT -->
<script>

document.addEventListener("DOMContentLoaded", function () {

    const passwordInput = document.getElementById("password");
    const togglePassword = document.getElementById("togglePassword");
    const eyeIcon = document.getElementById("eyeIcon");

    if (!passwordInput || !togglePassword || !eyeIcon) {
        return;
    }

    togglePassword.addEventListener("click", function () {

        const isPasswordHidden = passwordInput.type === "password";

        if (isPasswordHidden) {

            // SHOW PASSWORD
            passwordInput.type = "text";

            togglePassword.setAttribute("aria-label", "Hide password");
            togglePassword.setAttribute("aria-pressed", "true");

            eyeIcon.innerHTML = `
                <path d="M2 12S5.5 5 12 5S22 12 22 12S18.5 19 12 19S2 12 2 12Z"
                    stroke="currentColor"
                    stroke-width="1.7"/>

                <circle cx="12" cy="12" r="3"
                    stroke="currentColor"
                    stroke-width="1.7"/>

                <path d="M3 3L21 21"
                    stroke="currentColor"
                    stroke-width="1.7"
                    stroke-linecap="round"/>
            `;

        } else {

            // HIDE PASSWORD
            passwordInput.type = "password";

            togglePassword.setAttribute("aria-label", "Show password");
            togglePassword.setAttribute("aria-pressed", "false");

            eyeIcon.innerHTML = `
                <path d="M2 12S5.5 5 12 5S22 12 22 12S18.5 19 12 19S2 12 2 12Z"
                    stroke="currentColor"
                    stroke-width="1.7"/>

                <circle cx="12" cy="12" r="3"
                    stroke="currentColor"
                    stroke-width="1.7"/>
            `;

        }

    });

});

</script>

</body>
</html>
