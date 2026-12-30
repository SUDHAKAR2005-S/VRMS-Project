
<?php
// =============================================
// SAIL VRMS - APPROVAL STATUS FRONTEND
// HOD → CGM → ED → AUTO GARAGE
// =============================================

require_once __DIR__ . "/../../backend/requests/approval_status_backend.php";

// =============================================
// AUTO GARAGE TIMELINE STATUS
// =============================================

$garageIsAssigned = !empty($garageAssignment) && empty($garageQueryError);

$garageEdApproved =
    strtolower(trim((string)($edStatus ?? ""))) === "approved" ||
    strtolower(trim((string)($overallStatus ?? ""))) === "approved";

$garageWorkflowRejected =
    !empty($hodIsRejected) ||
    !empty($cgmIsRejected) ||
    !empty($edIsRejected);

if (!empty($garageQueryError)) {

    $garageTimelineClass = "pending";
    $garageTimelineStatus = "Unavailable";
    $garageTimelineBadgeClass = "pending";
    $garageTimelineIcon = "fa-triangle-exclamation";
    $garageTimelineMessage = "Vehicle assignment information could not be loaded. Please contact the system administrator.";

} elseif ($garageIsAssigned) {

    $garageTimelineClass = "assigned";
    $garageTimelineStatus = "Vehicle Assigned";
    $garageTimelineBadgeClass = "assigned";
    $garageTimelineIcon = "fa-car-side";
    $garageTimelineMessage = "The Auto Garage has successfully assigned a vehicle to your request.";

} elseif ($garageWorkflowRejected) {

    $garageTimelineClass = "locked";
    $garageTimelineStatus = "Not Required";
    $garageTimelineBadgeClass = "not-assigned";
    $garageTimelineIcon = "fa-lock";
    $garageTimelineMessage = "Vehicle assignment is not available because this request was rejected during the approval process.";

} elseif ($garageEdApproved) {

    $garageTimelineClass = "pending";
    $garageTimelineStatus = "Pending Assignment";
    $garageTimelineBadgeClass = "pending";
    $garageTimelineIcon = "fa-clock";
    $garageTimelineMessage = "Your request has been approved by ED. Waiting for the Auto Garage to assign a vehicle and driver.";

} else {

    $garageTimelineClass = "locked";
    $garageTimelineStatus = "Awaiting ED Approval";
    $garageTimelineBadgeClass = "not-assigned";
    $garageTimelineIcon = "fa-lock";
    $garageTimelineMessage = "Vehicle assignment will be available after the ED approves your vehicle request.";

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Approval Status | SAIL - Salem Steel Plant</title>

    <link rel="stylesheet" href="../assets/css/approval_status.css?v=114">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

</head>

<body>


<!-- ==========================================
     STICKY SAIL HEADER
========================================== -->

<header class="header">

    <div class="header-inner">

        <div class="brand">

            <div class="brand-logo">

                <img src="../assets/images/SAIL.png" alt="SAIL Logo">

            </div>

            <div class="brand-text">

                <h2>SAIL <span>- SALEM STEEL PLANT</span></h2>

                <p>Vehicle Requisition Management System</p>

            </div>

        </div>


        <a href="<?= approvalEscape($dashboardLink) ?>" class="dashboard-link">

            <svg viewBox="0 0 24 24" aria-hidden="true">

                <path d="M19 12H5M12 19l-7-7 7-7"/>

            </svg>

            <span>Dashboard</span>

        </a>

    </div>

</header>



<!-- ==========================================
     MAIN CONTENT
========================================== -->

<main class="main-content">

    <section class="page-content">


        <!-- ======================================
             PAGE HEADING
        ======================================= -->

        <div class="page-heading">

            <div class="page-heading-content">

                <span class="page-eyebrow">REQUEST TRACKING</span>

                <h1>Track Approval Status</h1>

                <p>
                    Follow your vehicle request through approval and vehicle assignment.
                </p>

            </div>


            <a href="my_request.php" class="back-button">

                <i class="fa-solid fa-arrow-left"></i>

                Back to My Requests

            </a>

        </div>



        <!-- ======================================
             REQUEST SUMMARY
        ======================================= -->

        <section class="request-summary">

            <div class="summary-header">

                <div>

                    <span class="summary-label">VEHICLE REQUEST</span>

                    <h2>
                        Request #<?= approvalEscape($request["request_id"]) ?>
                    </h2>

                </div>


                <span class="status-badge <?= approvalEscape(statusClass($overallStatus)) ?>">

                    <?= approvalEscape($overallStatus) ?>

                </span>

            </div>


            <!-- REQUEST DETAILS -->

            <div class="summary-grid">


                <div class="summary-item">

                    <span>Employee ID</span>

                    <strong>
                        <?= approvalEscape($request["employee_id"] ?? "—") ?>
                    </strong>

                </div>


                <div class="summary-item">

                    <span>Department</span>

                    <strong>
                        <?= approvalEscape($request["department"] ?? "—") ?>
                    </strong>

                </div>


                <div class="summary-item">

                    <span>Vehicle Type</span>

                    <strong>
                        <?= approvalEscape($request["vehicle_type"] ?? "—") ?>
                    </strong>

                </div>


                <div class="summary-item">

                    <span>Type of Use</span>

                    <strong>
                        <?= approvalEscape($request["type_of_use"] ?? "—") ?>
                    </strong>

                </div>


                <div class="summary-item">

                    <span>Request Date</span>

                    <strong>
                        <?= approvalEscape(formatDate($request["request_date"] ?? "")) ?>
                    </strong>

                </div>


                <div class="summary-item">

                    <span>Travel Date</span>

                    <strong>
                        <?= approvalEscape(formatDate($request["travel_date"] ?? "")) ?>
                    </strong>

                </div>


                <div class="summary-item">

                    <span>Travel Time</span>

                    <strong>
                        <?= approvalEscape($request["travel_time"] ?? "—") ?>
                    </strong>

                </div>


                <div class="summary-item">

                    <span>Duration</span>

                    <strong>
                        <?= approvalEscape($request["duration"] ?? "—") ?>
                    </strong>

                </div>


                <div class="summary-item">

                    <span>Reporting Place</span>

                    <strong>
                        <?= approvalEscape($request["reporting_place"] ?? "—") ?>
                    </strong>

                </div>


                <div class="summary-item">

                    <span>Destination</span>

                    <strong>
                        <?= approvalEscape($request["destination"] ?? "—") ?>
                    </strong>

                </div>


                <div class="summary-item">

                    <span>Number of Persons</span>

                    <strong>
                        <?= approvalEscape($request["passengers"] ?? "—") ?>
                    </strong>

                </div>


                <div class="summary-item">

                    <span>Approval Number</span>

                    <strong>
                        <?= approvalEscape($request["approval_no"] ?? "—") ?>
                    </strong>

                </div>


            </div>


            <!-- PURPOSE -->

            <div class="purpose-section">

                <span>Purpose of Travel</span>

                <p>
                    <?= nl2br(approvalEscape($request["purpose"] ?? "Not provided")) ?>
                </p>

            </div>

        </section>



        <!-- ======================================
             COMPLETE APPROVAL WORKFLOW
             HOD → CGM → ED → AUTO GARAGE
        ======================================= -->

        <section class="timeline-card">


            <!-- TIMELINE HEADER -->

            <div class="timeline-heading">

                <div>

                    <span class="section-eyebrow">
                        APPROVAL WORKFLOW
                    </span>

                    <h2>Approval Progress</h2>

                    <p>
                        HOD → CGM → ED → Auto Garage
                    </p>

                </div>


                <div class="timeline-heading-icon">

                    <i class="fa-solid fa-diagram-project"></i>

                </div>

            </div>



            <div class="approval-timeline">



                <!-- ==================================
                     LEVEL 01 - HOD
                =================================== -->

                <div class="timeline-step <?= approvalEscape($hodClass) ?>">


                    <div class="step-indicator">

                        <div class="step-number">

                            <i class="fa-solid <?= approvalEscape(statusIcon($hodStatus)) ?>"></i>

                        </div>

                        <div class="timeline-line"></div>

                    </div>



                    <div class="step-content">


                        <div class="step-title-row">

                            <div>

                                <span class="step-subtitle">LEVEL 01</span>

                                <h3>HOD Approval</h3>

                            </div>


                            <span class="status-badge <?= approvalEscape($hodClass) ?>">

                                <?= approvalEscape($hodStatus) ?>

                            </span>

                        </div>



                        <p class="step-description">

                            Your request is reviewed by the Head of Department.

                        </p>



                        <?php if (!empty($hodForwardedAt)): ?>

                            <div class="forwarded-time">

                                <i class="fa-solid fa-paper-plane"></i>

                                <div>

                                    <span>Forwarded to CGM</span>

                                    <strong>
                                        <?= approvalEscape(formatDateTime($hodForwardedAt)) ?>
                                    </strong>

                                </div>

                            </div>


                        <?php elseif ($hodIsRejected): ?>

                            <div class="forwarded-time rejected-time">

                                <i class="fa-solid fa-circle-xmark"></i>

                                <div>

                                    <span>HOD rejected this request</span>

                                </div>

                            </div>


                        <?php else: ?>

                            <div class="forwarded-time">

                                <i class="fa-solid fa-clock"></i>

                                <div>

                                    <span>Waiting for HOD action</span>

                                </div>

                            </div>

                        <?php endif; ?>


                    </div>

                </div>



                <!-- ==================================
                     LEVEL 02 - CGM
                =================================== -->

                <div class="timeline-step <?= approvalEscape($cgmClass) ?>">


                    <div class="step-indicator">

                        <div class="step-number">

                            <i class="fa-solid <?= approvalEscape(statusIcon($cgmStatus)) ?>"></i>

                        </div>

                        <div class="timeline-line"></div>

                    </div>



                    <div class="step-content">


                        <div class="step-title-row">

                            <div>

                                <span class="step-subtitle">LEVEL 02</span>

                                <h3>CGM Approval</h3>

                            </div>


                            <span class="status-badge <?= approvalEscape($cgmClass) ?>">

                                <?= approvalEscape($cgmStatus) ?>

                            </span>

                        </div>



                        <p class="step-description">

                            After HOD forwarding, CGM reviews and forwards
                            the request to ED.

                        </p>



                        <?php if (!empty($cgmForwardedAt)): ?>

                            <div class="forwarded-time">

                                <i class="fa-solid fa-paper-plane"></i>

                                <div>

                                    <span>Forwarded to ED</span>

                                    <strong>
                                        <?= approvalEscape(formatDateTime($cgmForwardedAt)) ?>
                                    </strong>

                                </div>

                            </div>


                        <?php elseif ($cgmIsRejected): ?>

                            <div class="forwarded-time rejected-time">

                                <i class="fa-solid fa-circle-xmark"></i>

                                <div>

                                    <span>CGM rejected this request</span>

                                </div>

                            </div>


                        <?php elseif ($hodIsRejected): ?>

                            <div class="forwarded-time locked-time">

                                <i class="fa-solid fa-lock"></i>

                                <div>

                                    <span>Not reached this stage</span>

                                </div>

                            </div>


                        <?php else: ?>

                            <div class="forwarded-time">

                                <i class="fa-solid fa-clock"></i>

                                <div>

                                    <span>
                                        Waiting for HOD forwarding / CGM action
                                    </span>

                                </div>

                            </div>

                        <?php endif; ?>


                    </div>

                </div>



                <!-- ==================================
                     LEVEL 03 - ED
                =================================== -->

                <div class="timeline-step <?= approvalEscape($edClass) ?>">


                    <div class="step-indicator">

                        <div class="step-number">

                            <i class="fa-solid <?= approvalEscape(statusIcon($edStatus)) ?>"></i>

                        </div>

                        <div class="timeline-line"></div>

                    </div>



                    <div class="step-content">


                        <div class="step-title-row">

                            <div>

                                <span class="step-subtitle">LEVEL 03</span>

                                <h3>ED Final Decision</h3>

                            </div>


                            <span class="status-badge <?= approvalEscape($edClass) ?>">

                                <?= approvalEscape($edStatus) ?>

                            </span>

                        </div>



                        <p class="step-description">

                            ED makes the final approval or rejection decision.

                        </p>



                        <?php if (!empty($edDecidedAt)): ?>

                            <div class="forwarded-time">

                                <i class="fa-solid fa-calendar-check"></i>

                                <div>

                                    <span>Final decision recorded</span>

                                    <strong>
                                        <?= approvalEscape(formatDateTime($edDecidedAt)) ?>
                                    </strong>

                                </div>

                            </div>


                        <?php elseif ($edIsRejected): ?>

                            <div class="forwarded-time rejected-time">

                                <i class="fa-solid fa-circle-xmark"></i>

                                <div>

                                    <span>ED rejected this request</span>

                                </div>

                            </div>


                        <?php elseif ($cgmIsRejected || $hodIsRejected): ?>

                            <div class="forwarded-time locked-time">

                                <i class="fa-solid fa-lock"></i>

                                <div>

                                    <span>Not reached this stage</span>

                                </div>

                            </div>


                        <?php else: ?>

                            <div class="forwarded-time">

                                <i class="fa-solid fa-clock"></i>

                                <div>

                                    <span>Waiting for ED final decision</span>

                                </div>

                            </div>

                        <?php endif; ?>


                    </div>

                </div>



                <!-- ==================================
                     LEVEL 04 - AUTO GARAGE
                =================================== -->

                <div class="timeline-step garage-timeline-step <?= approvalEscape($garageTimelineClass) ?>">


                    <!-- TIMELINE INDICATOR -->

                    <div class="step-indicator">

                        <div class="step-number">

                            <i class="fa-solid <?= approvalEscape($garageTimelineIcon) ?>"></i>

                        </div>

                    </div>



                    <!-- AUTO GARAGE CONTENT -->

                    <div class="step-content">


                        <!-- STEP TITLE -->

                        <div class="step-title-row">

                            <div>

                                <span class="step-subtitle">LEVEL 04</span>

                                <h3>Auto Garage - Vehicle Assignment</h3>

                            </div>


                            <span class="status-badge <?= approvalEscape($garageTimelineBadgeClass) ?>">

                                <?= approvalEscape($garageTimelineStatus) ?>

                            </span>

                        </div>



                        <!-- STEP DESCRIPTION -->

                        <p class="step-description">

                            After ED approval, the Auto Garage assigns a vehicle
                            and driver for your approved travel request.

                        </p>



                        <!-- ==================================
                             ASSIGNMENT FOUND
                        =================================== -->

                        <?php if ($garageIsAssigned): ?>


                            <div class="garage-flow-assigned">


                                <!-- SUCCESS ICON -->

                                <div class="garage-flow-icon">

                                    <i class="fa-solid fa-car-side"></i>

                                </div>



                                <!-- ASSIGNED INFORMATION -->

                                <div class="garage-flow-info">

                                    <span class="garage-flow-label">

                                        VEHICLE ASSIGNED SUCCESSFULLY

                                    </span>


                                    <h4>

                                        <?= approvalEscape(
                                            $garageAssignment["vehicle_name"] ?? "Vehicle Assigned"
                                        ) ?>

                                    </h4>


                                    <p>

                                        Vehicle Number:

                                        <strong>
                                            <?= approvalEscape(
                                                $garageAssignment["vehicle_number"] ?? "—"
                                            ) ?>
                                        </strong>

                                    </p>


                                    <p>

                                        Driver:

                                        <strong>
                                            <?= approvalEscape(
                                                $garageAssignment["driver_name"] ?? "—"
                                            ) ?>
                                        </strong>

                                    </p>


                                </div>



                                <!-- VIEW DETAILS BUTTON -->

                                <button
                                    type="button"
                                    class="garage-view-button"
                                    id="openGarageDetails"
                                    aria-haspopup="dialog"
                                    aria-controls="garageDetailsModal"
                                >

                                    <i class="fa-solid fa-eye"></i>

                                    View Details

                                </button>


                            </div>



                        <!-- ==================================
                             DATABASE ERROR
                        =================================== -->

                        <?php elseif (!empty($garageQueryError)): ?>


                            <div class="garage-flow-notice garage-flow-warning">

                                <i class="fa-solid fa-triangle-exclamation"></i>

                                <div>

                                    <strong>Unable to load assignment details</strong>

                                    <p>
                                        Please contact the system administrator
                                        for assistance.
                                    </p>

                                </div>

                            </div>



                        <!-- ==================================
                             REJECTED REQUEST
                        =================================== -->

                        <?php elseif ($garageWorkflowRejected): ?>


                            <div class="garage-flow-notice garage-flow-locked">

                                <i class="fa-solid fa-lock"></i>

                                <div>

                                    <strong>Vehicle assignment not applicable</strong>

                                    <p>
                                        This request was rejected during the
                                        approval process.
                                    </p>

                                </div>

                            </div>



                        <!-- ==================================
                             WAITING FOR GARAGE
                        =================================== -->

                        <?php elseif ($garageEdApproved): ?>


                            <div class="garage-flow-notice garage-flow-pending">

                                <i class="fa-solid fa-clock"></i>

                                <div>

                                    <strong>Waiting for vehicle assignment</strong>

                                    <p>
                                        ED has approved your request.
                                        The Auto Garage will assign a vehicle
                                        and driver.
                                    </p>

                                </div>

                            </div>



                        <!-- ==================================
                             NOT YET APPROVED BY ED
                        =================================== -->

                        <?php else: ?>


                            <div class="garage-flow-notice garage-flow-locked">

                                <i class="fa-solid fa-lock"></i>

                                <div>

                                    <strong>Waiting for ED final approval</strong>

                                    <p>
                                        Vehicle assignment will start after
                                        ED approves this request.
                                    </p>

                                </div>

                            </div>


                        <?php endif; ?>


                    </div>

                </div>



                <!-- ==================================
                     VEHICLE DETAILS MODAL
                     SHOWN WHEN VIEW DETAILS IS CLICKED
                =================================== -->

                <?php if ($garageIsAssigned): ?>


                    <div
                        class="garage-modal-overlay"
                        id="garageDetailsModal"
                        hidden
                        aria-hidden="true"
                    >


                        <div
                            class="garage-modal"
                            role="dialog"
                            aria-modal="true"
                            aria-labelledby="garageModalTitle"
                            tabindex="-1"
                        >


                            <!-- MODAL HEADER -->

                            <div class="garage-modal-header">


                                <div class="garage-modal-title">

                                    <div class="garage-modal-icon">

                                        <i class="fa-solid fa-car-side"></i>

                                    </div>


                                    <div>

                                        <span class="section-eyebrow">
                                            AUTO GARAGE ASSIGNMENT
                                        </span>

                                        <h2 id="garageModalTitle">
                                            Vehicle Assignment Details
                                        </h2>

                                        <p>
                                            Complete vehicle and driver information
                                        </p>

                                    </div>

                                </div>



                                <button
                                    type="button"
                                    class="garage-modal-close"
                                    id="closeGarageDetails"
                                    aria-label="Close vehicle details"
                                >

                                    <i class="fa-solid fa-xmark"></i>

                                </button>


                            </div>



                            <!-- MODAL SCROLLABLE BODY -->

                            <div class="garage-modal-body">


                                <!-- ASSIGNED STATUS -->

                                <div class="garage-modal-status">

                                    <div>

                                        <i class="fa-solid fa-circle-check"></i>

                                        Vehicle Successfully Assigned

                                    </div>


                                    <span class="status-badge assigned">

                                        Assigned

                                    </span>

                                </div>



                                <!-- ==================================
                                     VEHICLE INFORMATION
                                =================================== -->

                                <div class="garage-modal-section">


                                    <div class="garage-modal-section-heading">

                                        <i class="fa-solid fa-car"></i>

                                        <h3>Vehicle Information</h3>

                                    </div>



                                    <div class="garage-details-grid">


                                        <div class="garage-detail-item">

                                            <span>
                                                <i class="fa-solid fa-hashtag"></i>
                                                Assignment ID
                                            </span>

                                            <strong>
                                                <?= approvalEscape(
                                                    $garageAssignment["assignment_id"] ?? "—"
                                                ) ?>
                                            </strong>

                                        </div>



                                        <div class="garage-detail-item">

                                            <span>
                                                <i class="fa-solid fa-car"></i>
                                                Vehicle Number
                                            </span>

                                            <strong>
                                                <?= approvalEscape(
                                                    $garageAssignment["vehicle_number"] ?? "—"
                                                ) ?>
                                            </strong>

                                        </div>



                                        <div class="garage-detail-item">

                                            <span>
                                                <i class="fa-solid fa-car-side"></i>
                                                Vehicle Name
                                            </span>

                                            <strong>
                                                <?= approvalEscape(
                                                    $garageAssignment["vehicle_name"] ?? "—"
                                                ) ?>
                                            </strong>

                                        </div>



                                        <div class="garage-detail-item">

                                            <span>
                                                <i class="fa-solid fa-industry"></i>
                                                Brand / Model
                                            </span>

                                            <strong>

                                                <?= approvalEscape(
                                                    trim(
                                                        ($garageAssignment["brand"] ?? "") . " " .
                                                        ($garageAssignment["model"] ?? "")
                                                    ) ?: "—"
                                                ) ?>

                                            </strong>

                                        </div>



                                        <div class="garage-detail-item">

                                            <span>
                                                <i class="fa-solid fa-users"></i>
                                                Seating Capacity
                                            </span>

                                            <strong>
                                                <?= approvalEscape(
                                                    $garageAssignment["capacity"] ?? "—"
                                                ) ?>
                                            </strong>

                                        </div>



                                        <div class="garage-detail-item">

                                            <span>
                                                <i class="fa-solid fa-gas-pump"></i>
                                                Fuel Type
                                            </span>

                                            <strong>
                                                <?= approvalEscape(
                                                    $garageAssignment["fuel_type"] ?? "—"
                                                ) ?>
                                            </strong>

                                        </div>


                                    </div>

                                </div>



                                <!-- ==================================
                                     DRIVER INFORMATION
                                =================================== -->

                                <div class="garage-modal-section">


                                    <div class="garage-modal-section-heading">

                                        <i class="fa-solid fa-user-tie"></i>

                                        <h3>Driver Information</h3>

                                    </div>



                                    <div class="garage-details-grid">


                                        <div class="garage-detail-item">

                                            <span>
                                                <i class="fa-solid fa-user"></i>
                                                Driver Name
                                            </span>

                                            <strong>
                                                <?= approvalEscape(
                                                    $garageAssignment["driver_name"] ?? "—"
                                                ) ?>
                                            </strong>

                                        </div>



                                        <div class="garage-detail-item">

                                            <span>
                                                <i class="fa-solid fa-id-card"></i>
                                                Driver Employee ID
                                            </span>

                                            <strong>
                                                <?= approvalEscape(
                                                    $garageAssignment["driver_employee_id"] ?? "—"
                                                ) ?>
                                            </strong>

                                        </div>



                                        <div class="garage-detail-item">

                                            <span>
                                                <i class="fa-solid fa-phone"></i>
                                                Driver Phone
                                            </span>

                                            <strong>
                                                <?= approvalEscape(
                                                    $garageAssignment["driver_phone"] ?? "—"
                                                ) ?>
                                            </strong>

                                        </div>



                                        <div class="garage-detail-item">

                                            <span>
                                                <i class="fa-solid fa-user-check"></i>
                                                Assigned By
                                            </span>

                                            <strong>
                                                <?= approvalEscape(
                                                    $garageAssignment["assigned_by"] ?? "—"
                                                ) ?>
                                            </strong>

                                        </div>


                                    </div>

                                </div>



                                <!-- ==================================
                                     TRAVEL SCHEDULE
                                =================================== -->

                                <div class="garage-modal-section">


                                    <div class="garage-modal-section-heading">

                                        <i class="fa-solid fa-calendar-days"></i>

                                        <h3>Travel Schedule</h3>

                                    </div>



                                    <div class="garage-details-grid">


                                        <div class="garage-detail-item">

                                            <span>
                                                <i class="fa-solid fa-calendar-plus"></i>
                                                Assigned At
                                            </span>

                                            <strong>
                                                <?= approvalEscape(
                                                    formatDateTime(
                                                        $garageAssignment["assigned_at"] ?? null
                                                    )
                                                ) ?>
                                            </strong>

                                        </div>



                                        <div class="garage-detail-item">

                                            <span>
                                                <i class="fa-solid fa-calendar-day"></i>
                                                Scheduled Start
                                            </span>

                                            <strong>
                                                <?= approvalEscape(
                                                    formatDateTime(
                                                        $garageAssignment["scheduled_start"] ?? null
                                                    )
                                                ) ?>
                                            </strong>

                                        </div>



                                        <div class="garage-detail-item">

                                            <span>
                                                <i class="fa-solid fa-calendar-check"></i>
                                                Scheduled Return
                                            </span>

                                            <strong>
                                                <?= approvalEscape(
                                                    formatDateTime(
                                                        $garageAssignment["scheduled_return"] ?? null
                                                    )
                                                ) ?>
                                            </strong>

                                        </div>



                                        <div class="garage-detail-item">

                                            <span>
                                                <i class="fa-solid fa-rotate-left"></i>
                                                Actual Return
                                            </span>

                                            <strong>
                                                <?= approvalEscape(
                                                    formatDateTime(
                                                        $garageAssignment["actual_return_at"] ?? null
                                                    )
                                                ) ?>
                                            </strong>

                                        </div>


                                    </div>

                                </div>



                                <!-- ==================================
                                     GARAGE REMARKS
                                =================================== -->

                                <?php if (!empty($garageAssignment["remarks"])): ?>


                                    <div class="garage-remarks">

                                        <span>

                                            <i class="fa-solid fa-note-sticky"></i>

                                            Garage Remarks

                                        </span>


                                        <p>
                                            <?= nl2br(
                                                approvalEscape(
                                                    $garageAssignment["remarks"]
                                                )
                                            ) ?>
                                        </p>

                                    </div>


                                <?php endif; ?>


                            </div>



                            <!-- MODAL FOOTER -->

                            <div class="garage-modal-footer">


                                <span>

                                    <i class="fa-solid fa-shield-halved"></i>

                                    SAIL - Salem Steel Plant

                                </span>



                                <button
                                    type="button"
                                    class="garage-modal-done"
                                    id="garageModalDone"
                                >

                                    <i class="fa-solid fa-check"></i>

                                    Done

                                </button>


                            </div>


                        </div>

                    </div>


                <?php endif; ?>


            </div>

        </section>



        <!-- ======================================
             OVERALL STATUS MESSAGE
        ======================================= -->

        <section class="overall-message <?= approvalEscape($overallMessageClass) ?>">


            <div class="overall-icon">


                <?php if ($overallMessageClass === "success"): ?>

                    <i class="fa-solid fa-circle-check"></i>


                <?php elseif ($overallMessageClass === "danger"): ?>

                    <i class="fa-solid fa-circle-xmark"></i>


                <?php else: ?>

                    <i class="fa-solid fa-circle-info"></i>


                <?php endif; ?>


            </div>



            <div>

                <h3>Overall Request Status</h3>

                <p>
                    <?= approvalEscape($overallMessage) ?>
                </p>

            </div>


        </section>



        <!-- ======================================
             PAGE FOOTER
        ======================================= -->

        <footer class="page-footer">

            <p>
                SAIL - Salem Steel Plant |
                Vehicle Requisition Management System
            </p>

            <span>
                Official Vehicle Management Portal
            </span>

        </footer>


    </section>

</main>



<!-- ==========================================
     VEHICLE DETAILS MODAL JAVASCRIPT
========================================== -->

<script>

document.addEventListener("DOMContentLoaded", function () {


    const modal = document.getElementById("garageDetailsModal");

    const openButton = document.getElementById("openGarageDetails");

    const closeButton = document.getElementById("closeGarageDetails");

    const doneButton = document.getElementById("garageModalDone");


    // Modal is available only after vehicle assignment.

    if (!modal || !openButton) {

        return;

    }


    let previousFocus = null;



    // ======================================
    // OPEN MODAL
    // ======================================

    function openGarageModal() {

        previousFocus = document.activeElement;

        modal.hidden = false;

        modal.setAttribute("aria-hidden", "false");

        document.body.classList.add("garage-modal-open");

        if (closeButton) {

            closeButton.focus();

        }

    }



    // ======================================
    // CLOSE MODAL
    // ======================================

    function closeGarageModal() {

        modal.hidden = true;

        modal.setAttribute("aria-hidden", "true");

        document.body.classList.remove("garage-modal-open");

        if (previousFocus) {

            previousFocus.focus();

        }

    }



    // ======================================
    // OPEN BUTTON
    // ======================================

    openButton.addEventListener("click", openGarageModal);



    // ======================================
    // CLOSE BUTTON
    // ======================================

    if (closeButton) {

        closeButton.addEventListener("click", closeGarageModal);

    }



    // ======================================
    // DONE BUTTON
    // ======================================

    if (doneButton) {

        doneButton.addEventListener("click", closeGarageModal);

    }



    // ======================================
    // CLICK OUTSIDE TO CLOSE
    // ======================================

    modal.addEventListener("click", function (event) {

        if (event.target === modal) {

            closeGarageModal();

        }

    });



    // ======================================
    // ESCAPE KEY TO CLOSE
    // ======================================

    document.addEventListener("keydown", function (event) {

        if (event.key === "Escape" && !modal.hidden) {

            closeGarageModal();

        }

    });


});

</script>


</body>

</html>
