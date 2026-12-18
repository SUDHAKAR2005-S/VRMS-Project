
<?php
// ==================================================
// SAIL - SALEM STEEL PLANT
// VEHICLE REQUISITION MANAGEMENT SYSTEM
// EMPLOYEE / HOD / CGM / ED DASHBOARD
// HOD REQUESTS SIDEBAR AND TOPBAR DESIGN
// ==================================================

require_once __DIR__ . "/../../backend/includes/auth_check.php";
require_once __DIR__ . "/../../backend/config/database.php";

date_default_timezone_set("Asia/Kolkata");

if (isset($conn)) {
    $conn->query("SET time_zone = '+05:30'");
}

// ==================================================
// SESSION DETAILS
// ==================================================

$name       = $_SESSION["employee_name"] ?? $_SESSION["name"] ?? "Employee";
$employeeId = trim($_SESSION["employee_id"] ?? "");
$role       = strtoupper(trim($_SESSION["role"] ?? "EMPLOYEE"));
$department = $_SESSION["department"] ?? "Not Assigned";

// ==================================================
// ROLE CHECKS
// ==================================================

$isAdmin = ($role === "ADMIN");
$isHod   = ($role === "HOD");
$isCgm   = ($role === "CGM");
$isEd    = ($role === "ED");

// ==================================================
// ADMIN REDIRECT
// ==================================================

if ($isAdmin) {
    header("Location: admin_dashboard.php");
    exit;
}

// ==================================================
// ESCAPE OUTPUT
// ==================================================

function e($value)
{
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        "UTF-8"
    );
}

// ==================================================
// PROFILE ROLE LABEL
// ==================================================

$profileRole = match ($role) {
    "HOD" => "Head of Department",
    "CGM" => "Chief General Manager",
    "ED"  => "Executive Director",
    default => "Employee"
};

// ==================================================
// PENDING COUNTS
// ==================================================

$hodPendingCount = 0;
$cgmPendingCount = 0;
$edPendingCount  = 0;

// ==================================================
// GET PENDING COUNT FUNCTION
// ==================================================

function getPendingCount($conn, $sql, $employeeId)
{
    $count = 0;

    $stmt = $conn->prepare($sql);

    if ($stmt) {

        $stmt->bind_param("s", $employeeId);

        if ($stmt->execute()) {

            $result = $stmt->get_result();

            if ($result) {

                $row = $result->fetch_assoc();

                $count = (int)($row["total"] ?? 0);
            }
        }

        $stmt->close();
    }

    return $count;
}

// ==================================================
// HOD PENDING REQUESTS
// ==================================================

if ($isHod && $employeeId !== "") {

    $sql = "
        SELECT COUNT(*) AS total
        FROM vehicle_requests
        WHERE hod_employee_id = ?
        AND hod_status = 'Pending'
    ";

    $hodPendingCount = getPendingCount(
        $conn,
        $sql,
        $employeeId
    );
}

// ==================================================
// CGM PENDING REQUESTS
// ==================================================

if ($isCgm && $employeeId !== "") {

    $sql = "
        SELECT COUNT(*) AS total
        FROM vehicle_requests
        WHERE cgm_employee_id = ?
        AND hod_status = 'Forwarded'
        AND cgm_status = 'Pending'
    ";

    $cgmPendingCount = getPendingCount(
        $conn,
        $sql,
        $employeeId
    );
}

// ==================================================
// ED PENDING REQUESTS
// ==================================================

if ($isEd && $employeeId !== "") {

    $sql = "
        SELECT COUNT(*) AS total
        FROM vehicle_requests
        WHERE ed_employee_id = ?
        AND cgm_status = 'Forwarded'
        AND ed_status = 'Pending'
    ";

    $edPendingCount = getPendingCount(
        $conn,
        $sql,
        $employeeId
    );
}

// ==================================================
// ROLE-BASED SERVICE COUNT
// ==================================================

$serviceCount = ($isHod || $isCgm || $isEd) ? 4 : 3;

// ==================================================
// USER INITIAL
// ==================================================

$initial = strtoupper(substr(trim((string)$name), 0, 1));

if ($initial === "") {
    $initial = "U";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0a1e35">

    <title>Dashboard | SAIL - Salem Steel Plant</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="../assets/css/dashboard.css?v=42">

</head>

<body>

<div class="dashboard-layout">

    <!-- ==================================================
         SIDEBAR
    ================================================== -->

    <aside class="sidebar" id="sidebar">

        <!-- BRAND -->

        <div class="sidebar-brand">

            <div class="brand-logo">

                <img
                    src="../assets/images/SAIL.png"
                    alt="SAIL Logo"
                >

            </div>

            <div class="brand-text">

                <h2>SALEM STEEL PLANT</h2>

                <p>VEHICLE REQUISITION SYSTEM</p>

            </div>

        </div>

        <!-- SIDEBAR NAVIGATION -->

        <nav class="sidebar-menu">

            <div class="sidebar-section-title">
                MAIN MENU
            </div>

            <!-- ==========================================
                 DASHBOARD
            ========================================== -->

            <a
                href="dashboard.php"
                class="menu-link active"
                aria-current="page"
            >

                <span class="menu-icon">

                    <svg viewBox="0 0 24 24" aria-hidden="true">

                        <rect x="3" y="3" width="8" height="8" rx="1.5"/>

                        <rect x="13" y="3" width="8" height="5" rx="1.5"/>

                        <rect x="13" y="10" width="8" height="11" rx="1.5"/>

                        <rect x="3" y="13" width="8" height="8" rx="1.5"/>

                    </svg>

                </span>

                <span>Dashboard</span>

            </a>

            <!-- ==========================================
                 VEHICLE REQUEST
            ========================================== -->

            <a href="request.php" class="menu-link">

                <span class="menu-icon">

                    <svg viewBox="0 0 24 24" aria-hidden="true">

                        <path d="M12 5v14M5 12h14"/>

                    </svg>

                </span>

                <span>Vehicle Request</span>

            </a>

            <!-- ==========================================
                 MY REQUESTS
            ========================================== -->

            <a href="my_request.php" class="menu-link">

                <span class="menu-icon">

                    <svg viewBox="0 0 24 24" aria-hidden="true">

                        <path d="M7 3h8l4 4v14H7z"/>

                        <path d="M15 3v5h4M10 13h6M10 17h6"/>

                    </svg>

                </span>

                <span>My Requests</span>

            </a>

            <!-- ==========================================
                 APPROVAL STATUS
            ========================================== -->

            <a href="my_request.php" class="menu-link">

                <span class="menu-icon">

                    <svg viewBox="0 0 24 24" aria-hidden="true">

                        <circle cx="12" cy="12" r="9"/>

                        <path d="m8 12 2.5 2.5L16 9"/>

                    </svg>

                </span>

                <span>Approval Status</span>

            </a>

            <!-- ==========================================
                 ROLE PANEL DIVIDER
            ========================================== -->

            <?php if ($isHod || $isCgm || $isEd): ?>

                <div class="sidebar-divider"></div>

            <?php endif; ?>

            <!-- ==========================================
                 HOD PANEL
            ========================================== -->

            <?php if ($isHod): ?>

                <div class="sidebar-section-title">
                    HOD PANEL
                </div>

                <a href="hod_requests.php" class="menu-link">

                    <span class="menu-icon">

                        <svg viewBox="0 0 24 24" aria-hidden="true">

                            <path d="M9 12l2 2 4-4"/>

                            <path d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4Z"/>

                        </svg>

                    </span>

                    <span>HOD Approval</span>

                    <?php if ($hodPendingCount > 0): ?>

                        <span class="nav-badge">
                            <?= e($hodPendingCount) ?>
                        </span>

                    <?php endif; ?>

                </a>

            <?php endif; ?>

            <!-- ==========================================
                 CGM PANEL
            ========================================== -->

            <?php if ($isCgm): ?>

                <div class="sidebar-section-title">
                    CGM PANEL
                </div>

                <a href="cgm_requests.php" class="menu-link">

                    <span class="menu-icon">

                         <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M9 12l2 2 4-4"/>
                        <path d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4Z"/>
                    </svg>
                    </span>

                    <span>CGM Approval</span>

                    <?php if ($cgmPendingCount > 0): ?>

                        <span class="nav-badge">
                            <?= e($cgmPendingCount) ?>
                        </span>

                    <?php endif; ?>

                </a>

            <?php endif; ?>

            <!-- ==========================================
                 ED PANEL
            ========================================== -->

            <?php if ($isEd): ?>

                <div class="sidebar-section-title">
                    ED PANEL
                </div>

                <a href="ed_requests.php" class="menu-link">

                    <span class="menu-icon">

                        <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M9 12l2 2 4-4"/>
                        <path d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4Z"/>
                    </svg>

                    </span>

                    <span>ED Approval</span>

                    <?php if ($edPendingCount > 0): ?>

                        <span class="nav-badge">
                            <?= e($edPendingCount) ?>
                        </span>

                    <?php endif; ?>

                </a>

            <?php endif; ?>

        </nav>

        <!-- ==========================================
             SIDEBAR PROFILE
        ========================================== -->

        <div class="sidebar-footer">

            <div class="user-info">

                <div class="user-avatar">
                    <?= e($initial) ?>
                </div>

                <div class="user-details">

                    <strong>
                        <?= e($name) ?>
                    </strong>

                    <span>
                        <?= e($profileRole) ?>
                    </span>

                </div>

            </div>

            <!-- LOGOUT -->

            <a href="logout.php" class="logout-link">

                <span class="menu-icon">

                    <svg viewBox="0 0 24 24" aria-hidden="true">

                        <path d="M10 17l5-5-5-5M15 12H3"/>

                        <path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>

                    </svg>

                </span>

                <span>Logout</span>

            </a>

        </div>

    </aside>

    <!-- MOBILE SIDEBAR OVERLAY -->

    <div
        class="sidebar-overlay"
        id="sidebarOverlay"
    ></div>

    <!-- ==================================================
         MAIN CONTENT
    ================================================== -->

    <main class="main-content">

        <!-- TOPBAR -->

        <header class="topbar">

            <div class="topbar-left">

                <!-- MOBILE MENU BUTTON -->

                <button
                    type="button"
                    class="menu-toggle"
                    id="menuToggle"
                    aria-label="Toggle navigation"
                    aria-expanded="false"
                >

                    <svg viewBox="0 0 24 24" aria-hidden="true">

                        <path d="M4 6h16M4 12h16M4 18h16"/>

                    </svg>

                </button>

                <!-- TOPBAR HEADING -->

                <div class="topbar-heading">

                    <span class="topbar-subtitle">
                        SAIL - SALEM STEEL PLANT
                    </span>

                    <h2>Dashboard</h2>

                </div>

            </div>

            <!-- TOPBAR PROFILE -->

            <div class="topbar-right">

                <div class="topbar-profile">

                    <div class="topbar-avatar">
                        <?= e($initial) ?>
                    </div>

                    <div class="topbar-user-info">

                        <strong>
                            <?= e($name) ?>
                        </strong>

                        <span>
                            <?= e($profileRole) ?>
                        </span>

                    </div>

                </div>

            </div>

        </header>

        <!-- ==================================================
             DASHBOARD CONTENT
        ================================================== -->

        <div class="content-area">

            <!-- ==========================================
                 WELCOME BANNER
            ========================================== -->

            <section class="welcome-banner">

                <div class="welcome-content">

                    <span class="welcome-tag">
                        EMPLOYEE PORTAL
                    </span>

                    <h1>
                        Welcome, <?= e($name) ?>!
                    </h1>

                    <p>
                        Welcome to the SAIL Salem Steel Plant Vehicle
                        Requisition Management System. Manage your
                        vehicle requisitions and monitor the approval
                        process through one centralized platform.
                    </p>

                    <div class="welcome-meta">

                        <span>
                            Employee ID:
                            <?= e($employeeId) ?>
                        </span>

                        <span>
                            Department:
                            <?= e($department) ?>
                        </span>

                    </div>

                </div>

                <!-- DECORATIVE ICON -->

                <div class="welcome-decoration" aria-hidden="true">

                    <div class="decoration-circle circle-one"></div>

                    <div class="decoration-circle circle-two"></div>

                    <div class="decoration-icon">

                        <svg viewBox="0 0 24 24" aria-hidden="true">

                            <rect x="3" y="3" width="8" height="8" rx="2"/>

                            <rect x="13" y="3" width="8" height="5" rx="2"/>

                            <rect x="13" y="10" width="8" height="11" rx="2"/>

                            <rect x="3" y="13" width="8" height="8" rx="2"/>

                        </svg>

                    </div>

                </div>

            </section>

            <!-- ==========================================
                 EMPLOYEE INFORMATION
            ========================================== -->

            <section class="employee-info-section">

                <div class="section-heading info-heading">

                    <div>

                        <span class="section-eyebrow">
                            ACCOUNT DETAILS
                        </span>

                        <h2>Employee Information</h2>

                        <p>
                            Your registered employee account details.
                        </p>

                    </div>

                </div>

                <div class="admin-info-grid">

                    <!-- EMPLOYEE NAME -->

                    <div class="info-box">

                        <span class="info-label">
                            EMPLOYEE NAME
                        </span>

                        <strong>
                            <?= e($name) ?>
                        </strong>

                    </div>

                    <!-- EMPLOYEE ID -->

                    <div class="info-box">

                        <span class="info-label">
                            EMPLOYEE ID
                        </span>

                        <strong>
                            <?= e($employeeId) ?>
                        </strong>

                    </div>

                    <!-- DEPARTMENT -->

                    <div class="info-box">

                        <span class="info-label">
                            DEPARTMENT
                        </span>

                        <strong>
                            <?= e($department) ?>
                        </strong>

                    </div>

                    <!-- ROLE -->

                    <div class="info-box">

                        <span class="info-label">
                            DESIGNATION / ROLE
                        </span>

                        <strong class="role-badge">
                            <?= e($role) ?>
                        </strong>

                    </div>

                </div>

            </section>

            <!-- ==========================================
                 QUICK ACCESS
            ========================================== -->

            <section class="quick-access-section">

                <div class="section-heading quick-heading">

                    <div>

                        <span class="section-eyebrow">
                            PORTAL SERVICES
                        </span>

                        <h2>Quick Access</h2>

                        <p>
                            Select a service to continue with your
                            vehicle management activities.
                        </p>

                    </div>

                    <div class="service-count">
                        <?= e($serviceCount) ?> Services
                    </div>

                </div>

                <div class="stats-grid services-grid">

                    <!-- ==================================
                         VEHICLE REQUEST
                    ================================== -->

                    <a
                        href="request.php"
                        class="stat-card total-card stat-card-link service-card"
                    >

                        <div class="stat-top">

                            <div class="stat-icon">

                                <svg viewBox="0 0 24 24" aria-hidden="true">

                                    <path d="m4 13 1.7-5.5A2 2 0 0 1 7.6 6h8.8a2 2 0 0 1 1.9 1.5L20 13"/>

                                    <path d="M3 13h18v5H3z"/>

                                    <path d="M5 18v2M19 18v2"/>

                                    <circle cx="7" cy="15.5" r="1"/>

                                    <circle cx="17" cy="15.5" r="1"/>

                                    <path d="M8 6l1-2h6l1 2"/>

                                </svg>

                            </div>

                            <span class="stat-label">
                                REQUISITION
                            </span>

                        </div>

                        <div class="stat-number service-number">
                            01
                        </div>

                        <h3>Vehicle Request</h3>

                        <p>
                            Create and submit a new vehicle requisition
                            for official use.
                        </p>

                        <div class="stat-footer">

                            <span>Create Request</span>

                            <span class="footer-arrow">↗</span>

                        </div>

                    </a>

                    <!-- ==================================
                         MY REQUESTS
                    ================================== -->

                    <a
                        href="my_request.php"
                        class="stat-card approved-card stat-card-link service-card"
                    >

                        <div class="stat-top">

                            <div class="stat-icon">

                                <svg viewBox="0 0 24 24" aria-hidden="true">

                                    <path d="M7 3h7l4 4v13.5a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 6 20V4.5A1.5 1.5 0 0 1 7.5 3Z"/>

                                    <path d="M14 3v5h4"/>

                                    <path d="M9 12h6M9 15.5h6"/>

                                    <path d="m9 19 1.5 1.5L14 17"/>

                                </svg>

                            </div>

                            <span class="stat-label">
                                REQUEST HISTORY
                            </span>

                        </div>

                        <div class="stat-number service-number">
                            02
                        </div>

                        <h3>My Requests</h3>

                        <p>
                            View your submitted vehicle requisitions
                            and request details.
                        </p>

                        <div class="stat-footer">

                            <span>View Requests</span>

                            <span class="footer-arrow">↗</span>

                        </div>

                    </a>

                    <!-- ==================================
                         APPROVAL STATUS
                    ================================== -->

                    <a
                        href="my_request.php"
                        class="stat-card pending-card stat-card-link service-card"
                    >

                        <div class="stat-top">

                            <div class="stat-icon">

                                <svg viewBox="0 0 24 24" aria-hidden="true">

                                    <circle cx="12" cy="12" r="9"/>

                                    <path d="m8 12.2 2.5 2.5L16.5 9"/>

                                    <path d="M12 7v1M12 16v1"/>

                                </svg>

                            </div>

                            <span class="stat-label">
                                TRACKING
                            </span>

                        </div>

                        <div class="stat-number service-number">
                            03
                        </div>

                        <h3>Approval Status</h3>

                        <p>
                            Track HOD, CGM and ED approval progress
                            for your requests.
                        </p>

                        <div class="stat-footer">

                            <span>Track Approval</span>

                            <span class="footer-arrow">↗</span>

                        </div>

                    </a>

                    <!-- ==================================
                         HOD APPROVAL
                    ================================== -->

                    <?php if ($isHod): ?>

                        <a
                            href="hod_requests.php"
                            class="stat-card rejected-card stat-card-link service-card"
                        >

                            <div class="stat-top">

                                <div class="stat-icon">

                                    <svg viewBox="0 0 24 24" aria-hidden="true">

                                        <circle cx="9" cy="8" r="3"/>

                                        <path d="M3.5 19v-1.5A4.5 4.5 0 0 1 8 13h2a4.5 4.5 0 0 1 4.5 4.5V19"/>

                                        <path d="m15 11 2 2 4-4"/>

                                    </svg>

                                </div>

                                <span class="stat-label">
                                    HOD APPROVAL
                                </span>

                            </div>

                            <div class="stat-number service-number">
                                <?= number_format($hodPendingCount) ?>
                            </div>

                            <h3>Pending Approvals</h3>

                            <p>
                                Review employee vehicle requests and
                                forward them to CGM.
                            </p>

                            <div class="stat-footer">

                                <span>Review Requests</span>

                                <span class="footer-arrow">↗</span>

                            </div>

                        </a>

                    <?php endif; ?>

                    <!-- ==================================
                         CGM REVIEW
                    ================================== -->

                    <?php if ($isCgm): ?>

                        <a
                            href="cgm_requests.php"
                            class="stat-card total-card stat-card-link service-card"
                        >

                            <div class="stat-top">

                                <div class="stat-icon">

                                    <svg viewBox="0 0 24 24" aria-hidden="true">

                                        <circle cx="5" cy="5" r="2"/>

                                        <circle cx="19" cy="19" r="2"/>

                                        <path d="M7 5h5a4 4 0 0 1 4 4v8"/>

                                        <path d="m12 13 4 4 4-4"/>

                                    </svg>

                                </div>

                                <span class="stat-label">
                                    CGM REVIEW
                                </span>

                            </div>

                            <div class="stat-number service-number">
                                <?= number_format($cgmPendingCount) ?>
                            </div>

                            <h3>HOD Forwarded Requests</h3>

                            <p>
                                Review requests forwarded by HOD and
                                send them to ED.
                            </p>

                            <div class="stat-footer">

                                <span>Review Requests</span>

                                <span class="footer-arrow">↗</span>

                            </div>

                        </a>

                    <?php endif; ?>

                    <!-- ==================================
                         ED FINAL APPROVAL
                    ================================== -->

                    <?php if ($isEd): ?>

                        <a
                            href="ed_requests.php"
                            class="stat-card approved-card stat-card-link service-card"
                        >

                            <div class="stat-top">

                                <div class="stat-icon">

                                    <svg viewBox="0 0 24 24" aria-hidden="true">

                                        <path d="M7 3h7l4 4v13.5a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 6 20V4.5A1.5 1.5 0 0 1 7.5 3Z"/>

                                        <path d="M14 3v5h4"/>

                                        <path d="m9 15 2 2 4-4"/>

                                    </svg>

                                </div>

                                <span class="stat-label">
                                    ED FINAL APPROVAL
                                </span>

                            </div>

                            <div class="stat-number service-number">
                                <?= number_format($edPendingCount) ?>
                            </div>

                            <h3>CGM Forwarded Requests</h3>

                            <p>
                                Review requests forwarded by CGM and
                                approve or reject them.
                            </p>

                            <div class="stat-footer">

                                <span>Review Requests</span>

                                <span class="footer-arrow">↗</span>

                            </div>

                        </a>

                    <?php endif; ?>

                </div>

            </section>

            <!-- ==========================================
                 FOOTER
            ========================================== -->

            <footer class="dashboard-footer">

                <p>
                    © <?= date("Y") ?> SAIL - Salem Steel Plant.
                    All Rights Reserved.
                </p>

                <span>
                    Vehicle Requisition Management System
                </span>

            </footer>

        </div>

    </main>

</div>

<!-- ==================================================
     JAVASCRIPT - MOBILE SIDEBAR
================================================== -->

<script>

document.addEventListener("DOMContentLoaded", function () {

    const sidebar = document.getElementById("sidebar");

    const menuToggle = document.getElementById("menuToggle");

    const overlay = document.getElementById("sidebarOverlay");

    if (!sidebar || !menuToggle || !overlay) {
        return;
    }

    // OPEN SIDEBAR

    function openSidebar() {

        sidebar.classList.add("open");

        overlay.classList.add("show");

        menuToggle.classList.add("active");

        document.body.classList.add("sidebar-open");

        menuToggle.setAttribute("aria-expanded", "true");
    }

    // CLOSE SIDEBAR

    function closeSidebar() {

        sidebar.classList.remove("open");

        overlay.classList.remove("show");

        menuToggle.classList.remove("active");

        document.body.classList.remove("sidebar-open");

        menuToggle.setAttribute("aria-expanded", "false");
    }

    // MENU BUTTON

    menuToggle.addEventListener("click", function () {

        if (sidebar.classList.contains("open")) {

            closeSidebar();

        } else {

            openSidebar();

        }

    });

    // CLICK OVERLAY TO CLOSE

    overlay.addEventListener("click", closeSidebar);

    // CLOSE AFTER CLICKING NAVIGATION LINKS

    sidebar.querySelectorAll(".menu-link, .logout-link").forEach(function (link) {

        link.addEventListener("click", function () {

            if (window.innerWidth <= 850) {
                closeSidebar();
            }

        });

    });

    // CLOSE SIDEBAR WHEN RESIZING TO DESKTOP

    window.addEventListener("resize", function () {

        if (window.innerWidth > 850) {
            closeSidebar();
        }

    });

    // ESCAPE KEY

    document.addEventListener("keydown", function (event) {

        if (event.key === "Escape") {
            closeSidebar();
        }

    });

});

</script>

</body>
</html>
