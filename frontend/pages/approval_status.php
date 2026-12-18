<?php
// =============================================
// SAIL VRMS - APPROVAL STATUS FRONTEND
// =============================================

require_once __DIR__ . "/../../backend/requests/approval_status_backend.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Approval Status | SAIL - Salem Steel Plant</title>

    <!-- APPROVAL STATUS CSS -->

    <link rel="stylesheet" href="../assets/css/approval_status.css?v=110">

    <!-- FONT AWESOME -->

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- GOOGLE FONTS -->

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

</head>

<body>


<!-- ==========================================
     STICKY SAIL HEADER
========================================== -->

<header class="header">

    <div class="header-inner">


        <!-- BRAND -->

        <div class="brand">

            <div class="brand-logo">

                <img src="../assets/images/SAIL.png"
                     alt="SAIL Logo">

            </div>


            <div class="brand-text">

                <h2>
                    SAIL <span>- SALEM STEEL PLANT</span>
                </h2>

                <p>
                    Vehicle Requisition Management System
                </p>

            </div>

        </div>


        <!-- DASHBOARD LINK -->

        <a href="<?= approvalEscape($dashboardLink) ?>"
           class="dashboard-link">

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

                <span class="page-eyebrow">
                    REQUEST TRACKING
                </span>

                <h1>Track Approval Status</h1>

                <p>
                    Follow your vehicle request through the approval process.
                </p>

            </div>


            <!-- BACK TO MY REQUESTS -->

            <a href="my_request.php" class="back-button">

                <i class="fa-solid fa-arrow-left"></i>

                Back to My Requests

            </a>


        </div>



        <!-- ======================================
             REQUEST SUMMARY
        ======================================= -->

        <section class="request-summary">


            <!-- SUMMARY HEADER -->

            <div class="summary-header">


                <div>

                    <span class="summary-label">
                        VEHICLE REQUEST
                    </span>

                    <h2>
                        Request #<?= approvalEscape($request["request_id"]) ?>
                    </h2>

                </div>


                <!-- OVERALL STATUS -->

                <span class="status-badge <?= approvalEscape(statusClass($overallStatus)) ?>">

                    <?= approvalEscape($overallStatus) ?>

                </span>


            </div>



            <!-- REQUEST DETAILS -->

            <div class="summary-grid">


                <!-- EMPLOYEE ID -->

                <div class="summary-item">

                    <span>Employee ID</span>

                    <strong>
                        <?= approvalEscape($request["employee_id"] ?? "—") ?>
                    </strong>

                </div>


                <!-- DEPARTMENT -->

                <div class="summary-item">

                    <span>Department</span>

                    <strong>
                        <?= approvalEscape($request["department"] ?? "—") ?>
                    </strong>

                </div>


                <!-- VEHICLE TYPE -->

                <div class="summary-item">

                    <span>Vehicle Type</span>

                    <strong>
                        <?= approvalEscape($request["vehicle_type"] ?? "—") ?>
                    </strong>

                </div>


                <!-- TYPE OF USE -->

                <div class="summary-item">

                    <span>Type of Use</span>

                    <strong>
                        <?= approvalEscape($request["type_of_use"] ?? "—") ?>
                    </strong>

                </div>


                <!-- REQUEST DATE -->

                <div class="summary-item">

                    <span>Request Date</span>

                    <strong>
                        <?= approvalEscape(formatDate($request["request_date"] ?? "")) ?>
                    </strong>

                </div>


                <!-- TRAVEL DATE -->

                <div class="summary-item">

                    <span>Travel Date</span>

                    <strong>
                        <?= approvalEscape(formatDate($request["travel_date"] ?? "")) ?>
                    </strong>

                </div>


                <!-- TRAVEL TIME -->

                <div class="summary-item">

                    <span>Travel Time</span>

                    <strong>
                        <?= approvalEscape($request["travel_time"] ?? "—") ?>
                    </strong>

                </div>


                <!-- DURATION -->

                <div class="summary-item">

                    <span>Duration</span>

                    <strong>
                        <?= approvalEscape($request["duration"] ?? "—") ?>
                    </strong>

                </div>


                <!-- REPORTING PLACE -->

                <div class="summary-item">

                    <span>Reporting Place</span>

                    <strong>
                        <?= approvalEscape($request["reporting_place"] ?? "—") ?>
                    </strong>

                </div>


                <!-- DESTINATION -->

                <div class="summary-item">

                    <span>Destination</span>

                    <strong>
                        <?= approvalEscape($request["destination"] ?? "—") ?>
                    </strong>

                </div>


                <!-- NUMBER OF PERSONS -->

                <div class="summary-item">

                    <span>Number of Persons</span>

                    <strong>
                        <?= approvalEscape($request["passengers"] ?? "—") ?>
                    </strong>

                </div>


                <!-- APPROVAL NUMBER -->

                <div class="summary-item">

                    <span>Approval Number</span>

                    <strong>
                        <?= approvalEscape($request["approval_no"] ?? "—") ?>
                    </strong>

                </div>


            </div>



            <!-- PURPOSE OF TRAVEL -->

            <div class="purpose-section">

                <span>Purpose of Travel</span>

                <p>
                    <?= nl2br(approvalEscape($request["purpose"] ?? "Not provided")) ?>
                </p>

            </div>


        </section>



        <!-- ======================================
             APPROVAL TIMELINE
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
                        HOD → CGM → ED approval workflow
                    </p>

                </div>


                <div class="timeline-heading-icon">

                    <i class="fa-solid fa-diagram-project"></i>

                </div>


            </div>



            <!-- APPROVAL TIMELINE -->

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

                                <span class="step-subtitle">
                                    LEVEL 01
                                </span>

                                <h3>HOD Approval</h3>

                            </div>


                            <span class="status-badge <?= approvalEscape($hodClass) ?>">

                                <?= approvalEscape($hodStatus) ?>

                            </span>


                        </div>



                        <p class="step-description">

                            Your request is reviewed by the Head of Department.

                        </p>



                        <!-- HOD FORWARDED -->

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


                        <!-- HOD REJECTED -->

                        <?php elseif ($hodIsRejected): ?>


                            <div class="forwarded-time rejected-time">

                                <i class="fa-solid fa-circle-xmark"></i>

                                <div>

                                    <span>HOD rejected this request</span>

                                </div>

                            </div>


                        <!-- HOD WAITING -->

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

                                <span class="step-subtitle">
                                    LEVEL 02
                                </span>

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



                        <!-- CGM FORWARDED -->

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


                        <!-- CGM REJECTED -->

                        <?php elseif ($cgmIsRejected): ?>


                            <div class="forwarded-time rejected-time">

                                <i class="fa-solid fa-circle-xmark"></i>

                                <div>

                                    <span>CGM rejected this request</span>

                                </div>

                            </div>


                        <!-- HOD REJECTED -->

                        <?php elseif ($hodIsRejected): ?>


                            <div class="forwarded-time locked-time">

                                <i class="fa-solid fa-lock"></i>

                                <div>

                                    <span>Not reached this stage</span>

                                </div>

                            </div>


                        <!-- CGM WAITING -->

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

                    </div>



                    <div class="step-content">


                        <div class="step-title-row">


                            <div>

                                <span class="step-subtitle">
                                    LEVEL 03
                                </span>

                                <h3>ED Final Decision</h3>

                            </div>


                            <span class="status-badge <?= approvalEscape($edClass) ?>">

                                <?= approvalEscape($edStatus) ?>

                            </span>


                        </div>



                        <p class="step-description">

                            ED makes the final approval or rejection decision.

                        </p>



                        <!-- ED DECISION RECORDED -->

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


                        <!-- ED REJECTED -->

                        <?php elseif ($edIsRejected): ?>


                            <div class="forwarded-time rejected-time">

                                <i class="fa-solid fa-circle-xmark"></i>

                                <div>

                                    <span>ED rejected this request</span>

                                </div>

                            </div>


                        <!-- PREVIOUS LEVEL REJECTED -->

                        <?php elseif ($cgmIsRejected || $hodIsRejected): ?>


                            <div class="forwarded-time locked-time">

                                <i class="fa-solid fa-lock"></i>

                                <div>

                                    <span>Not reached this stage</span>

                                </div>

                            </div>


                        <!-- ED WAITING -->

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


</body>
</html>