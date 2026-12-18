
<?php
// ==========================================================
// SAIL - SALEM STEEL PLANT
// ALL REQUESTS - FRONTEND
// ==========================================================

require_once __DIR__ . "/../../backend/requests/all_requests_backend.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($pageTitle) ?> | SAIL - Salem Steel Plant</title>

    <link rel="stylesheet" href="../assets/css/all_requests.css?v=10">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">
</head>

<body>

<div class="dashboard-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <div class="brand">

            <div class="brand-logo">
                <img src="../assets/images/SAIL.png" alt="SAIL Logo">
            </div>

            <div class="brand-text">
                <h2>SAIL - SSP</h2>
                <p>Vehicle Management</p>
            </div>

        </div>

        <div class="sidebar-label">ADMIN MENU</div>

        <nav class="sidebar-nav">

            <a href="admin_dashboard.php" class="nav-link">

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

            <div class="sidebar-label secondary-label">
                ADMINISTRATION
            </div>

            <a href="all_requests.php"
               class="nav-link <?= $statusFilter === "" ? "active" : "" ?>">

                <span class="nav-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="4" y="3" width="16" height="18" rx="2"/>
                        <path d="M8 8h8M8 12h8M8 16h5"/>
                    </svg>
                </span>

                <span>All Requests</span>

            </a>

            <a href="all_requests.php?status=approved"
               class="nav-link <?= $statusFilter === "approved" ? "active" : "" ?>">

                <span class="nav-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="m8 12 2.5 2.5L16 9"/>
                    </svg>
                </span>

                <span>Approved Requests</span>

            </a>

            <a href="all_requests.php?status=pending"
               class="nav-link <?= $statusFilter === "pending" ? "active" : "" ?>">

                <span class="nav-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 7v5l3 2"/>
                    </svg>
                </span>

                <span>Pending Requests</span>

            </a>

            <a href="all_requests.php?status=rejected"
               class="nav-link <?= $statusFilter === "rejected" ? "active" : "" ?>">

                <span class="nav-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="m9 9 6 6m0-6-6 6"/>
                    </svg>
                </span>

                <span>Rejected Requests</span>

            </a>

        </nav>

        <!-- SIDEBAR BOTTOM -->

        <div class="sidebar-bottom">

            <div class="admin-profile">

                <div class="profile-avatar">
                    <?= e($avatarInitial) ?>
                </div>

                <div class="profile-details">
                    <strong><?= e($name) ?></strong>
                    <span>System Administrator</span>
                </div>

            </div>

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

    <!-- MAIN CONTENT -->

    <main class="main-content">

        <!-- STICKY TOPBAR -->

        <header class="topbar">

            <div class="topbar-left">

                <button class="menu-toggle"
                        id="menuToggle"
                        type="button"
                        aria-label="Toggle navigation">

                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>

                </button>

                <div>

                    <p class="topbar-small">
                        SAIL - SALEM STEEL PLANT
                    </p>

                    <h2><?= e($pageTitle) ?></h2>

                </div>

            </div>

            <div class="topbar-right">

                <div class="admin-status">
                    <span class="status-dot"></span>
                    Administrator
                </div>

                <div class="topbar-avatar">
                    <?= e($avatarInitial) ?>
                </div>

            </div>

        </header>

        <!-- CONTENT AREA -->

        <div class="content-area">

            <!-- PAGE HEADING -->

            <section class="page-heading">

                <div>

                    <span class="section-eyebrow">
                        VEHICLE REQUISITION
                    </span>

                    <h1><?= e($pageTitle) ?></h1>

                    <p>
                        View and monitor vehicle requisitions submitted
                        in the Salem Steel Plant system.
                    </p>

                </div>

                <div class="request-count-label">

                    <i class="fa-solid fa-clipboard-list"></i>

                    <?= number_format($totalRequests) ?> Total Requests

                </div>

            </section>

            <!-- STATISTICS -->

            <section class="stats-grid">

                <article class="stat-card total-card">

                    <div class="stat-info">
                        <span>Total Requests</span>
                        <h3><?= number_format($totalRequests) ?></h3>
                        <small>All vehicle requisitions</small>
                    </div>

                    <div class="stat-icon">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </div>

                </article>

                <article class="stat-card approved-card">

                    <div class="stat-info">
                        <span>Approved Requests</span>
                        <h3><?= number_format($approvedRequests) ?></h3>
                        <small>Successfully approved</small>
                    </div>

                    <div class="stat-icon">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>

                </article>

                <article class="stat-card pending-card">

                    <div class="stat-info">
                        <span>Pending Requests</span>
                        <h3><?= number_format($pendingRequests) ?></h3>
                        <small>Awaiting approval</small>
                    </div>

                    <div class="stat-icon">
                        <i class="fa-solid fa-clock"></i>
                    </div>

                </article>

                <article class="stat-card rejected-card">

                    <div class="stat-info">
                        <span>Rejected Requests</span>
                        <h3><?= number_format($rejectedRequests) ?></h3>
                        <small>Requests not approved</small>
                    </div>

                    <div class="stat-icon">
                        <i class="fa-solid fa-circle-xmark"></i>
                    </div>

                </article>

            </section>

            <!-- VEHICLE REQUESTS DIRECTORY -->

            <section class="requests-section">

                <div class="table-heading">

                    <div class="table-heading-info">

                        <h2>Vehicle Requests Directory</h2>

                        <p>
                            View submitted vehicle requisition records
                        </p>

                    </div>

                    <!-- EXPORT BUTTONS -->

                    <div class="export-actions">

                        <a href="export_requests.php?format=pdf&<?= e($exportQuery) ?>"
                           class="export-btn export-pdf">

                            <i class="fa-solid fa-file-pdf"></i>
                            PDF

                        </a>

                        <a href="export_requests.php?format=excel&<?= e($exportQuery) ?>"
                           class="export-btn export-excel">

                            <i class="fa-solid fa-file-excel"></i>
                            Excel

                        </a>

                        <a href="export_requests.php?format=doc&<?= e($exportQuery) ?>"
                           class="export-btn export-doc">

                            <i class="fa-solid fa-file-word"></i>
                            Word

                        </a>

                    </div>

                    <!-- SEARCH FORM -->

                    <form method="GET"
                          action="all_requests.php"
                          class="search-form">

                        <?php if ($statusFilter !== ""): ?>

                            <input type="hidden"
                                   name="status"
                                   value="<?= e($statusFilter) ?>">

                        <?php endif; ?>

                        <div class="search-box">

                            <i class="fa-solid fa-magnifying-glass"></i>

                            <input type="text"
                                   name="search"
                                   placeholder="Search employee name, ID or requests..."
                                   value="<?= e($search) ?>">

                            <?php if ($search !== ""): ?>

                                <a href="all_requests.php<?= $statusFilter !== "" ? "?status=" . urlencode($statusFilter) : "" ?>"
                                   class="clear-search"
                                   aria-label="Clear search">

                                    <i class="fa-solid fa-xmark"></i>

                                </a>

                            <?php endif; ?>

                        </div>

                        <button type="submit" class="search-btn">
                            Search
                        </button>

                    </form>

                </div>

                <!-- STATUS FILTERS -->

                <div class="filter-bar">

                    <a href="all_requests.php<?= $search !== "" ? "?search=" . urlencode($search) : "" ?>"
                       class="filter-link <?= $statusFilter === "" ? "selected" : "" ?>">

                        All Requests

                    </a>

                    <a href="all_requests.php?status=approved<?= $search !== "" ? "&search=" . urlencode($search) : "" ?>"
                       class="filter-link approved-filter <?= $statusFilter === "approved" ? "selected" : "" ?>">

                        <i class="fa-solid fa-circle-check"></i>
                        Approved

                    </a>

                    <a href="all_requests.php?status=pending<?= $search !== "" ? "&search=" . urlencode($search) : "" ?>"
                       class="filter-link pending-filter <?= $statusFilter === "pending" ? "selected" : "" ?>">

                        <i class="fa-solid fa-clock"></i>
                        Pending

                    </a>

                    <a href="all_requests.php?status=rejected<?= $search !== "" ? "&search=" . urlencode($search) : "" ?>"
                       class="filter-link rejected-filter <?= $statusFilter === "rejected" ? "selected" : "" ?>">

                        <i class="fa-solid fa-circle-xmark"></i>
                        Rejected

                    </a>

                </div>

                <!-- DATABASE ERROR -->

                <?php if ($databaseError !== ""): ?>

                    <div class="database-error">

                        <i class="fa-solid fa-circle-exclamation"></i>

                        <div>
                            <strong>Unable to load requests</strong>
                            <p><?= e($databaseError) ?></p>
                        </div>

                    </div>

                <?php else: ?>

                    <!-- REQUEST TABLE -->

                    <div class="table-responsive">

                        <table class="requests-table">

                            <thead>

                                <tr>

                                    <th class="serial-column">S.NO.</th>

                                    <?php foreach ($displayColumns as $columnName): ?>

                                        <th>
                                            <?= e(formatColumnName($columnName)) ?>
                                        </th>

                                    <?php endforeach; ?>

                                </tr>

                            </thead>

                            <tbody>

                            <?php if (!empty($requestRows)): ?>

                                <?php $serialNumber = $offset + 1; ?>

                                <?php foreach ($requestRows as $request): ?>

                                    <tr>

                                        <td class="serial-column">
                                            <?= $serialNumber++ ?>
                                        </td>

                                        <?php foreach ($displayColumns as $columnName): ?>

                                            <?php

                                            $value = $request[$columnName] ?? "";
                                            $columnLower = strtolower($columnName);

                                            $isStatusColumn = (
                                                $columnLower === "overall_status"
                                            );

                                            ?>

                                            <td>

                                                <?php if ($isStatusColumn): ?>

                                                    <span class="status-badge <?= e(getStatusClass($value)) ?>">

                                                        <span class="status-dot"></span>

                                                        <?= e(
                                                            ucfirst(
                                                                strtolower(
                                                                    trim((string)$value)
                                                                )
                                                            )
                                                        ) ?>

                                                    </span>

                                                <?php elseif ($columnLower === "employee_name"): ?>

                                                    <strong class="employee-name">

                                                        <?= e(
                                                            formatRequestValue(
                                                                $columnName,
                                                                $value
                                                            )
                                                        ) ?>

                                                    </strong>

                                                <?php elseif (
                                                    $columnLower === "employee_id" ||
                                                    $columnLower === "emp_id"
                                                ): ?>

                                                    <span class="employee-id">

                                                        <?= e(
                                                            formatRequestValue(
                                                                $columnName,
                                                                $value
                                                            )
                                                        ) ?>

                                                    </span>

                                                <?php else: ?>

                                                    <?= e(
                                                        formatRequestValue(
                                                            $columnName,
                                                            $value
                                                        )
                                                    ) ?>

                                                <?php endif; ?>

                                            </td>

                                        <?php endforeach; ?>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>

                                    <td colspan="<?= max(1, count($displayColumns) + 1) ?>"
                                        class="empty-state">

                                        <i class="fa-solid fa-folder-open"></i>

                                        <strong>No vehicle requests found</strong>

                                        <p>

                                            <?php if ($search !== ""): ?>

                                                Try another search term.

                                            <?php elseif ($statusFilter !== ""): ?>

                                                There are no <?= e($statusFilter) ?> requests currently.

                                            <?php else: ?>

                                                Vehicle requisition records will appear here.

                                            <?php endif; ?>

                                        </p>

                                    </td>

                                </tr>

                            <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                    <!-- PAGINATION -->

                    <div class="table-pagination">

                        <div class="pagination-info">

                            Showing

                            <strong>
                                <?= $totalRecords > 0
                                    ? number_format($offset + 1)
                                    : 0 ?>
                            </strong>

                            to

                            <strong>
                                <?= number_format(
                                    min($offset + $limit, $totalRecords)
                                ) ?>
                            </strong>

                            of

                            <strong>
                                <?= number_format($totalRecords) ?>
                            </strong>

                            requests

                        </div>

                        <?php if ($totalPages > 1): ?>

                            <div class="pagination-controls">

                                <?php if ($page > 1): ?>

                                    <a href="<?= e(pageUrl($page - 1)) ?>"
                                       class="pagination-btn">

                                        <i class="fa-solid fa-chevron-left"></i>
                                        Previous

                                    </a>

                                <?php else: ?>

                                    <span class="pagination-btn disabled">
                                        <i class="fa-solid fa-chevron-left"></i>
                                        Previous
                                    </span>

                                <?php endif; ?>

                                <span class="page-number">
                                    Page <?= $page ?> of <?= $totalPages ?>
                                </span>

                                <?php if ($page < $totalPages): ?>

                                    <a href="<?= e(pageUrl($page + 1)) ?>"
                                       class="pagination-btn">

                                        Next
                                        <i class="fa-solid fa-chevron-right"></i>

                                    </a>

                                <?php else: ?>

                                    <span class="pagination-btn disabled">
                                        Next
                                        <i class="fa-solid fa-chevron-right"></i>
                                    </span>

                                <?php endif; ?>

                            </div>

                        <?php endif; ?>

                    </div>

                <?php endif; ?>

                <!-- TABLE FOOTER -->

                <div class="table-footer">

                    <span>Vehicle requisition records</span>

                    <span class="secure-label">
                        <i class="fa-solid fa-shield-halved"></i>
                        Secure Admin Access
                    </span>

                </div>

            </section>

            <!-- PAGE FOOTER -->

            <footer class="dashboard-footer">

                <p>
                    SAIL - Salem Steel Plant |
                    Vehicle Requisition Management System
                </p>

                <span>
                    Vehicle Request Administration
                </span>

            </footer>

        </div>

    </main>

</div>

<!-- SIDEBAR OVERLAY -->

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- JAVASCRIPT -->

<script>

const sidebar = document.getElementById("sidebar");
const menuToggle = document.getElementById("menuToggle");
const overlay = document.getElementById("sidebarOverlay");

function openSidebar() {
    sidebar.classList.add("open");
    overlay.classList.add("show");
    menuToggle.classList.add("hidden");
}

function closeSidebar() {
    sidebar.classList.remove("open");
    overlay.classList.remove("show");
    menuToggle.classList.remove("hidden");
}

menuToggle.addEventListener("click", function() {

    if (sidebar.classList.contains("open")) {
        closeSidebar();
    } else {
        openSidebar();
    }

});

overlay.addEventListener("click", closeSidebar);

document.querySelectorAll(
    ".sidebar .nav-link, .logout-link"
).forEach(function(link) {

    link.addEventListener("click", function() {

        if (window.innerWidth <= 850) {
            closeSidebar();
        }

    });

});

document.addEventListener("keydown", function(event) {

    if (event.key === "Escape") {
        closeSidebar();
    }

});

window.addEventListener("resize", function() {

    if (window.innerWidth > 850) {
        closeSidebar();
    }

});

</script>

</body>
</html>
