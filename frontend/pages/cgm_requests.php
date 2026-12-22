
<?php
// ==================================================
// SAIL - SALEM STEEL PLANT
// CGM PENDING VEHICLE REQUESTS - FRONTEND
// Backend: backend/requests/cgm_requests_backend.php
// Workflow: HOD → CGM → ED
// ==================================================

require_once __DIR__ . "/../../backend/requests/cgm_requests_backend.php";

// ==================================================
// 1. SAFE PAGE VALUES
// ==================================================

$name = $name ?? ($_SESSION["employee_name"] ?? "CGM");
$employeeId = $employeeId ?? ($_SESSION["employee_id"] ?? "");
$role = strtoupper(trim($_SESSION["role"] ?? "CGM"));

$totalPending = (int)($totalPending ?? 0);

$pendingRequests = is_array($pendingRequests ?? null)
    ? $pendingRequests
    : [];

$queryError = (bool)($queryError ?? false);

$cgmMessage = $cgmMessage ?? null;

$csrfToken = $_SESSION["csrf_token"] ?? "";

$initial = strtoupper(substr(trim((string)$name), 0, 1));
$initial = $initial !== "" ? $initial : "C";

$profileRole = "Chief General Manager";

// ==================================================
// 2. ACCESS CONTROL
// ==================================================

if ($role !== "CGM") {
    header("Location: dashboard.php");
    exit;
}

// ==================================================
// 3. FALLBACK HELPER FUNCTIONS
// ==================================================

if (!function_exists("cgmEscape")) {

    function cgmEscape($value)
    {
        return htmlspecialchars(
            (string)($value ?? ""),
            ENT_QUOTES | ENT_SUBSTITUTE,
            "UTF-8"
        );
    }
}

if (!function_exists("cgmFormatDate")) {

    function cgmFormatDate($value)
    {
        if (empty($value) || $value === "0000-00-00") {
            return "Not available";
        }

        $timestamp = strtotime((string)$value);

        return $timestamp !== false
            ? date("d M Y", $timestamp)
            : (string)$value;
    }
}

if (!function_exists("cgmFormatTime")) {

    function cgmFormatTime($value)
    {
        if (empty($value)) {
            return "Not available";
        }

        $timestamp = strtotime((string)$value);

        return $timestamp !== false
            ? date("h:i A", $timestamp)
            : (string)$value;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="theme-color" content="#0a1e35">

    <title>CGM Pending Requests | SAIL - Salem Steel Plant</title>

    <link rel="stylesheet" href="../assets/css/cgm_requests.css?v=12">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

</head>

<body>

<div class="dashboard-container">

    <!-- ==================================================
         SIDEBAR
    ================================================== -->

    <aside class="sidebar" id="sidebar">

        <!-- BRAND -->

        <div class="brand">

            <div class="brand-logo">

                <img src="../assets/images/SAIL.png" alt="SAIL Logo">

            </div>

            <div class="brand-text">

                <h2>SALEM STEEL PLANT</h2>

                <p>VEHICLE REQUISITION SYSTEM</p>

            </div>

        </div>

        <div class="sidebar-label">
            MAIN MENU
        </div>

        <!-- NAVIGATION -->

        <nav class="sidebar-nav">

            <!-- DASHBOARD -->

            <a href="dashboard.php" class="nav-link">

                <span class="nav-icon">

                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="3" y="3" width="8" height="8" rx="1.5"/>
                        <rect x="13" y="3" width="8" height="5" rx="1.5"/>
                        <rect x="13" y="10" width="8" height="11" rx="1.5"/>
                        <rect x="3" y="13" width="8" height="8" rx="1.5"/>
                    </svg>

                </span>

                <span>Dashboard</span>

            </a>

            <!-- VEHICLE REQUEST -->

            <a href="request.php" class="nav-link">

                <span class="nav-icon">

                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>

                </span>

                <span>Vehicle Request</span>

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

            <!-- CGM PANEL -->

            <div class="sidebar-role-divider"></div>

            <div class="sidebar-label">
                CGM PANEL
            </div>

            <a href="cgm_requests.php"
               class="nav-link active"
               aria-current="page">

                <span class="nav-icon">

                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M9 12l2 2 4-4"/>
                        <path d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4Z"/>
                    </svg>

                </span>

                <span>CGM Approval</span>

                <?php if ($totalPending > 0): ?>

                    <span class="nav-badge">

                        <?= cgmEscape($totalPending) ?>

                    </span>

                <?php endif; ?>

            </a>

        </nav>

        <!-- SIDEBAR PROFILE -->

        <div class="sidebar-bottom">

            <div class="admin-profile">

                <div class="profile-avatar">

                    <?= cgmEscape($initial) ?>

                </div>

                <div class="profile-details">

                    <strong><?= cgmEscape($name) ?></strong>

                    <span><?= cgmEscape($profileRole) ?></span>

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

                <span>Logout</span>

            </a>

        </div>

    </aside>

    <!-- MOBILE OVERLAY -->

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- ==================================================
         MAIN CONTENT
    ================================================== -->

    <main class="main-content">

        <!-- TOPBAR -->

        <header class="topbar">

            <div class="topbar-left">

                <button
                    class="menu-toggle"
                    id="menuToggle"
                    type="button"
                    aria-label="Toggle navigation"
                    aria-expanded="false"
                >

                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>

                </button>

                <div class="topbar-heading">

                    <p class="topbar-small">
                        SAIL - SALEM STEEL PLANT
                    </p>

                    <h2>CGM Pending Vehicle Requests</h2>

                </div>

            </div>

            <div class="topbar-right">

                <div class="admin-status">

                    <span class="status-dot"></span>

                    CGM

                </div>

                <div class="topbar-avatar" title="<?= cgmEscape($name) ?>">

                    <?= cgmEscape($initial) ?>

                </div>

            </div>

        </header>

        <!-- ==================================================
             PAGE CONTENT
        ================================================== -->

        <div class="page-content">

            <!-- PAGE HEADING -->

            <section class="page-heading">

                <div>

                    <span class="page-eyebrow">
                        APPROVAL MANAGEMENT
                    </span>

                    <h1>Pending Vehicle Requests</h1>

                    <p>
                        Review vehicle requisitions forwarded by HOD
                        and forward them to ED for final approval.
                    </p>

                </div>

                <a href="dashboard.php" class="back-button">

                    <span>←</span>

                    Dashboard

                </a>

            </section>

            <!-- FLASH MESSAGE -->

            <?php if (is_array($cgmMessage) && !empty($cgmMessage["text"])): ?>

                <?php

                $messageType = (
                    ($cgmMessage["type"] ?? "error") === "success"
                ) ? "success" : "error";

                ?>

                <div class="alert <?= cgmEscape($messageType) ?>" role="alert">

                    <span class="alert-icon">

                        <?= $messageType === "success" ? "✓" : "!" ?>

                    </span>

                    <span>

                        <?= cgmEscape($cgmMessage["text"]) ?>

                    </span>

                </div>

            <?php endif; ?>

            <!-- ==================================================
                 SUMMARY CARD
            ================================================== -->

            <section class="summary-card">

                <div class="summary-icon">

                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 8v4l3 2"/>
                        <circle cx="12" cy="12" r="9"/>
                    </svg>

                </div>

                <div class="summary-info">

                    <span>YOUR PENDING REQUESTS</span>

                    <strong><?= cgmEscape($totalPending) ?></strong>

                    <p>Requests waiting for your review</p>

                </div>

                <div class="summary-status">

                    <span class="status-dot"></span>

                    Pending Review

                </div>

            </section>

            <!-- ==================================================
                 REQUEST TABLE
            ================================================== -->

            <section class="requests-section">

                <div class="requests-header">

                    <div>

                        <h2>HOD Forwarded Requisitions</h2>

                        <p>
                            Requests assigned to Employee ID:
                            <?= cgmEscape($employeeId) ?>
                        </p>

                    </div>

                    <span class="record-count">

                        <?= cgmEscape($totalPending) ?> RECORDS

                    </span>

                </div>

                <!-- QUERY ERROR -->

                <?php if ($queryError): ?>

                    <div class="empty-state">

                        <div class="empty-icon">

                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 9v4m0 4h.01M10.3 3.9 2.8 17a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3l-7.5-13.1a2 2 0 0 0-3.4 0Z"/>
                            </svg>

                        </div>

                        <h3>Unable to Load Requests</h3>

                        <p>
                            An error occurred while retrieving pending requests.
                            Refresh the page or contact the administrator.
                        </p>

                    </div>

                <!-- REQUEST RECORDS -->

                <?php elseif ($totalPending > 0): ?>

                    <div class="table-wrapper">

                        <table class="requests-table">

                            <thead>

                                <tr>

                                    <th>Request Details</th>

                                    <th>Employee Details</th>

                                    <th>Travel Details</th>

                                    <th>Vehicle Details</th>

                                    <th>Purpose</th>

                                    <th>HOD Forwarded On</th>

                                    <th>Action</th>

                                </tr>

                            </thead>

                            <tbody>

                                <?php foreach ($pendingRequests as $request): ?>

                                    <?php

                                    // ==========================================
                                    // HOD FORWARDED DATE
                                    // ==========================================

                                    $forwardedAt = !empty(
                                        $request["hod_forwarded_at"]
                                    )
                                        ? date(
                                            "d M Y, h:i A",
                                            strtotime($request["hod_forwarded_at"])
                                        )
                                        : "Not available";

                                    // ==========================================
                                    // REQUEST DETAILS FOR MODAL
                                    // ==========================================

                                    $requestDetails = [

                                        "request_id" => (string)(
                                            $request["request_id"] ?? ""
                                        ),

                                        // EMPLOYEE NAME
                                        "employee_name" => (
                                            $request["employee_name"] ?? ""
                                        ),

                                        "employee_id" => (
                                            $request["employee_id"] ?? ""
                                        ),

                                        "hod_employee_id" => (
                                            $request["hod_employee_id"] ?? ""
                                        ),

                                        "ed_employee_id" => (
                                            $request["ed_employee_id"] ?? ""
                                        ),

                                        "department" => (
                                            $request["department"] ?? ""
                                        ),

                                        "type_of_use" => (
                                            $request["type_of_use"] ?? ""
                                        ),

                                        "approval_no" => (
                                            $request["approval_no"] ?? ""
                                        ),

                                        "vehicle_type" => (
                                            $request["vehicle_type"] ?? ""
                                        ),

                                        "reporting_place" => (
                                            $request["reporting_place"] ?? ""
                                        ),

                                        "destination" => (
                                            $request["destination"] ?? ""
                                        ),

                                        "travel_date" => cgmFormatDate(
                                            $request["travel_date"] ?? ""
                                        ),

                                        "travel_time" => cgmFormatTime(
                                            $request["travel_time"] ?? ""
                                        ),

                                        "duration" => (
                                            $request["duration"] ?? ""
                                        ),

                                        "passengers" => (
                                            $request["passengers"] ?? ""
                                        ),

                                        "purpose" => (
                                            $request["purpose"] ?? ""
                                        ),

                                        "request_date" => cgmFormatDate(
                                            $request["request_date"] ?? ""
                                        ),

                                        "request_time" => cgmFormatTime(
                                            $request["request_time"] ?? ""
                                        ),

                                        "hod_forwarded_at" => $forwardedAt

                                    ];

                                    $detailsJson = json_encode(
                                        $requestDetails,
                                        JSON_HEX_TAG |
                                        JSON_HEX_APOS |
                                        JSON_HEX_AMP |
                                        JSON_HEX_QUOT |
                                        JSON_INVALID_UTF8_SUBSTITUTE
                                    );

                                    if ($detailsJson === false) {
                                        $detailsJson = "{}";
                                    }

                                    ?>

                                    <tr>

                                        <!-- REQUEST DETAILS -->

                                        <td>

                                            <div class="request-id">

                                                Request #<?= cgmEscape(
                                                    $request["request_id"] ?? ""
                                                ) ?>

                                            </div>

                                            <span class="request-type">

                                                <?= cgmEscape(
                                                    $request["type_of_use"] ?? "Not specified"
                                                ) ?>

                                            </span>

                                            <?php if (!empty($request["approval_no"])): ?>

                                                <div class="small-detail">

                                                    Approval No:

                                                    <?= cgmEscape($request["approval_no"]) ?>

                                                </div>

                                            <?php endif; ?>

                                        </td>

                                        <!-- EMPLOYEE DETAILS -->

                                        <td>

                                            <strong class="table-primary">

                                                <?= cgmEscape(
                                                    $request["employee_id"] ?? ""
                                                ) ?>

                                            </strong>

                                            <span class="table-secondary">

                                                <?= cgmEscape(
                                                    $request["department"] ?? ""
                                                ) ?>

                                            </span>

                                        </td>

                                        <!-- TRAVEL DETAILS -->

                                        <td>

                                            <strong class="table-primary">

                                                <?= cgmEscape(
                                                    $request["reporting_place"] ?? ""
                                                ) ?>

                                            </strong>

                                            <span class="route-arrow">↓</span>

                                            <strong class="table-primary">

                                                <?= cgmEscape(
                                                    $request["destination"] ?? ""
                                                ) ?>

                                            </strong>

                                            <span class="table-secondary">

                                                <?= cgmEscape(
                                                    cgmFormatDate(
                                                        $request["travel_date"] ?? ""
                                                    )
                                                ) ?>

                                                at

                                                <?= cgmEscape(
                                                    cgmFormatTime(
                                                        $request["travel_time"] ?? ""
                                                    )
                                                ) ?>

                                            </span>

                                        </td>

                                        <!-- VEHICLE DETAILS -->

                                        <td>

                                            <span class="vehicle-tag">

                                                <?= cgmEscape(
                                                    $request["vehicle_type"] ?? ""
                                                ) ?>

                                            </span>

                                            <span class="table-secondary">

                                                <?= cgmEscape(
                                                    $request["duration"] ?? ""
                                                ) ?>

                                            </span>

                                            <span class="table-secondary">

                                                <?= cgmEscape(
                                                    $request["passengers"] ?? ""
                                                ) ?>

                                                Passengers

                                            </span>

                                        </td>

                                        <!-- PURPOSE -->

                                        <td>

                                            <div class="purpose-text">

                                                <?= cgmEscape(
                                                    $request["purpose"] ?? ""
                                                ) ?>

                                            </div>

                                        </td>

                                        <!-- HOD FORWARDED DATE -->

                                        <td>

                                            <?php if (!empty($request["hod_forwarded_at"])): ?>

                                                <strong class="table-primary">

                                                    <?= cgmEscape(
                                                        cgmFormatDate(
                                                            $request["hod_forwarded_at"]
                                                        )
                                                    ) ?>

                                                </strong>

                                                <span class="table-secondary">

                                                    <?= cgmEscape(
                                                        cgmFormatTime(
                                                            $request["hod_forwarded_at"]
                                                        )
                                                    ) ?>

                                                </span>

                                            <?php else: ?>

                                                <span class="table-secondary">
                                                    Not available
                                                </span>

                                            <?php endif; ?>

                                        </td>

                                        <!-- VIEW DETAILS -->

                                        <td>

                                            <button
                                                type="button"
                                                class="view-details-button"
                                                data-details="<?= cgmEscape($detailsJson) ?>"
                                            >

                                                <span>▣</span>

                                                View Details

                                            </button>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                <!-- EMPTY STATE -->

                <?php else: ?>

                    <div class="empty-state">

                        <div class="empty-icon">

                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M8 3h8l4 4v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1z"/>
                                <path d="M16 3v5h4M8 13h8M8 17h5"/>
                            </svg>

                        </div>

                        <h3>No Pending Requests</h3>

                        <p>
                            There are currently no vehicle requisitions forwarded
                            by HOD waiting for your review.
                        </p>

                        <a href="dashboard.php" class="empty-back-button">
                            Back to Dashboard
                        </a>

                    </div>

                <?php endif; ?>

            </section>

            <!-- FOOTER -->

            <footer class="dashboard-footer">

                <p>
                    © <?= date("Y") ?> SAIL - Salem Steel Plant.
                    Vehicle Requisition Management System.
                </p>

            </footer>

        </div>

    </main>

</div>

<!-- ==================================================
     REQUEST DETAILS MODAL
================================================== -->

<div class="modal-overlay"
     id="requestModalOverlay"
     aria-hidden="true">

    <div class="request-modal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="requestModalTitle">

        <!-- MODAL HEADER -->

        <div class="modal-header">

            <div>

                <span class="modal-eyebrow">
                    CGM APPROVAL REVIEW
                </span>

                <h2 id="requestModalTitle">
                    Vehicle Request Details
                </h2>

                <p id="modalRequestSubtitle">
                    Review the complete vehicle requisition before forwarding.
                </p>

            </div>

            <button
                type="button"
                class="modal-close"
                id="closeRequestModal"
                aria-label="Close modal"
            >
                &times;
            </button>

        </div>

        <div class="modal-body">

            <!-- REQUEST BANNER -->

            <div class="modal-request-banner">

                <div class="modal-request-icon">

                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M7 3h8l4 4v14H7z"/>
                        <path d="M15 3v5h4M10 13h6M10 17h6"/>
                    </svg>

                </div>

                <div class="modal-request-heading">

                    <span>VEHICLE REQUISITION</span>

                    <strong id="modalRequestNumber">
                        Request Details
                    </strong>

                </div>

                <span class="modal-pending-badge">
                    Pending Review
                </span>

            </div>

            <!-- ==================================================
                 01. EMPLOYEE INFORMATION
            ================================================== -->

            <section class="details-section">

                <h3>

                    <span class="section-number">01</span>

                    Employee Information

                </h3>

                <div class="details-grid">

                    <!-- EMPLOYEE NAME -->

                    <div class="detail-item">

                        <span>Employee Name</span>

                        <strong id="detailEmployeeName">—</strong>

                    </div>

                    <!-- EMPLOYEE ID -->

                    <div class="detail-item">

                        <span>Employee ID</span>

                        <strong id="detailEmployeeId">—</strong>

                    </div>

                    <!-- DEPARTMENT -->

                    <div class="detail-item">

                        <span>Department</span>

                        <strong id="detailDepartment">—</strong>

                    </div>

                    <!-- HOD EMPLOYEE ID -->

                    <div class="detail-item">

                        <span>HOD Employee ID</span>

                        <strong id="detailHodId">—</strong>

                    </div>

                    <!-- ED EMPLOYEE ID -->

                    <div class="detail-item">

                        <span>ED Employee ID</span>

                        <strong id="detailEdId">—</strong>

                    </div>

                </div>

            </section>

            <!-- ==================================================
                 02. REQUEST INFORMATION
            ================================================== -->

            <section class="details-section">

                <h3>

                    <span class="section-number">02</span>

                    Request Information

                </h3>

                <div class="details-grid">

                    <div class="detail-item">

                        <span>Type of Use</span>

                        <strong id="detailTypeOfUse">—</strong>

                    </div>

                    <div class="detail-item">

                        <span>Approval Number</span>

                        <strong id="detailApprovalNo">—</strong>

                    </div>

                    <div class="detail-item">

                        <span>Request Date</span>

                        <strong id="detailRequestDate">—</strong>

                    </div>

                    <div class="detail-item">

                        <span>Request Time</span>

                        <strong id="detailRequestTime">—</strong>

                    </div>

                </div>

            </section>

            <!-- ==================================================
                 03. TRAVEL INFORMATION
            ================================================== -->

            <section class="details-section">

                <h3>

                    <span class="section-number">03</span>

                    Travel Information

                </h3>

                <div class="travel-route">

                    <div class="route-location">

                        <span class="route-point start-point"></span>

                        <div>

                            <span>REPORTING PLACE</span>

                            <strong id="detailReportingPlace">—</strong>

                        </div>

                    </div>

                    <div class="route-connector"></div>

                    <div class="route-location">

                        <span class="route-point end-point"></span>

                        <div>

                            <span>DESTINATION</span>

                            <strong id="detailDestination">—</strong>

                        </div>

                    </div>

                </div>

                <div class="details-grid">

                    <div class="detail-item">

                        <span>Travel Date</span>

                        <strong id="detailTravelDate">—</strong>

                    </div>

                    <div class="detail-item">

                        <span>Travel Time</span>

                        <strong id="detailTravelTime">—</strong>

                    </div>

                </div>

            </section>

            <!-- ==================================================
                 04. VEHICLE INFORMATION
            ================================================== -->

            <section class="details-section">

                <h3>

                    <span class="section-number">04</span>

                    Vehicle Information

                </h3>

                <div class="details-grid">

                    <div class="detail-item">

                        <span>Vehicle Type</span>

                        <strong id="detailVehicleType">—</strong>

                    </div>

                    <div class="detail-item">

                        <span>Duration</span>

                        <strong id="detailDuration">—</strong>

                    </div>

                    <div class="detail-item">

                        <span>Number of Passengers</span>

                        <strong id="detailPassengers">—</strong>

                    </div>

                    <div class="detail-item">

                        <span>HOD Forwarded On</span>

                        <strong id="detailHodForwarded">—</strong>

                    </div>

                </div>

            </section>

            <!-- ==================================================
                 05. PURPOSE
            ================================================== -->

            <section class="details-section">

                <h3>

                    <span class="section-number">05</span>

                    Purpose of Journey

                </h3>

                <div class="purpose-box" id="detailPurpose">
                    —
                </div>

            </section>

        </div>

        <!-- ==================================================
             MODAL FOOTER
        ================================================== -->

        <div class="modal-footer">

            <p>
                Review all request details carefully. You can forward the requisition to ED or reject it.
            </p>

            <div class="modal-actions">

                <button
                    type="button"
                    class="cancel-modal-button"
                    id="cancelRequestModal"
                >
                    Cancel
                </button>

                <!-- REJECT REQUEST -->

                <form
                    method="POST"
                    action="cgm_requests.php"
                    id="rejectRequestForm"
                >

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= cgmEscape($csrfToken) ?>"
                    >

                    <input
                        type="hidden"
                        name="request_id"
                        id="rejectRequestId"
                        value=""
                    >

                    <input
                        type="hidden"
                        name="action"
                        value="reject"
                    >

                    <button
                        type="submit"
                        class="confirm-reject-button"
                        id="confirmRejectButton"
                    >

                        <span>✕</span>

                        Reject Request

                    </button>

                </form>

                <!-- FORWARD REQUEST TO ED -->

                <form
                    method="POST"
                    action="cgm_requests.php"
                    id="forwardRequestForm"
                >

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= cgmEscape($csrfToken) ?>"
                    >

                    <input
                        type="hidden"
                        name="request_id"
                        id="forwardRequestId"
                        value=""
                    >

                    <input
                        type="hidden"
                        name="action"
                        value="forward"
                    >

                    <button
                        type="submit"
                        class="confirm-forward-button"
                        id="confirmForwardButton"
                    >

                        <span>✓</span>

                        Confirm &amp; Forward to ED

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<!-- ==================================================
     JAVASCRIPT
================================================== -->

<script>

document.addEventListener("DOMContentLoaded", function () {

    // ==================================================
    // MOBILE SIDEBAR
    // ==================================================

    const menuToggle = document.getElementById("menuToggle");

    const sidebar = document.getElementById("sidebar");

    const sidebarOverlay = document.getElementById("sidebarOverlay");

    function openSidebar() {

        if (!sidebar || !sidebarOverlay || !menuToggle) return;

        sidebar.classList.add("open");

        sidebarOverlay.classList.add("show");

        document.body.classList.add("sidebar-open");

        menuToggle.setAttribute("aria-expanded", "true");

        menuToggle.classList.add("active");

    }

    function closeSidebar() {

        if (!sidebar || !sidebarOverlay || !menuToggle) return;

        sidebar.classList.remove("open");

        sidebarOverlay.classList.remove("show");

        document.body.classList.remove("sidebar-open");

        menuToggle.setAttribute("aria-expanded", "false");

        menuToggle.classList.remove("active");

    }

    if (menuToggle && sidebar && sidebarOverlay) {

        menuToggle.addEventListener("click", function () {

            sidebar.classList.contains("open")
                ? closeSidebar()
                : openSidebar();

        });

        sidebarOverlay.addEventListener("click", closeSidebar);

        sidebar.querySelectorAll(".nav-link, .logout-link").forEach(function (link) {

            link.addEventListener("click", function () {

                if (window.innerWidth <= 850) {
                    closeSidebar();
                }

            });

        });

        window.addEventListener("resize", function () {

            if (window.innerWidth > 850) {
                closeSidebar();
            }

        });

    }

    // ==================================================
    // REQUEST DETAILS MODAL
    // ==================================================

    const modalOverlay = document.getElementById("requestModalOverlay");

    const closeModalButton = document.getElementById("closeRequestModal");

    const cancelModalButton = document.getElementById("cancelRequestModal");

    const forwardRequestId = document.getElementById("forwardRequestId");

    const forwardRequestForm = document.getElementById("forwardRequestForm");

    const confirmForwardButton = document.getElementById("confirmForwardButton");

    const rejectRequestId = document.getElementById("rejectRequestId");

    const rejectRequestForm = document.getElementById("rejectRequestForm");

    const confirmRejectButton = document.getElementById("confirmRejectButton");

    let previousFocusedElement = null;

    // ==================================================
    // SET MODAL TEXT
    // ==================================================

    function setText(id, value) {

        const element = document.getElementById(id);

        if (!element) return;

        const text = (
            value === null || value === undefined
        ) ? "" : String(value).trim();

        element.textContent = text !== "" ? text : "—";

    }

    // ==================================================
    // OPEN REQUEST MODAL
    // ==================================================

    function openRequestModal(button) {

        let details;

        try {

            details = JSON.parse(button.dataset.details || "{}");

        } catch (error) {

            console.error(
                "Unable to read request details.",
                error
            );

            alert("Unable to read request details. Please refresh the page.");

            return;
        }

        if (!details || !details.request_id || !modalOverlay) {
            return;
        }

        previousFocusedElement = button;

        // REQUEST HEADER

        setText(
            "modalRequestNumber",
            "Request #" + details.request_id
        );

        setText(
            "modalRequestSubtitle",
            "Review Request #" + details.request_id +
            " before forwarding to ED."
        );

        // ==================================================
        // EMPLOYEE INFORMATION
        // ==================================================

        setText(
            "detailEmployeeName",
            details.employee_name
        );

        setText(
            "detailEmployeeId",
            details.employee_id
        );

        setText(
            "detailDepartment",
            details.department
        );

        setText(
            "detailHodId",
            details.hod_employee_id
        );

        setText(
            "detailEdId",
            details.ed_employee_id
        );

        // ==================================================
        // REQUEST INFORMATION
        // ==================================================

        setText(
            "detailTypeOfUse",
            details.type_of_use
        );

        setText(
            "detailApprovalNo",
            details.approval_no
        );

        setText(
            "detailRequestDate",
            details.request_date
        );

        setText(
            "detailRequestTime",
            details.request_time
        );

        // ==================================================
        // TRAVEL INFORMATION
        // ==================================================

        setText(
            "detailReportingPlace",
            details.reporting_place
        );

        setText(
            "detailDestination",
            details.destination
        );

        setText(
            "detailTravelDate",
            details.travel_date
        );

        setText(
            "detailTravelTime",
            details.travel_time
        );

        // ==================================================
        // VEHICLE INFORMATION
        // ==================================================

        setText(
            "detailVehicleType",
            details.vehicle_type
        );

        setText(
            "detailDuration",
            details.duration
        );

        setText(
            "detailPassengers",
            details.passengers
        );

        setText(
            "detailHodForwarded",
            details.hod_forwarded_at
        );

        // ==================================================
        // PURPOSE
        // ==================================================

        setText(
            "detailPurpose",
            details.purpose
        );

        // ==================================================
        // SET REQUEST ID FOR FORWARD AND REJECT ACTIONS
        // ==================================================

        if (forwardRequestId) {
            forwardRequestId.value = details.request_id;
        }

        if (rejectRequestId) {
            rejectRequestId.value = details.request_id;
        }

        if (confirmForwardButton) {

            confirmForwardButton.disabled = false;

            confirmForwardButton.innerHTML =
                "<span>✓</span> Confirm &amp; Forward to ED";

        }

        if (confirmRejectButton) {

            confirmRejectButton.disabled = false;

            confirmRejectButton.innerHTML =
                "<span>✕</span> Reject Request";

        }

        // SHOW MODAL

        modalOverlay.classList.add("active");

        modalOverlay.setAttribute("aria-hidden", "false");

        document.body.classList.add("modal-open");

        if (closeModalButton) {
            closeModalButton.focus();
        }

    }

    // ==================================================
    // CLOSE REQUEST MODAL
    // ==================================================

    function closeRequestModal() {

        if (!modalOverlay) return;

        modalOverlay.classList.remove("active");

        modalOverlay.setAttribute("aria-hidden", "true");

        document.body.classList.remove("modal-open");

        if (forwardRequestId) {
            forwardRequestId.value = "";
        }

        if (rejectRequestId) {
            rejectRequestId.value = "";
        }

        if (previousFocusedElement) {
            previousFocusedElement.focus();
        }

    }

    // ==================================================
    // VIEW DETAILS BUTTONS
    // ==================================================

    document.querySelectorAll(".view-details-button").forEach(function (button) {

        button.addEventListener("click", function () {

            openRequestModal(button);

        });

    });

    // ==================================================
    // CLOSE BUTTON
    // ==================================================

    if (closeModalButton) {

        closeModalButton.addEventListener(
            "click",
            closeRequestModal
        );

    }

    // ==================================================
    // CANCEL BUTTON
    // ==================================================

    if (cancelModalButton) {

        cancelModalButton.addEventListener(
            "click",
            closeRequestModal
        );

    }

    // ==================================================
    // CLICK OUTSIDE MODAL
    // ==================================================

    if (modalOverlay) {

        modalOverlay.addEventListener("click", function (event) {

            if (event.target === modalOverlay) {
                closeRequestModal();
            }

        });

    }

    // ==================================================
    // ESCAPE KEY
    // ==================================================

    document.addEventListener("keydown", function (event) {

        if (event.key === "Escape") {

            if (
                modalOverlay &&
                modalOverlay.classList.contains("active")
            ) {

                closeRequestModal();

            }

            closeSidebar();

        }

    });

    // ==================================================
    // CONFIRM FORWARD TO ED
    // ==================================================

    if (
        forwardRequestForm &&
        confirmForwardButton &&
        forwardRequestId
    ) {

        forwardRequestForm.addEventListener("submit", function (event) {

            const requestId = forwardRequestId.value;

            if (!requestId || !/^\d+$/.test(requestId)) {

                event.preventDefault();

                alert("Invalid request. Please select a request again.");

                return;
            }

            const confirmed = confirm(
                "Are you sure you want to forward Request #" +
                requestId +
                " to ED?"
            );

            if (!confirmed) {

                event.preventDefault();

                return;
            }

            confirmForwardButton.disabled = true;

            confirmForwardButton.textContent = "Forwarding...";

        });

    }

    // ==================================================
    // CONFIRM REJECT REQUEST
    // ==================================================

    if (
        rejectRequestForm &&
        confirmRejectButton &&
        rejectRequestId
    ) {

        rejectRequestForm.addEventListener("submit", function (event) {

            const requestId = rejectRequestId.value;

            if (!requestId || !/^\d+$/.test(requestId)) {

                event.preventDefault();

                alert("Invalid request. Please select a request again.");

                return;
            }

            const confirmed = confirm(
                "Are you sure you want to REJECT Request #" +
                requestId +
                "? This action cannot be undone."
            );

            if (!confirmed) {

                event.preventDefault();

                return;
            }

            confirmRejectButton.disabled = true;

            confirmRejectButton.textContent = "Rejecting...";

        });

    }

});

</script>

</body>
</html>
