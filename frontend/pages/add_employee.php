<?php
// =============================================
// SAIL - SALEM STEEL PLANT
// ADD EMPLOYEE - FRONTEND
// =============================================

require_once __DIR__ . "/../../backend/requests/add_employee_backend.php";

function addEmployeeEscape($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Employee | VRMS - SAIL</title>

    <link rel="stylesheet" href="../assets/css/add_employee.css?v=103">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

<!-- =============================================
     HEADER
============================================= -->

<header class="header">

    <div class="header-inner">

        <div class="header-left">

            <div class="brand-logo">
                <img src="../assets/images/SAIL.png" alt="SAIL Logo">
            </div>

            <div class="brand-text">
                <h2>SAIL <span>- SALEM STEEL PLANT</span></h2>
                <p>Vehicle Requisition Management System</p>
            </div>

        </div>

        <a href="admin_dashboard.php" class="header-back">

            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M19 12H5M12 19L5 12L12 5"
                      stroke="currentColor"
                      stroke-width="2"
                      stroke-linecap="round"
                      stroke-linejoin="round"/>
            </svg>

            Back to Dashboard

        </a>

    </div>

</header>


<!-- =============================================
     MAIN CONTAINER
============================================= -->

<main class="container">

    <!-- PAGE HEADING -->

    <section class="page-heading">

        <div class="heading-icon">

            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">

                <path d="M16 21V19C16 16.8 14.2 15 12 15H5C2.8 15 1 16.8 1 19V21"
                      stroke="currentColor"
                      stroke-width="1.8"
                      stroke-linecap="round"/>

                <circle cx="8.5" cy="7" r="4"
                        stroke="currentColor"
                        stroke-width="1.8"/>

                <path d="M19 8V14M16 11H22"
                      stroke="currentColor"
                      stroke-width="1.8"
                      stroke-linecap="round"/>

            </svg>

        </div>

        <div class="heading-content">

            <span class="page-label">ADMINISTRATION</span>

            <h1>Add New Employee</h1>

            <p>
                Register a new employee and assign their system access role.
            </p>

        </div>

        <div class="heading-status">
            <span class="status-dot"></span>
            Employee Registration
        </div>

    </section>


    <!-- =============================================
         FORM CARD
    ============================================= -->

    <section class="form-card">

        <!-- FORM HEADER -->

        <div class="form-heading">

            <div class="form-heading-left">

                <div class="form-heading-icon">

                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">

                        <path d="M12 12C14.2 12 16 10.2 16 8S14.2 4 12 4 8 5.8 8 8 9.8 12 12 12Z"
                              stroke="currentColor"
                              stroke-width="1.8"/>

                        <path d="M5 21C5 17.7 8.1 15 12 15C15.9 15 19 17.7 19 21"
                              stroke="currentColor"
                              stroke-width="1.8"
                              stroke-linecap="round"/>

                        <path d="M19 5V11M16 8H22"
                              stroke="currentColor"
                              stroke-width="1.8"
                              stroke-linecap="round"/>

                    </svg>

                </div>

                <div>

                    <div class="form-overline">EMPLOYEE REGISTRATION</div>

                    <h2>Employee Information</h2>

                    <p>Enter the employee details below.</p>

                </div>

            </div>

            <span class="admin-badge">ADMIN ONLY</span>

        </div>


        <!-- FORM BODY -->

        <div class="form-body">

            <!-- MESSAGE -->

            <?php if ($message !== ""): ?>

                <div class="message <?= addEmployeeEscape($messageType) ?>">

                    <?php if ($messageType === "success"): ?>

                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">

                            <path d="M5 12L10 17L20 7"
                                  stroke="currentColor"
                                  stroke-width="2.3"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"/>

                        </svg>

                    <?php else: ?>

                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">

                            <circle cx="12" cy="12" r="9"
                                    stroke="currentColor"
                                    stroke-width="1.8"/>

                            <path d="M12 7V13M12 16.5V17"
                                  stroke="currentColor"
                                  stroke-width="2"
                                  stroke-linecap="round"/>

                        </svg>

                    <?php endif; ?>

                    <span><?= addEmployeeEscape($message) ?></span>

                </div>

            <?php endif; ?>


            <!-- EMPLOYEE FORM -->

            <form method="POST" action="" autocomplete="off">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= addEmployeeEscape($_SESSION["csrf_token"]) ?>"
                >

                <div class="form-grid">

                    <!-- EMPLOYEE ID -->

                    <div class="form-group">

                        <label for="employee_id">
                            Employee ID
                            <span>*</span>
                        </label>

                        <div class="input-wrapper">

                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">

                                <rect x="3" y="4" width="18" height="16" rx="2"
                                      stroke="currentColor" stroke-width="1.7"/>

                                <circle cx="9" cy="10" r="2.5"
                                        stroke="currentColor" stroke-width="1.7"/>

                                <path d="M5.5 17C6.2 15.5 7.4 14.8 9 14.8C10.6 14.8 11.8 15.5 12.5 17M15 9H18M15 13H18"
                                      stroke="currentColor"
                                      stroke-width="1.7"
                                      stroke-linecap="round"/>

                            </svg>

                            <input
                                type="text"
                                id="employee_id"
                                name="employee_id"
                                placeholder="Enter employee ID"
                                maxlength="50"
                                value="<?= addEmployeeEscape($_POST["employee_id"] ?? "") ?>"
                                required
                            >

                        </div>

                    </div>


                    <!-- EMPLOYEE NAME -->

                    <div class="form-group">

                        <label for="full_name">
                            Employee Name
                            <span>*</span>
                        </label>

                        <div class="input-wrapper">

                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">

                                <circle cx="12" cy="8" r="4"
                                        stroke="currentColor" stroke-width="1.7"/>

                                <path d="M4 21C4 16.6 7.6 14 12 14C16.4 14 20 16.6 20 21"
                                      stroke="currentColor"
                                      stroke-width="1.7"
                                      stroke-linecap="round"/>

                            </svg>

                            <input
                                type="text"
                                id="full_name"
                                name="full_name"
                                placeholder="Enter employee full name"
                                maxlength="100"
                                value="<?= addEmployeeEscape($_POST["full_name"] ?? "") ?>"
                                required
                            >

                        </div>

                    </div>


                    <!-- PASSWORD -->

                    <div class="form-group">

                        <label for="password">
                            Password
                            <span>*</span>
                        </label>

                        <div class="input-wrapper">

                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">

                                <rect x="4" y="10" width="16" height="11" rx="2"
                                      stroke="currentColor" stroke-width="1.7"/>

                                <path d="M8 10V7C8 4.8 9.8 3 12 3C14.2 3 16 4.8 16 7V10"
                                      stroke="currentColor"
                                      stroke-width="1.7"
                                      stroke-linecap="round"/>

                                <circle cx="12" cy="15" r="1"
                                        fill="currentColor"/>

                            </svg>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Minimum 8 characters"
                                minlength="8"
                                required
                            >

                            <button
                                type="button"
                                class="password-toggle"
                                id="togglePassword"
                                aria-label="Show password"
                            >

                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">

                                    <path d="M2 12S5.6 5 12 5S22 12 22 12S18.4 19 12 19S2 12 2 12Z"
                                          stroke="currentColor"
                                          stroke-width="1.7"/>

                                    <circle cx="12" cy="12" r="3"
                                            stroke="currentColor"
                                            stroke-width="1.7"/>

                                </svg>

                            </button>

                        </div>

                        <small class="field-hint">
                            Password must contain at least 8 characters.
                        </small>

                    </div>


                    <!-- ROLE -->

                    <div class="form-group">

                        <label for="role">
                            Employee Role
                            <span>*</span>
                        </label>

                        <div class="input-wrapper select-wrapper">

                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">

                                <path d="M12 3L14.5 8H20L16 12L17.5 18L12 15L6.5 18L8 12L4 8H9.5L12 3Z"
                                      stroke="currentColor"
                                      stroke-width="1.6"
                                      stroke-linejoin="round"/>

                            </svg>

                            <select id="role" name="role" required>

                                <option value="EMPLOYEE" <?= ($_POST["role"] ?? "EMPLOYEE") === "EMPLOYEE" ? "selected" : "" ?>>
                                    EMPLOYEE
                                </option>

                                <option value="HOD" <?= ($_POST["role"] ?? "") === "HOD" ? "selected" : "" ?>>
                                    HOD
                                </option>

                                <option value="CGM" <?= ($_POST["role"] ?? "") === "CGM" ? "selected" : "" ?>>
                                    CGM
                                </option>

                                <option value="ED" <?= ($_POST["role"] ?? "") === "ED" ? "selected" : "" ?>>
                                    ED
                                </option>
                                <option value="GARAGE"
    <?= ($_POST["role"] ?? "") === "GARAGE" ? "selected" : "" ?>>
    GARAGE
</option>

                            </select>

                        </div>

                    </div>


                    <!-- DEPARTMENT -->

                    <div class="form-group full-width">

                        <label for="department">
                            Department
                            <span>*</span>
                        </label>

                        <div class="input-wrapper">

                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">

                                <path d="M3 21H21M5 21V7L12 3L19 7V21"
                                      stroke="currentColor"
                                      stroke-width="1.7"
                                      stroke-linecap="round"
                                      stroke-linejoin="round"/>

                                <path d="M9 10H9.01M15 10H15.01M9 14H9.01M15 14H15.01M10 21V17H14V21"
                                      stroke="currentColor"
                                      stroke-width="1.7"
                                      stroke-linecap="round"/>

                            </svg>

                            <input
                                type="text"
                                id="department"
                                name="department"
                                placeholder="Example: IT, HR, Production"
                                maxlength="100"
                                value="<?= addEmployeeEscape($_POST["department"] ?? "") ?>"
                                required
                            >

                        </div>

                    </div>

                </div>


                <!-- FORM FOOTER -->

                <div class="form-footer">

                    <div class="required-note">
                        <span>*</span> Required fields
                    </div>

                    <button type="submit" class="submit-btn">

                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">

                            <path d="M12 5V19M5 12H19"
                                  stroke="currentColor"
                                  stroke-width="2"
                                  stroke-linecap="round"/>

                        </svg>

                        Add Employee

                    </button>

                </div>

            </form>

        </div>

    </section>


    <!-- SECURITY INFORMATION -->

    <div class="security-note">

        <div class="security-icon">

            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">

                <rect x="4" y="10" width="16" height="11" rx="2"
                      stroke="currentColor" stroke-width="1.7"/>

                <path d="M8 10V7C8 4.8 9.8 3 12 3C14.2 3 16 4.8 16 7V10"
                      stroke="currentColor"
                      stroke-width="1.7"
                      stroke-linecap="round"/>

            </svg>

        </div>

        <div>

            <h3>Secure Employee Registration</h3>

            <p>
                Employee passwords are securely hashed before being stored in the database.
                Only authorized administrators can register employees.
            </p>

        </div>

    </div>


    <!-- FOOTER -->

    <footer class="page-footer">

        <p>© <?= date("Y") ?> SAIL - Salem Steel Plant. All Rights Reserved.</p>

        <span>Vehicle Requisition Management System</span>

    </footer>

</main>


<!-- PASSWORD VISIBILITY SCRIPT -->

<script>

const passwordInput = document.getElementById("password");
const togglePassword = document.getElementById("togglePassword");

togglePassword.addEventListener("click", function () {

    const isPassword = passwordInput.type === "password";

    passwordInput.type = isPassword ? "text" : "password";

    togglePassword.setAttribute(
        "aria-label",
        isPassword ? "Hide password" : "Show password"
    );

});

</script>

</body>
</html>

<?php
$conn->close();
?>