<?php
// ==================================================
// SAIL - SALEM STEEL PLANT
// ED FINAL VEHICLE REQUEST APPROVAL - FRONTEND
// HOD → CGM → ED
// ==================================================

require_once __DIR__ . "/../../backend/requests/ed_requests_backend.php";

// ==================================================
// 1. SAFE PAGE VALUES
// ==================================================

$name = $name ?? ($_SESSION["employee_name"] ?? "ED");
$employeeId = $employeeId ?? ($_SESSION["employee_id"] ?? "");

$totalPending = (int)($totalPending ?? 0);

$pendingRequests = is_array($pendingRequests ?? null)
    ? $pendingRequests
    : [];

$edMessage = $edMessage ?? null;

$queryError = (bool)($queryError ?? false);

$csrfToken = $_SESSION["csrf_token"] ?? "";

$initial = strtoupper(substr(trim((string)$name), 0, 1));
$initial = $initial !== "" ? $initial : "E";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="theme-color" content="#0a1e35">

    <title>ED Approval Requests | SAIL - Salem Steel Plant</title>

    <link rel="stylesheet" href="../assets/css/ed_requests.css?v=3">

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

        <div class="sidebar-brand">

            <div class="brand-logo">

                <img src="../assets/images/SAIL.png" alt="SAIL Logo">

            </div>

            <div class="brand-text">

                <h2>SALEM STEEL PLANT</h2>

                <p>VEHICLE REQUISITION SYSTEM</p>

            </div>

        </div>

        <nav class="sidebar-menu">

            <div class="sidebar-section-title">
                MAIN MENU
            </div>

            <!-- DASHBOARD -->

            <a href="dashboard.php" class="menu-link">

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

            <!-- VEHICLE REQUEST -->

            <a href="request.php" class="menu-link">

                <span class="menu-icon">

                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>

                </span>

                <span>Vehicle Request</span>

            </a>

            <!-- MY REQUESTS -->

            <a href="my_request.php" class="menu-link">

                <span class="menu-icon">

                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M7 3h8l4 4v14H7z"/>
                        <path d="M15 3v5h4M10 13h6M10 17h6"/>
                    </svg>

                </span>

                <span>My Requests</span>

            </a>

            <!-- APPROVAL STATUS -->

            <a href="my_request.php" class="menu-link">

                <span class="menu-icon">

                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="m8 12 2.5 2.5L16 9"/>
                    </svg>

                </span>

                <span>Approval Status</span>

            </a>

            <!-- ED PANEL -->

            <div class="sidebar-divider"></div>

            <div class="sidebar-section-title">
                ED PANEL
            </div>

            <a href="ed_requests.php"
               class="menu-link active"
               aria-current="page">

                <span class="menu-icon">

                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M9 12l2 2 4-4"/>
                        <path d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4Z"/>
                    </svg>

                </span>

                <span>ED Approval</span>

                <?php if ($totalPending > 0): ?>

                    <span class="nav-badge">
                        <?= e($totalPending) ?>
                    </span>

                <?php endif; ?>

            </a>

        </nav>

        <!-- SIDEBAR PROFILE -->

        <div class="sidebar-footer">

            <div class="user-info">

                <div class="user-avatar">

                    <?= e($initial) ?>

                </div>

                <div class="user-details">

                    <strong><?= e($name) ?></strong>

                    <span>Executive Director</span>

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

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- ==================================================
         MAIN CONTENT
    ================================================== -->

    <main class="main-content">

        <!-- TOPBAR -->

        <header class="topbar">

            <div class="topbar-left">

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

                <div class="topbar-heading">

                    <span class="topbar-subtitle">
                        SAIL - SALEM STEEL PLANT
                    </span>

                    <h2>ED Approval Requests</h2>

                </div>

            </div>

            <!-- TOPBAR PROFILE -->

            <div class="topbar-right">

                <div class="topbar-profile">

                    <div class="topbar-avatar">
                        <?= e($initial) ?>
                    </div>

                    <div class="topbar-user-info">

                        <strong><?= e($name) ?></strong>

                        <span>Executive Director</span>

                    </div>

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
                        FINAL APPROVAL MANAGEMENT
                    </span>

                    <h1>Pending Vehicle Requests</h1>

                    <p>
                        Review vehicle requisitions forwarded by CGM
                        and provide the final approval decision.
                    </p>

                </div>

                <a href="dashboard.php" class="back-button">

                    <span>←</span>

                    Dashboard

                </a>

            </section>

            <!-- FLASH MESSAGE -->

            <?php if (is_array($edMessage) && !empty($edMessage["text"])): ?>

                <?php

                $messageType = (
                    ($edMessage["type"] ?? "error") === "success"
                ) ? "success" : "error";

                ?>

                <div class="alert <?= e($messageType) ?>" role="alert">

                    <span class="alert-icon">

                        <?= $messageType === "success" ? "✓" : "!" ?>

                    </span>

                    <span>

                        <?= e($edMessage["text"]) ?>

                    </span>

                </div>

            <?php endif; ?>

            <!-- DATABASE QUERY ERROR -->

            <?php if ($queryError): ?>

                <div class="alert error" role="alert">

                    <span class="alert-icon">!</span>

                    <span>
                        Unable to load pending requests.
                        Please contact the administrator.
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

                    <strong><?= e($totalPending) ?></strong>

                    <p>
                        Requests waiting for your final decision
                    </p>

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

                        <h2>CGM Forwarded Requisitions</h2>

                        <p>
                            Requests assigned to Employee ID:
                            <?= e($employeeId) ?>
                        </p>

                    </div>

                    <span class="record-count">

                        <?= e($totalPending) ?> RECORDS

                    </span>

                </div>

                <!-- QUERY ERROR -->

                <?php if ($queryError): ?>

                    <div class="empty-state">

                        <div class="empty-icon">

                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 9v4m0 4h.01M10.3 3.9 2.8 17a2 2 0 0 0 1.7-3l-7.5-13.1a2 2 0 0 0-3.4 0Z"/>
                            </svg>

                        </div>

                        <h3>Unable to Load Requests</h3>

                        <p>
                            An error occurred while retrieving pending requests.
                            Please refresh the page or contact the administrator.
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

                                    <th>CGM Forwarded On</th>

                                    <th>Decision</th>

                                </tr>

                            </thead>

                            <tbody>

                                <?php foreach ($pendingRequests as $request): ?>

                                    <?php

                                    // ==========================================
                                    // CGM FORWARDED DATE
                                    // ==========================================

                                    $forwardedAt = formatDateTime(
                                        $request["cgm_forwarded_at"] ?? ""
                                    );

                                    // ==========================================
                                    // MODAL DATA
                                    // ==========================================

                                    $modalData = [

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

                                        "travel_date" => formatDate(
                                            $request["travel_date"] ?? ""
                                        ),

                                        "travel_time" => formatTime(
                                            $request["travel_time"] ?? ""
                                        ),

                                        "duration" => (
                                            $request["duration"] ?? ""
                                        ),

                                        "passengers" => (
                                            $request["passengers"] ?? ""
                                        ),

                                        "request_date" => formatDate(
                                            $request["request_date"] ?? ""
                                        ),

                                        "request_time" => formatTime(
                                            $request["request_time"] ?? ""
                                        ),

                                        "cgm_employee_id" => (
                                            $request["cgm_employee_id"] ?? ""
                                        ),

                                        "cgm_forwarded_at" => $forwardedAt,

                                        "purpose" => (
                                            $request["purpose"] ?? ""
                                        )

                                    ];

                                    $detailsJson = json_encode(
                                        $modalData,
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

                                                Request #<?= e(
                                                    $request["request_id"] ?? ""
                                                ) ?>

                                            </div>

                                            <span class="request-type">

                                                <?= e(
                                                    $request["type_of_use"] ?? ""
                                                ) ?>

                                            </span>

                                            <?php if (!empty($request["approval_no"])): ?>

                                                <div class="small-detail">

                                                    Approval No:

                                                    <?= e($request["approval_no"]) ?>

                                                </div>

                                            <?php endif; ?>

                                        </td>

                                        <!-- EMPLOYEE DETAILS -->

                                        <td>

                                            <strong class="table-primary">

                                                <?= e(
                                                    $request["employee_id"] ?? ""
                                                ) ?>

                                            </strong>

                                            <span class="table-secondary">

                                                <?= e(
                                                    $request["department"] ?? ""
                                                ) ?>

                                            </span>

                                        </td>

                                        <!-- TRAVEL DETAILS -->

                                        <td>

                                            <strong class="table-primary">

                                                <?= e(
                                                    $request["reporting_place"] ?? ""
                                                ) ?>

                                            </strong>

                                            <span class="route-arrow">↓</span>

                                            <strong class="table-primary">

                                                <?= e(
                                                    $request["destination"] ?? ""
                                                ) ?>

                                            </strong>

                                            <span class="table-secondary">

                                                <?= e(
                                                    formatDate(
                                                        $request["travel_date"] ?? ""
                                                    )
                                                ) ?>

                                                at

                                                <?= e(
                                                    formatTime(
                                                        $request["travel_time"] ?? ""
                                                    )
                                                ) ?>

                                            </span>

                                        </td>

                                        <!-- VEHICLE DETAILS -->

                                        <td>

                                            <span class="vehicle-tag">

                                                <?= e(
                                                    $request["vehicle_type"] ?? ""
                                                ) ?>

                                            </span>

                                            <span class="table-secondary">

                                                <?= e(
                                                    $request["duration"] ?? ""
                                                ) ?>

                                            </span>

                                            <span class="table-secondary">

                                                <?= e(
                                                    $request["passengers"] ?? ""
                                                ) ?>

                                                Passengers

                                            </span>

                                        </td>

                                        <!-- PURPOSE -->

                                        <td>

                                            <div class="purpose-text">

                                                <?= e(
                                                    $request["purpose"] ?? ""
                                                ) ?>

                                            </div>

                                        </td>

                                        <!-- CGM FORWARDED DATE -->

                                        <td>

                                            <strong class="table-primary">

                                                <?= e(
                                                    formatDate(
                                                        $request["cgm_forwarded_at"] ?? ""
                                                    )
                                                ) ?>

                                            </strong>

                                            <span class="table-secondary">

                                                <?= e(
                                                    formatTime(
                                                        $request["cgm_forwarded_at"] ?? ""
                                                    )
                                                ) ?>

                                            </span>

                                            <span class="table-secondary">

                                                CGM ID:

                                                <?= e(
                                                    $request["cgm_employee_id"] ?? ""
                                                ) ?>

                                            </span>

                                        </td>

                                        <!-- VIEW DETAILS -->

                                        <td>

                                            <button
                                                type="button"
                                                class="view-details-button"
                                                data-details="<?= e($detailsJson) ?>"
                                            >

                                                <span>◉</span>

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
                            There are currently no vehicle requisitions
                            forwarded by CGM waiting for your final decision.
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
     ED REQUEST DETAILS MODAL
================================================== -->

<div
    class="modal-overlay"
    id="requestModal"
    aria-hidden="true"
>

    <div
        class="request-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="modalTitle"
    >

        <!-- MODAL HEADER -->

        <div class="modal-header">

            <div>

                <span class="modal-eyebrow">
                    ED FINAL APPROVAL REVIEW
                </span>

                <h2 id="modalTitle">
                    Vehicle Request Details
                </h2>

                <p>
                    Review all request information before making your final decision.
                </p>

            </div>

            <button
                type="button"
                class="modal-close"
                id="closeRequestModal"
                aria-label="Close"
            >
                &times;
            </button>

        </div>

        <!-- MODAL BODY -->

        <div class="modal-body">

            <!-- REQUEST BANNER -->

            <div class="modal-request-banner">

                <div class="modal-request-icon">

                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M5 17h14l1-6-2-5H6l-2 5 1 6Z"/>
                        <path d="M4 11h16M7 17v2M17 17v2"/>
                        <circle cx="7.5" cy="14" r="1"/>
                        <circle cx="16.5" cy="14" r="1"/>
                    </svg>

                </div>

                <div class="modal-request-heading">

                    <span>VEHICLE REQUISITION</span>

                    <strong id="modalRequestNumber">
                        Request #—
                    </strong>

                </div>

                <span class="modal-pending-badge">
                    Pending ED Review
                </span>

            </div>

            <!-- ==================================================
                 EMPLOYEE & APPROVAL DETAILS
            ================================================== -->

            <section class="details-section">

                <h3>

                    <span class="section-number">01</span>

                    Employee & Approval Details

                </h3>

                <div
                    class="details-grid"
                    id="employeeDetailsGrid"
                ></div>

            </section>

            <!-- ==================================================
                 TRAVEL DETAILS
            ================================================== -->

            <section class="details-section">

                <h3>

                    <span class="section-number">02</span>

                    Travel Details

                </h3>

                <div class="travel-route">

                    <div class="route-location">

                        <span class="route-point start-point"></span>

                        <div>

                            <span>REPORTING PLACE</span>

                            <strong id="modalReportingPlace">—</strong>

                        </div>

                    </div>

                    <div class="route-connector"></div>

                    <div class="route-location">

                        <span class="route-point end-point"></span>

                        <div>

                            <span>DESTINATION</span>

                            <strong id="modalDestination">—</strong>

                        </div>

                    </div>

                </div>

                <div
                    class="details-grid"
                    id="travelDetailsGrid"
                ></div>

            </section>

            <!-- ==================================================
                 VEHICLE DETAILS
            ================================================== -->

            <section class="details-section">

                <h3>

                    <span class="section-number">03</span>

                    Vehicle Details

                </h3>

                <div
                    class="details-grid"
                    id="vehicleDetailsGrid"
                ></div>

            </section>

            <!-- ==================================================
                 APPROVAL ROUTING
            ================================================== -->

            <section class="details-section">

                <h3>

                    <span class="section-number">04</span>

                    Approval Routing

                </h3>

                <div
                    class="details-grid"
                    id="approvalDetailsGrid"
                ></div>

            </section>

            <!-- ==================================================
                 PURPOSE
            ================================================== -->

            <section class="details-section">

                <h3>

                    <span class="section-number">05</span>

                    Purpose of Journey

                </h3>

                <div
                    class="purpose-box"
                    id="modalPurpose"
                >
                    —
                </div>

            </section>

        </div>

        <!-- ==================================================
             MODAL FOOTER
        ================================================== -->

        <div class="modal-footer">

            <p>
                Select your final decision after reviewing the request details.
            </p>

            <div class="modal-actions">

                <button
                    type="button"
                    class="cancel-modal-button"
                    id="cancelModal"
                >
                    Cancel
                </button>

                <!-- APPROVE / REJECT FORM -->

                <form
                    method="POST"
                    action="ed_requests.php"
                    id="decisionForm"
                >

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e($csrfToken) ?>"
                    >

                    <input
                        type="hidden"
                        name="request_id"
                        id="modalRequestId"
                        value=""
                    >

                    <input
                        type="hidden"
                        name="action"
                        id="modalAction"
                        value=""
                    >

                    <div class="modal-decision-buttons">

                        <button
                            type="submit"
                            class="modal-reject-button"
                            id="confirmRejectButton"
                            data-action="reject"
                        >

                            <span>✕</span>

                            Confirm &amp; Reject

                        </button>

                        <button
                            type="submit"
                            class="modal-approve-button"
                            id="confirmApproveButton"
                            data-action="approve"
                        >

                            <span>✓</span>

                            Confirm &amp; Approve

                        </button>

                    </div>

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
    // SIDEBAR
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

            if (sidebar.classList.contains("open")) {
                closeSidebar();
            } else {
                openSidebar();
            }

        });

        sidebarOverlay.addEventListener("click", closeSidebar);

        sidebar.querySelectorAll(".menu-link, .logout-link").forEach(function (link) {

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
    // MODAL ELEMENTS
    // ==================================================

    const modal = document.getElementById("requestModal");

    const closeModalButton = document.getElementById("closeRequestModal");

    const cancelModalButton = document.getElementById("cancelModal");

    const modalRequestId = document.getElementById("modalRequestId");

    const modalAction = document.getElementById("modalAction");

    const modalRequestNumber = document.getElementById("modalRequestNumber");

    const reportingPlace = document.getElementById("modalReportingPlace");

    const destination = document.getElementById("modalDestination");

    const purpose = document.getElementById("modalPurpose");

    const employeeGrid = document.getElementById("employeeDetailsGrid");

    const travelGrid = document.getElementById("travelDetailsGrid");

    const vehicleGrid = document.getElementById("vehicleDetailsGrid");

    const approvalGrid = document.getElementById("approvalDetailsGrid");

    const decisionForm = document.getElementById("decisionForm");

    const approveButton = document.getElementById("confirmApproveButton");

    const rejectButton = document.getElementById("confirmRejectButton");

    let lastFocusedButton = null;

    let submitting = false;


    // ==================================================
    // SAFE VALUE
    // ==================================================

    function safeValue(value) {

        if (
            value === null ||
            value === undefined ||
            String(value).trim() === ""
        ) {

            return "Not available";

        }

        return String(value);

    }


    // ==================================================
    // ADD DETAIL TO MODAL
    // ==================================================

    function addDetail(container, label, value) {

        if (!container) return;

        const item = document.createElement("div");

        item.className = "detail-item";

        const labelElement = document.createElement("span");

        labelElement.textContent = label;

        const valueElement = document.createElement("strong");

        valueElement.textContent = safeValue(value);

        item.appendChild(labelElement);

        item.appendChild(valueElement);

        container.appendChild(item);

    }


    // ==================================================
    // CLEAR MODAL DETAILS
    // ==================================================

    function clearDetails() {

        employeeGrid.replaceChildren();

        travelGrid.replaceChildren();

        vehicleGrid.replaceChildren();

        approvalGrid.replaceChildren();

    }


    // ==================================================
    // OPEN MODAL
    // ==================================================

    function openModal(data, button) {

        if (!data || !data.request_id || !modal) {

            alert("Invalid vehicle request details.");

            return;

        }

        clearDetails();

        lastFocusedButton = button;

        submitting = false;

        modalRequestId.value = data.request_id;

        modalAction.value = "";

        modalRequestNumber.textContent =
            "Request #" + safeValue(data.request_id);

        reportingPlace.textContent =
            safeValue(data.reporting_place);

        destination.textContent =
            safeValue(data.destination);

        purpose.textContent =
            safeValue(data.purpose);


        // ==================================================
        // EMPLOYEE & APPROVAL DETAILS
        // ==================================================

        addDetail(
            employeeGrid,
            "Employee Name",
            data.employee_name
        );

        addDetail(
            employeeGrid,
            "Employee ID",
            data.employee_id
        );

        addDetail(
            employeeGrid,
            "Department",
            data.department
        );

        addDetail(
            employeeGrid,
            "Type of Use",
            data.type_of_use
        );

        addDetail(
            employeeGrid,
            "Approval Number",
            data.approval_no
        );


        // ==================================================
        // TRAVEL DETAILS
        // ==================================================

        addDetail(
            travelGrid,
            "Travel Date",
            data.travel_date
        );

        addDetail(
            travelGrid,
            "Travel Time",
            data.travel_time
        );

        addDetail(
            travelGrid,
            "Request Date",
            data.request_date
        );

        addDetail(
            travelGrid,
            "Request Time",
            data.request_time
        );


        // ==================================================
        // VEHICLE DETAILS
        // ==================================================

        addDetail(
            vehicleGrid,
            "Vehicle Type",
            data.vehicle_type
        );

        addDetail(
            vehicleGrid,
            "Duration",
            data.duration
        );

        addDetail(
            vehicleGrid,
            "Number of Passengers",
            data.passengers
        );


        // ==================================================
        // APPROVAL ROUTING
        // ==================================================

        addDetail(
            approvalGrid,
            "CGM Employee ID",
            data.cgm_employee_id
        );

        addDetail(
            approvalGrid,
            "CGM Forwarded On",
            data.cgm_forwarded_at
        );


        // ==================================================
        // RESET APPROVAL BUTTONS
        // ==================================================

        approveButton.disabled = false;

        rejectButton.disabled = false;

        approveButton.innerHTML =
            "<span>✓</span> Confirm &amp; Approve";

        rejectButton.innerHTML =
            "<span>✕</span> Confirm &amp; Reject";


        // ==================================================
        // SHOW MODAL
        // ==================================================

        modal.classList.add("active");

        modal.setAttribute("aria-hidden", "false");

        document.body.classList.add("modal-open");

        closeModalButton.focus();

    }


    // ==================================================
    // CLOSE MODAL
    // ==================================================

    function closeModal() {

        if (!modal || submitting) return;

        modal.classList.remove("active");

        modal.setAttribute("aria-hidden", "true");

        document.body.classList.remove("modal-open");

        modalRequestId.value = "";

        modalAction.value = "";

        if (lastFocusedButton) {
            lastFocusedButton.focus();
        }

    }


    // ==================================================
    // VIEW DETAILS BUTTONS
    // ==================================================

    document.querySelectorAll(".view-details-button").forEach(function (button) {

        button.addEventListener("click", function () {

            let data;

            try {

                data = JSON.parse(
                    button.dataset.details || "{}"
                );

            } catch (error) {

                console.error(
                    "Unable to read vehicle request details:",
                    error
                );

                alert(
                    "Unable to display request details. Please refresh the page."
                );

                return;

            }

            openModal(data, button);

        });

    });


    // ==================================================
    // CLOSE BUTTON
    // ==================================================

    if (closeModalButton) {

        closeModalButton.addEventListener(
            "click",
            closeModal
        );

    }


    // ==================================================
    // CANCEL BUTTON
    // ==================================================

    if (cancelModalButton) {

        cancelModalButton.addEventListener(
            "click",
            closeModal
        );

    }


    // ==================================================
    // CLICK OUTSIDE MODAL
    // ==================================================

    if (modal) {

        modal.addEventListener("click", function (event) {

            if (event.target === modal) {
                closeModal();
            }

        });

    }


    // ==================================================
    // APPROVE / REJECT ACTION
    // ==================================================

    if (decisionForm) {

        decisionForm.addEventListener("submit", function (event) {

            const submitter = event.submitter;

            const selectedAction =
                submitter?.dataset.action || modalAction.value;

            if (
                !["approve", "reject"].includes(selectedAction)
            ) {

                event.preventDefault();

                alert("Please select Approve or Reject.");

                return;

            }

            if (!modalRequestId.value) {

                event.preventDefault();

                alert("Invalid request. Please select a request again.");

                return;

            }

            if (submitting) {

                event.preventDefault();

                return;

            }

            const requestId = modalRequestId.value;

            const decisionText =
                selectedAction === "approve"
                    ? "APPROVE"
                    : "REJECT";

            const confirmed = confirm(
                "Are you sure you want to " +
                decisionText +
                " Request #" +
                requestId +
                "?"
            );

            if (!confirmed) {

                event.preventDefault();

                return;

            }

            // SET BACKEND ACTION

            modalAction.value = selectedAction;

            submitting = true;

            approveButton.disabled = true;

            rejectButton.disabled = true;

            if (selectedAction === "approve") {

                approveButton.textContent = "Processing...";

            } else {

                rejectButton.textContent = "Processing...";

            }

        });

    }


    // ==================================================
    // ESCAPE KEY
    // ==================================================

    document.addEventListener("keydown", function (event) {

        if (event.key === "Escape") {

            if (
                modal &&
                modal.classList.contains("active")
            ) {

                closeModal();

            }

            closeSidebar();

        }

    });

});

</script>

</body>
</html>