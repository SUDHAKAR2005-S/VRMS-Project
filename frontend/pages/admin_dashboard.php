<?php
// ==================================================
// SAIL - SALEM STEEL PLANT
// ADMIN DASHBOARD FRONTEND
// ==================================================

require_once __DIR__ . "/../../backend/requests/admin_dashboard_backend.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | SAIL - Salem Steel Plant</title>

    <!-- ADMIN DASHBOARD CSS -->
    <link rel="stylesheet" href="../assets/css/admin_dashboard.css?v=5">

    <!-- GOOGLE FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

</head>

<body>

<div class="dashboard-layout">

    <!-- ==================================================
         SIDEBAR
    =================================================== -->

    <aside class="sidebar" id="sidebar">

        <!-- BRAND -->

        <div class="brand">

            <div class="brand-logo">

                <img src="../assets/images/SAIL.png"
                     alt="SAIL Logo">

            </div>

            <div class="brand-text">

                <h2>SAIL - SSP</h2>

                <p>Vehicle Management</p>

            </div>

        </div>


        <div class="sidebar-label">
            ADMIN MENU
        </div>


        <!-- SIDEBAR NAVIGATION -->

        <nav class="sidebar-nav">

            <!-- ADMIN DASHBOARD -->

            <a href="admin_dashboard.php"
               class="nav-link active">

                <span class="nav-icon">

                    <svg viewBox="0 0 24 24" aria-hidden="true">

                        <rect x="3" y="3" width="8" height="8" rx="1.5"/>

                        <rect x="13" y="3" width="8" height="5" rx="1.5"/>

                        <rect x="13" y="10" width="8" height="11" rx="1.5"/>

                        <rect x="3" y="13" width="8" height="8" rx="1.5"/>

                    </svg>

                </span>

                <span>Admin Dashboard</span>

            </a>


            <!-- CREATE REQUEST -->

            <a href="request.php" class="nav-link">

                <span class="nav-icon">

                    <svg viewBox="0 0 24 24" aria-hidden="true">

                        <path d="M12 5v14M5 12h14"/>

                    </svg>

                </span>

                <span>Create Request</span>

            </a>


            <!-- MY REQUESTS -->

            <a href="my_request.php" class="nav-link">

                <span class="nav-icon">

                    <svg viewBox="0 0 24 24" aria-hidden="true">

                        <path d="M7 3h8l4 4v14H7z"/>

                        <path d="M15 3v5h4M10 13h6M10 17h6"/>

                    </svg>

                </span>

                <span>My Requests</span>

            </a>


            <!-- APPROVAL STATUS -->

            <a href="my_request.php" class="nav-link">

                <span class="nav-icon">

                    <svg viewBox="0 0 24 24" aria-hidden="true">

                        <circle cx="12" cy="12" r="9"/>

                        <path d="m8 12 2.5 2.5L16 9"/>

                    </svg>

                </span>

                <span>Approval Status</span>

            </a>


            <!-- ADMINISTRATION -->

            <div class="sidebar-label secondary-label">
                ADMINISTRATION
            </div>


            <!-- MANAGE EMPLOYEES -->

            <a href="manage_employees.php" class="nav-link">

                <span class="nav-icon">

                    <svg viewBox="0 0 24 24" aria-hidden="true">

                        <path d="M16 20v-1.5a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4V20"/>

                        <circle cx="9.5" cy="7" r="3.5"/>

                        <path d="M17 11a3.5 3.5 0 0 0 0-7"/>

                        <path d="M17 14.5a4 4 0 0 1 4 4V20"/>

                    </svg>

                </span>

                <span>Manage Employees</span>

            </a>


            <!-- MANAGE VEHICLES -->

            <a href="manage_vehicles.php" class="nav-link">

                <span class="nav-icon">

                    <svg viewBox="0 0 24 24" aria-hidden="true">

                        <path d="m5 11 1.5-5h11L19 11"/>

                        <path d="M3 11h18v8H3z"/>

                        <path d="M6 19v2M18 19v2"/>

                        <circle cx="7" cy="15" r="1"/>

                        <circle cx="17" cy="15" r="1"/>

                    </svg>

                </span>

                <span>Manage Vehicles</span>

            </a>


            <!-- ADD EMPLOYEE -->

            <a href="add_employee.php" class="nav-link">

                <span class="nav-icon">

                    <svg viewBox="0 0 24 24" aria-hidden="true">

                        <circle cx="9" cy="8" r="4"/>

                        <path d="M2.5 21v-2a6.5 6.5 0 0 1 13 0v2"/>

                        <path d="M19 8v6M16 11h6"/>

                    </svg>

                </span>

                <span>Add Employee</span>

            </a>

        </nav>


        <!-- ==================================================
             SIDEBAR BOTTOM
        =================================================== -->

        <div class="sidebar-bottom">

            <!-- ADMIN PROFILE -->

            <div class="admin-profile">

                <div class="profile-avatar">

                    <?php echo adminEscape($avatarInitial); ?>

                </div>

                <div class="profile-details">

                    <strong>
                        <?php echo adminEscape($name); ?>
                    </strong>

                    <span>System Administrator</span>

                </div>

            </div>


            <!-- LOGOUT -->

            <a href="logout.php" class="logout-link">

                <span class="logout-icon">

                    <svg viewBox="0 0 24 24" aria-hidden="true">

                        <path d="M10 17l5-5-5-5M15 12H3"/>

                        <path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>

                    </svg>

                </span>

                Logout

            </a>

        </div>

    </aside>


    <!-- ==================================================
         MAIN CONTENT
    =================================================== -->

    <main class="main-content">


        <!-- ==================================================
             STICKY TOPBAR
        =================================================== -->

        <header class="topbar">

            <div class="topbar-left">

                <!-- MOBILE MENU BUTTON -->

                <button
                    class="menu-toggle"
                    id="menuToggle"
                    type="button"
                    aria-label="Toggle navigation"
                >

                    <svg viewBox="0 0 24 24" aria-hidden="true">

                        <path d="M4 6h16M4 12h16M4 18h16"/>

                    </svg>

                </button>


                <div>

                    <p class="topbar-small">
                        SAIL - SALEM STEEL PLANT
                    </p>

                    <h2>Admin Dashboard</h2>

                </div>

            </div>


            <!-- TOPBAR RIGHT -->

            <div class="topbar-right">

                <div class="admin-status">

                    <span class="status-dot"></span>

                    Administrator

                </div>

                <div class="topbar-avatar">

                    <?php echo adminEscape($avatarInitial); ?>

                </div>

            </div>

        </header>


        <!-- ==================================================
             CONTENT AREA
        =================================================== -->

        <div class="content-area">


            <!-- ==================================================
                 WELCOME BANNER
            =================================================== -->

            <section class="welcome-banner">

                <div class="welcome-content">

                    <span class="welcome-tag">
                        ADMIN CONTROL PANEL
                    </span>

                    <h1>
                        Welcome, <?php echo adminEscape($name); ?>!
                    </h1>

                    <p>
                        Monitor vehicle requisitions and track request
                        approvals across Salem Steel Plant.
                    </p>


                    <!-- ADMIN META INFORMATION -->

                    <div class="welcome-meta">

                        <span>

                            Employee ID:

                            <?php echo adminEscape($employeeId); ?>

                        </span>

                        <span>

                            Department:

                            <?php echo adminEscape($department); ?>

                        </span>

                    </div>

                </div>


                <!-- WELCOME DECORATION -->

                <div class="welcome-decoration">

                    <div class="decoration-circle circle-one"></div>

                    <div class="decoration-circle circle-two"></div>

                    <div class="decoration-icon">

                        <svg viewBox="0 0 24 24" aria-hidden="true">

                            <rect x="3" y="3" width="8" height="8" rx="1.5"/>

                            <rect x="13" y="3" width="8" height="5" rx="1.5"/>

                            <rect x="13" y="10" width="8" height="11" rx="1.5"/>

                            <rect x="3" y="13" width="8" height="8" rx="1.5"/>

                        </svg>

                    </div>

                </div>

            </section>


            <!-- ==================================================
                 PAGE HEADING
            =================================================== -->

            <section class="section-heading">

                <div>

                    <span class="section-eyebrow">
                        REQUEST OVERVIEW
                    </span>

                    <h2>Vehicle Request Statistics</h2>

                    <p>
                        Live summary of requests stored in the system.
                    </p>

                </div>


                <!-- REFRESH STATISTICS -->

                <a href="admin_dashboard.php"
                   class="refresh-button">

                    <svg viewBox="0 0 24 24" aria-hidden="true">

                        <path d="M20 7v5h-5"/>

                        <path d="M19 12a7 7 0 1 1-2-5"/>

                    </svg>

                    Refresh Statistics

                </a>

            </section>


            <!-- ==================================================
                 DATABASE ERROR
            =================================================== -->

            <?php if ($databaseError !== ""): ?>

                <div class="error-message">

                    <?php echo adminEscape($databaseError); ?>

                </div>

            <?php endif; ?>


            <!-- ==================================================
                 STATISTICS CARDS
            =================================================== -->

            <section class="stats-grid">


                <!-- TOTAL REQUESTS -->

                <a
                    href="all_requests.php"
                    class="stat-card total-card stat-card-link"
                    aria-label="View all vehicle requests"
                >

                    <div class="stat-top">

                        <div class="stat-icon">

                            <svg viewBox="0 0 24 24" aria-hidden="true">

                                <path d="M7 3h8l4 4v14H7z"/>

                                <path d="M15 3v5h4M10 13h6M10 17h6"/>

                            </svg>

                        </div>

                        <span class="stat-label">
                            ALL REQUESTS
                        </span>

                    </div>


                    <div class="stat-number">

                        <?php echo number_format($totalRequests); ?>

                    </div>

                    <h3>Total Requests</h3>

                    <p>All vehicle requests submitted</p>


                    <div class="stat-footer">

                        <span>Complete request overview</span>

                        <span class="footer-arrow">↗</span>

                    </div>

                </a>


                <!-- APPROVED REQUESTS -->

                <a
                    href="all_requests.php?status=approved"
                    class="stat-card approved-card stat-card-link"
                    aria-label="View approved vehicle requests"
                >

                    <div class="stat-top">

                        <div class="stat-icon">

                            <svg viewBox="0 0 24 24" aria-hidden="true">

                                <path d="m5 12 4 4L19 6"/>

                            </svg>

                        </div>

                        <span class="stat-label">
                            APPROVED
                        </span>

                    </div>


                    <div class="stat-number">

                        <?php echo number_format($approvedRequests); ?>

                    </div>

                    <h3>Approved Requests</h3>

                    <p>Requests approved successfully</p>


                    <div class="stat-footer">

                        <span>Successfully approved</span>

                        <span class="footer-arrow">↗</span>

                    </div>

                </a>


                <!-- PENDING REQUESTS -->

                <a
                    href="all_requests.php?status=pending"
                    class="stat-card pending-card stat-card-link"
                    aria-label="View pending vehicle requests"
                >

                    <div class="stat-top">

                        <div class="stat-icon">

                            <svg viewBox="0 0 24 24" aria-hidden="true">

                                <circle cx="12" cy="12" r="9"/>

                                <path d="M12 7v5l3 2"/>

                            </svg>

                        </div>

                        <span class="stat-label">
                            PENDING
                        </span>

                    </div>


                    <div class="stat-number">

                        <?php echo number_format($pendingRequests); ?>

                    </div>

                    <h3>Pending Requests</h3>

                    <p>Requests awaiting final decision</p>


                    <div class="stat-footer">

                        <span>Waiting for approval</span>

                        <span class="footer-arrow">↗</span>

                    </div>

                </a>


                <!-- REJECTED REQUESTS -->

                <a
                    href="all_requests.php?status=rejected"
                    class="stat-card rejected-card stat-card-link"
                    aria-label="View rejected vehicle requests"
                >

                    <div class="stat-top">

                        <div class="stat-icon">

                            <svg viewBox="0 0 24 24" aria-hidden="true">

                                <path d="m7 7 10 10M17 7 7 17"/>

                            </svg>

                        </div>

                        <span class="stat-label">
                            REJECTED
                        </span>

                    </div>


                    <div class="stat-number">

                        <?php echo number_format($rejectedRequests); ?>

                    </div>

                    <h3>Rejected Requests</h3>

                    <p>Requests that were rejected</p>


                    <div class="stat-footer">

                        <span>Not approved</span>

                        <span class="footer-arrow">↗</span>

                    </div>

                </a>


            </section>


            <!-- ==================================================
                 ADMIN INFORMATION
            =================================================== -->

            <section class="admin-info-section">


                <div class="section-heading info-heading">

                    <div>

                        <span class="section-eyebrow">
                            ACCOUNT DETAILS
                        </span>

                        <h2>Administrator Information</h2>

                    </div>

                </div>


                <div class="admin-info-grid">


                    <!-- ADMIN NAME -->

                    <div class="info-box">

                        <span class="info-label">
                            ADMIN NAME
                        </span>

                        <strong>
                            <?php echo adminEscape($name); ?>
                        </strong>

                    </div>


                    <!-- EMPLOYEE ID -->

                    <div class="info-box">

                        <span class="info-label">
                            EMPLOYEE ID
                        </span>

                        <strong>
                            <?php echo adminEscape($employeeId); ?>
                        </strong>

                    </div>


                    <!-- DEPARTMENT -->

                    <div class="info-box">

                        <span class="info-label">
                            DEPARTMENT
                        </span>

                        <strong>
                            <?php echo adminEscape($department); ?>
                        </strong>

                    </div>


                    <!-- ROLE -->

                    <div class="info-box">

                        <span class="info-label">
                            ACCOUNT ROLE
                        </span>

                        <strong class="role-badge">
                            ADMIN
                        </strong>

                    </div>


                </div>

            </section>


            <!-- ==================================================
                 FOOTER
            =================================================== -->

            <footer class="dashboard-footer">

                <p>
                    SAIL - Salem Steel Plant |
                    Vehicle Requisition Management System
                </p>

                <span>
                    Administrator Control Panel
                </span>

            </footer>


        </div>

    </main>

</div>


<!-- ==================================================
     MOBILE SIDEBAR OVERLAY
=================================================== -->

<div class="sidebar-overlay" id="sidebarOverlay"></div>


<!-- ==================================================
     JAVASCRIPT
=================================================== -->

<script>

document.addEventListener("DOMContentLoaded", function () {

    const sidebar = document.getElementById("sidebar");

    const menuToggle = document.getElementById("menuToggle");

    const overlay = document.getElementById("sidebarOverlay");


    // OPEN SIDEBAR

    function openSidebar() {

        sidebar.classList.add("open");

        overlay.classList.add("show");

    }


    // CLOSE SIDEBAR

    function closeSidebar() {

        sidebar.classList.remove("open");

        overlay.classList.remove("show");

    }


    // MENU BUTTON

    menuToggle.addEventListener("click", function () {

        if (sidebar.classList.contains("open")) {

            closeSidebar();

        } else {

            openSidebar();

        }

    });


    // CLOSE WHEN CLICKING OVERLAY

    overlay.addEventListener("click", closeSidebar);


    // CLOSE AFTER NAVIGATION

    sidebar.querySelectorAll(
        ".nav-link, .logout-link"
    ).forEach(function (link) {

        link.addEventListener("click", function () {

            if (window.innerWidth <= 850) {

                closeSidebar();

            }

        });

    });


    // ESCAPE KEY

    document.addEventListener("keydown", function (event) {

        if (event.key === "Escape") {

            closeSidebar();

        }

    });


    // WINDOW RESIZE

    window.addEventListener("resize", function () {

        if (window.innerWidth > 850) {

            closeSidebar();

        }

    });

});

</script>


</body>
</html>

<?php
// ==================================================
// CLOSE DATABASE CONNECTION
// ==================================================

if (isset($conn) && $conn instanceof mysqli) {

    $conn->close();

}
?>