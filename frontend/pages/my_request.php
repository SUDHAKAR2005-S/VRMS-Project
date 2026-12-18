<?php
// ==================================================
// SAIL - SALEM STEEL PLANT
// MY VEHICLE REQUESTS - FRONTEND
// ==================================================

require_once __DIR__ . "/../../backend/requests/my_requests_backend.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Vehicle Requests | SSP VRMS</title>

    <!-- MY REQUESTS CSS -->
    <link rel="stylesheet" href="../assets/css/myrequest.css?v=111">

    <!-- GOOGLE FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>


<!-- ==================================================
     STICKY HEADER
================================================== -->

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

        <a href="dashboard.php" class="dashboard-link">

            <svg viewBox="0 0 24 24" aria-hidden="true">

                <path d="M19 12H5M12 19l-7-7 7-7"/>

            </svg>

            <span>Dashboard</span>

        </a>


    </div>

</header>



<!-- ==================================================
     MAIN CONTAINER
================================================== -->

<main class="container">


    <!-- ==================================================
         PAGE HEADING
    ================================================== -->

    <section class="page-heading">


        <div class="heading-icon">

            <i class="fa-solid fa-car-side"></i>

        </div>


        <div class="heading-content">

            <span class="page-label">
                VEHICLE MANAGEMENT
            </span>

            <h1>My Vehicle Requests</h1>

            <p>
                View and monitor all your submitted vehicle requisitions.
            </p>

        </div>


        <div class="heading-status">

            <span class="status-dot"></span>

            Request History

        </div>


    </section>



    <!-- ==================================================
         FLASH MESSAGES
    ================================================== -->

    <?php if (!empty($success)): ?>

        <div class="alert-message success-message">

            <i class="fa-solid fa-circle-check"></i>

            <span><?= e($success) ?></span>

        </div>

    <?php endif; ?>


    <?php if (!empty($error)): ?>

        <div class="alert-message error-message">

            <i class="fa-solid fa-circle-exclamation"></i>

            <span><?= e($error) ?></span>

        </div>

    <?php endif; ?>



    <!-- ==================================================
         SUMMARY CARDS
    ================================================== -->

    <section class="stats-grid">


        <!-- TOTAL REQUESTS -->

        <div class="stat-card total-card">

            <div class="stat-icon">

                <i class="fa-solid fa-file-lines"></i>

            </div>

            <div class="stat-details">

                <p>Total Requests</p>

                <h2><?= $totalRequests ?></h2>

                <span>All submitted requests</span>

            </div>

        </div>



        <!-- APPROVED REQUESTS -->

        <div class="stat-card approved-card">

            <div class="stat-icon">

                <i class="fa-solid fa-circle-check"></i>

            </div>

            <div class="stat-details">

                <p>Approved</p>

                <h2><?= $approvedRequests ?></h2>

                <span>Approved requests</span>

            </div>

        </div>



        <!-- PENDING REQUESTS -->

        <div class="stat-card pending-card">

            <div class="stat-icon">

                <i class="fa-solid fa-clock"></i>

            </div>

            <div class="stat-details">

                <p>Pending</p>

                <h2><?= $pendingRequests ?></h2>

                <span>Awaiting approval</span>

            </div>

        </div>



        <!-- REJECTED REQUESTS -->

        <div class="stat-card rejected-card">

            <div class="stat-icon">

                <i class="fa-solid fa-circle-xmark"></i>

            </div>

            <div class="stat-details">

                <p>Rejected</p>

                <h2><?= $rejectedRequests ?></h2>

                <span>Rejected requests</span>

            </div>

        </div>


    </section>



    <!-- ==================================================
         REQUEST HISTORY CARD
    ================================================== -->

    <section class="requests-card">


        <!-- REQUEST CARD HEADER -->

        <div class="requests-card-header">


            <div>

                <span class="card-overline">
                    REQUEST MANAGEMENT
                </span>

                <h2>Vehicle Request History</h2>

                <p>
                    A complete list of your submitted vehicle requisitions.
                </p>

            </div>


            <!-- REQUEST COUNT -->

            <div class="request-count">

                <i class="fa-solid fa-list-check"></i>

                <?= $totalRequests ?> Requests

            </div>


        </div>



        <!-- ==================================================
             REQUEST TABLE
        ================================================== -->

        <div class="table-container">


            <table>


                <!-- TABLE HEADER -->

                <thead>

                    <tr>

                        <th>S.No</th>

                        <th>Request Date</th>

                        <th>Vehicle Type</th>

                        <th>Travel Date</th>

                        <th>Destination</th>

                        <th>Overall Status</th>

                        <th>Action</th>

                    </tr>

                </thead>



                <!-- TABLE BODY -->

                <tbody>


                    <?php if (!empty($requests)): ?>


                        <?php $serial = 1; ?>


                        <?php foreach ($requests as $request): ?>


                            <?php

                                $status = $request["overall_status"] ?? "Pending";

                                $statusCss = statusClass($status);

                            ?>


                            <tr>


                                <!-- SERIAL NUMBER -->

                                <td>

                                    <span class="serial-number">

                                        <?= $serial++ ?>

                                    </span>

                                </td>



                                <!-- REQUEST DATE -->

                                <td>

                                    <div class="date-cell">

                                        <i class="fa-regular fa-calendar"></i>

                                        <?= e(
                                            formatDate(
                                                $request["request_date"] ?? ""
                                            )
                                        ) ?>

                                    </div>

                                </td>



                                <!-- VEHICLE TYPE -->

                                <td>

                                    <span class="vehicle-name">

                                        <i class="fa-solid fa-car"></i>

                                        <?= e($request["vehicle_type"] ?? "-") ?>

                                    </span>

                                </td>



                                <!-- TRAVEL DATE -->

                                <td>

                                    <?= e(
                                        formatDate(
                                            $request["travel_date"] ?? ""
                                        )
                                    ) ?>

                                </td>



                                <!-- DESTINATION -->

                                <td>

                                    <span class="destination-text">

                                        <?= e($request["destination"] ?? "-") ?>

                                    </span>

                                </td>



                                <!-- OVERALL STATUS -->

                                <td>

                                    <span class="status-badge <?= e($statusCss) ?>">


                                        <?php if ($statusCss === "approved"): ?>

                                            <i class="fa-solid fa-circle-check"></i>


                                        <?php elseif ($statusCss === "rejected"): ?>

                                            <i class="fa-solid fa-circle-xmark"></i>


                                        <?php else: ?>

                                            <i class="fa-solid fa-clock"></i>

                                        <?php endif; ?>


                                        <?= e(ucfirst($status)) ?>


                                    </span>

                                </td>



                                <!-- TRACK APPROVAL -->

                                <td>

                                    <a
                                        href="approval_status.php?request_id=<?= urlencode($request["request_id"] ?? "") ?>"
                                        class="track-btn"
                                    >

                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>

                                        Track Approval

                                    </a>

                                </td>


                            </tr>


                        <?php endforeach; ?>


                    <?php else: ?>


                        <!-- EMPTY STATE -->

                        <tr>

                            <td colspan="7">


                                <div class="empty-state">


                                    <div class="empty-icon">

                                        <i class="fa-solid fa-folder-open"></i>

                                    </div>


                                    <h3>No Vehicle Requests Found</h3>


                                    <p>
                                        You have not submitted any vehicle requisitions yet.
                                    </p>


                                    <a href="request.php"
                                       class="create-request-btn">

                                        <i class="fa-solid fa-plus"></i>

                                        Create Vehicle Request

                                    </a>


                                </div>


                            </td>

                        </tr>


                    <?php endif; ?>


                </tbody>


            </table>


        </div>


    </section>



    <!-- ==================================================
         PAGE FOOTER
    ================================================== -->

    <footer class="page-footer">

        <p>

            © <?= date("Y") ?> SAIL - Salem Steel Plant.
            All Rights Reserved.

        </p>

        <span>
            Vehicle Requisition Management System
        </span>

    </footer>


</main>


</body>
</html>