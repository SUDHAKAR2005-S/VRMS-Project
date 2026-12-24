
<?php
// ==================================================
// SAIL - SALEM STEEL PLANT
// AUTO GARAGE DASHBOARD - FRONTEND
// ==================================================

require_once __DIR__ . "/../../backend/garage/garage_dashboard_backend.php";

$initial = strtoupper(substr(trim((string)$name), 0, 1));
$initial = $initial !== "" ? $initial : "G";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0a1e35">
    <title>Auto Garage Dashboard | SAIL - Salem Steel Plant</title>

    <link rel="stylesheet" href="../assets/css/garage_dashboard.css?v=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

<div class="garage-layout" id="top">

    <!-- SIDEBAR -->
    <aside class="garage-sidebar" id="garageSidebar">
        <div class="sidebar-brand">
            <div class="brand-logo">
                <img src="../assets/images/SAIL.png" alt="SAIL Logo">
            </div>
            <div class="brand-text">
                <h2>SALEM STEEL PLANT</h2>
                <p>VEHICLE REQUISITION SYSTEM</p>
            </div>
        </div>

        <div class="sidebar-section-label">GARAGE MANAGEMENT</div>
        <nav class="sidebar-navigation">
            <a href="#top" class="sidebar-link active" aria-current="page">
                <span class="nav-icon"><i class="icon-grid"></i></span>
                <span>Garage Dashboard</span>
            </a>
            <a href="#approved-requests" class="sidebar-link">
                <span class="nav-icon"><i class="icon-clipboard"></i></span>
                <span>ED Approved Requests</span>
                <?php if ($stats["awaiting_assignment"] > 0): ?>
                    <span class="nav-count"><?= garageEscape($stats["awaiting_assignment"]) ?></span>
                <?php endif; ?>
            </a>
            <a href="#fleet-status" class="sidebar-link">
                <span class="nav-icon"><i class="icon-car"></i></span>
                <span>Vehicle Availability</span>
            </a>
            <a href="#recent-assignments" class="sidebar-link">
                <span class="nav-icon"><i class="icon-list"></i></span>
                <span>Recent Assignments</span>
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="profile-card">
                <div class="profile-avatar"><?= garageEscape($initial) ?></div>
                <div class="profile-copy">
                    <strong><?= garageEscape($name) ?></strong>
                    <span>Garage Operator</span>
                </div>
            </div>
            <a href="logout.php" class="logout-link">
                <span class="logout-symbol">↪</span>
                <span>Logout</span>
            </a>
        </div>
    </aside>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- MAIN CONTENT -->
    <main class="garage-main">
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="menu-toggle" id="menuToggle" aria-label="Toggle navigation" aria-expanded="false">
                    <span></span><span></span><span></span>
                </button>
                <div class="topbar-title">
                    <span>SAIL - SALEM STEEL PLANT</span>
                    <h1>Auto Garage Dashboard</h1>
                </div>
            </div>
            <div class="topbar-right">
                <div class="topbar-date">
                    <span class="live-dot"></span>
                    Garage Operations
                </div>
                <div class="topbar-user">
                    <div class="topbar-avatar"><?= garageEscape($initial) ?></div>
                    <div class="topbar-user-copy">
                        <strong><?= garageEscape($name) ?></strong>
                        <span><?= garageEscape($employeeId) ?></span>
                    </div>
                </div>
            </div>
        </header>

        <div class="page-content">
            <section class="welcome-section">
                <div>
                    <span class="eyebrow">FLEET OPERATIONS / OVERVIEW</span>
                    <h2>Welcome, <?= garageEscape($name) ?></h2>
                    <p>Manage ED-approved vehicle requisitions and coordinate fleet assignments.</p>
                </div>
                <div class="welcome-meta">
                    <span class="meta-label">DEPARTMENT</span>
                    <strong><?= garageEscape($department) ?></strong>
                </div>
            </section>

            <!-- FLASH MESSAGE -->
            <?php if (is_array($garageMessage) && !empty($garageMessage["text"])): ?>
                <?php $messageType = (($garageMessage["type"] ?? "error") === "success") ? "success" : "error"; ?>
                <div class="garage-alert <?= garageEscape($messageType) ?>" role="alert">
                    <span class="alert-symbol"><?= $messageType === "success" ? "✓" : "!" ?></span>
                    <span><?= garageEscape($garageMessage["text"]) ?></span>
                    <button type="button" class="alert-close" aria-label="Close notification">&times;</button>
                </div>
            <?php endif; ?>

            <?php if ($queryError): ?>
                <div class="garage-alert error" role="alert">
                    <span class="alert-symbol">!</span>
                    <span>Some dashboard information could not be loaded. Check the PHP error log and database tables.</span>
                    <button type="button" class="alert-close" aria-label="Close notification">&times;</button>
                </div>
            <?php endif; ?>

            <!-- SUMMARY CARDS -->
            <section class="stats-grid" aria-label="Garage summary">
                <article class="stat-card stat-approved">
                    <div class="stat-topline"><span>AWAITING ASSIGNMENT</span><span class="stat-icon">▤</span></div>
                    <strong class="stat-number"><?= number_format($stats["awaiting_assignment"]) ?></strong>
                    <p>ED-approved requests not yet allocated</p>
                    <a href="#approved-requests" class="stat-link">Review requests <span>→</span></a>
                </article>
                <article class="stat-card stat-available">
                    <div class="stat-topline"><span>AVAILABLE VEHICLES</span><span class="stat-icon">✓</span></div>
                    <strong class="stat-number"><?= number_format($stats["available_vehicles"]) ?></strong>
                    <p>Vehicles ready for assignment</p>
                    <a href="#fleet-status" class="stat-link">View fleet <span>→</span></a>
                </article>
                <article class="stat-card stat-assigned">
                    <div class="stat-topline"><span>ASSIGNED VEHICLES</span><span class="stat-icon">↗</span></div>
                    <strong class="stat-number"><?= number_format($stats["assigned_vehicles"]) ?></strong>
                    <p>Vehicles allocated to requests</p>
                    <a href="#recent-assignments" class="stat-link">View assignments <span>→</span></a>
                </article>
                <article class="stat-card stat-inuse">
                    <div class="stat-topline"><span>VEHICLES IN USE</span><span class="stat-icon">⌁</span></div>
                    <strong class="stat-number"><?= number_format($stats["in_use_vehicles"]) ?></strong>
                    <p>Vehicles currently on trips</p>
                    <a href="#fleet-status" class="stat-link">View status <span>→</span></a>
                </article>
            </section>

            <!-- ED APPROVED REQUESTS -->
            <section class="content-card" id="approved-requests">
                <div class="section-header">
                    <div>
                        <span class="eyebrow">NEXT GARAGE ACTION</span>
                        <h2>ED Approved Requests</h2>
                        <p>Approved requisitions waiting for vehicle allocation.</p>
                    </div>
                    <span class="header-count"><?= count($approvedRequests) ?> SHOWN</span>
                </div>

                <?php if (!empty($approvedRequests)): ?>
                    <div class="table-scroll">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>REQUEST</th>
                                    <th>EMPLOYEE</th>
                                    <th>JOURNEY</th>
                                    <th>VEHICLE</th>
                                    <th>TRAVEL DATE</th>
                                    <th>PASSENGERS</th>
                                    <th>ACTION</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($approvedRequests as $request): ?>
                                    <tr>
                                        <td>
                                            <strong class="request-number">#<?= garageEscape($request["request_id"]) ?></strong>
                                            <span class="cell-subtext"><?= garageEscape($request["request_date"] ?? "") ?></span>
                                        </td>
                                        <td>
                                            <strong><?= garageEscape($request["employee_name"]) ?></strong>
                                            <span class="cell-subtext"><?= garageEscape($request["employee_id"]) ?> · <?= garageEscape($request["department"] ?? "—") ?></span>
                                        </td>
                                        <td>
                                            <strong><?= garageEscape($request["reporting_place"] ?? "—") ?></strong>
                                            <span class="route-separator">↓</span>
                                            <span class="cell-subtext"><?= garageEscape($request["destination"] ?? "—") ?></span>
                                        </td>
                                        <td><span class="vehicle-type-pill"><?= garageEscape($request["vehicle_type"] ?? "Not specified") ?></span></td>
                                        <td>
                                            <strong><?= garageEscape(garageFormatDate($request["travel_date"] ?? "")) ?></strong>
                                            <span class="cell-subtext"><?= garageEscape(garageFormatTime($request["travel_time"] ?? "")) ?></span>
                                        </td>
                                        <td><?= (int)($request["passengers"] ?? 0) ?></td>
                                        <td>
                                            <button
                                                type="button"
                                                class="assign-button"
                                                data-request-id="<?= (int)$request["request_id"] ?>"
                                                data-vehicle-type="<?= garageEscape($request["vehicle_type"] ?? "") ?>"
                                                data-passengers="<?= (int)($request["passengers"] ?? 0) ?>"
                                                data-travel-date="<?= garageEscape(garageFormatDate($request["travel_date"] ?? "")) ?>"
                                                data-travel-time="<?= garageEscape(garageFormatTime($request["travel_time"] ?? "")) ?>"
                                                data-duration="<?= garageEscape($request["duration"] ?? "") ?>"
                                                data-destination="<?= garageEscape($request["destination"] ?? "") ?>"
                                            >Assign Vehicle</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php if (count($approvedRequests) === 20): ?>
                        <p class="table-note">Showing the 20 earliest approved requests awaiting assignment.</p>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-state-icon">✓</div>
                        <h3>No requests awaiting assignment</h3>
                        <p>ED-approved vehicle requests will appear here when they are ready for garage allocation.</p>
                    </div>
                <?php endif; ?>
            </section>

            <!-- FLEET STATUS -->
            <section class="content-card fleet-card" id="fleet-status">
                <div class="section-header">
                    <div>
                        <span class="eyebrow">FLEET OVERVIEW</span>
                        <h2>Vehicle Availability</h2>
                        <p>Current vehicle status recorded in the garage fleet.</p>
                    </div>
                </div>
                <div class="fleet-status-grid">
                    <div class="fleet-status-item">
                        <span class="fleet-status-dot available-dot"></span>
                        <div><strong><?= number_format($stats["available_vehicles"]) ?></strong><span>Available</span></div>
                    </div>
                    <div class="fleet-status-item">
                        <span class="fleet-status-dot assigned-dot"></span>
                        <div><strong><?= number_format($stats["assigned_vehicles"]) ?></strong><span>Assigned</span></div>
                    </div>
                    <div class="fleet-status-item">
                        <span class="fleet-status-dot inuse-dot"></span>
                        <div><strong><?= number_format($stats["in_use_vehicles"]) ?></strong><span>In Use</span></div>
                    </div>
                    <div class="fleet-status-item">
                        <span class="fleet-status-dot maintenance-dot"></span>
                        <div><strong><?= number_format($stats["maintenance_vehicles"]) ?></strong><span>Maintenance</span></div>
                    </div>
                </div>
                <div class="fleet-footer">
                    <span><?= number_format($stats["completed_trips"]) ?> completed assignments recorded</span>
                    <a href="#fleet-status">Review fleet status <span>→</span></a>
                </div>
            </section>

            <!-- RECENT ASSIGNMENTS -->
            <section class="content-card" id="recent-assignments">
                <div class="section-header">
                    <div>
                        <span class="eyebrow">GARAGE ACTIVITY</span>
                        <h2>Recent Vehicle Assignments</h2>
                        <p>Latest vehicle allocations and their current status.</p>
                    </div>
                </div>

                <?php if (!empty($recentAssignments)): ?>
                    <div class="table-scroll">
                        <table class="data-table assignment-table">
                            <thead>
                                <tr>
                                    <th>REQUEST</th>
                                    <th>VEHICLE</th>
                                    <th>EMPLOYEE</th>
                                    <th>DRIVER</th>
                                    <th>SCHEDULE</th>
                                    <th>STATUS</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentAssignments as $assignment): ?>
                                    <?php $assignmentStatus = strtolower((string)$assignment["assignment_status"]); ?>
                                    <tr>
                                        <td><strong class="request-number">#<?= garageEscape($assignment["request_id"]) ?></strong></td>
                                        <td>
                                            <strong><?= garageEscape($assignment["vehicle_number"]) ?></strong>
                                            <span class="cell-subtext"><?= garageEscape($assignment["vehicle_name"]) ?></span>
                                        </td>
                                        <td>
                                            <strong><?= garageEscape($assignment["employee_name"]) ?></strong>
                                            <span class="cell-subtext"><?= garageEscape($assignment["employee_id"]) ?></span>
                                        </td>
                                        <td><?= garageEscape($assignment["driver_name"]) ?></td>
                                        <td>
                                            <strong><?= garageEscape(garageFormatDate($assignment["scheduled_start"])) ?></strong>
                                            <span class="cell-subtext">to <?= garageEscape(garageFormatDate($assignment["scheduled_return"])) ?></span>
                                        </td>
                                        <td><span class="assignment-status <?= garageEscape($assignmentStatus) ?>"><?= garageEscape($assignment["assignment_status"]) ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state compact-empty">
                        <div class="empty-state-icon">↗</div>
                        <h3>No vehicle assignments yet</h3>
                        <p>Assignments created by the garage team will appear here.</p>
                    </div>
                <?php endif; ?>
            </section>

            <footer class="page-footer">
                <span>© <?= date("Y") ?> SAIL - Salem Steel Plant. All Rights Reserved.</span>
                <span>Vehicle Requisition Management System · Garage Operations</span>
            </footer>
        </div>
    </main>
</div>

<!-- VEHICLE ASSIGNMENT MODAL -->
<div class="modal-overlay" id="assignmentModal" aria-hidden="true">
    <div class="assignment-modal" role="dialog" aria-modal="true" aria-labelledby="assignmentModalTitle">
        <div class="modal-heading">
            <div>
                <span class="eyebrow">GARAGE ALLOCATION</span>
                <h2 id="assignmentModalTitle">Assign Vehicle</h2>
                <p>Choose a suitable available vehicle and enter the driver details.</p>
            </div>
            <button type="button" class="modal-close" id="closeAssignmentModal" aria-label="Close">&times;</button>
        </div>

        <div class="assignment-summary">
            <div><span>REQUEST</span><strong id="modalRequestNumber">#—</strong></div>
            <div><span>REQUESTED VEHICLE</span><strong id="modalRequestedType">—</strong></div>
            <div><span>PASSENGERS</span><strong id="modalPassengers">—</strong></div>
            <div><span>TRAVEL</span><strong id="modalTravel">—</strong></div>
            <div class="summary-destination"><span>DESTINATION</span><strong id="modalDestination">—</strong></div>
            <div><span>DURATION</span><strong id="modalDuration">—</strong></div>
        </div>

        <form method="POST" action="garage_dashboard.php" id="assignmentForm">
            <input type="hidden" name="csrf_token" value="<?= garageEscape($csrfToken) ?>">
            <input type="hidden" name="action" value="assign_vehicle">
            <input type="hidden" name="request_id" id="assignmentRequestId" value="">

            <div class="modal-form-grid">
                <div class="form-group full-width">
                    <label for="vehicle_id">Available Vehicle <span>*</span></label>
                    <select name="vehicle_id" id="vehicle_id" required>
                        <option value="">Select an available vehicle</option>
                        <?php foreach ($availableVehicles as $vehicle): ?>
                            <option
                                value="<?= (int)$vehicle["id"] ?>"
                                data-type="<?= garageEscape($vehicle["vehicle_type"]) ?>"
                                data-capacity="<?= (int)$vehicle["capacity"] ?>"
                            >
                                <?= garageEscape($vehicle["vehicle_number"]) ?> —
                                <?= garageEscape($vehicle["vehicle_name"]) ?>
                                (<?= garageEscape($vehicle["vehicle_type"]) ?> · Capacity <?= (int)$vehicle["capacity"] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <small id="vehicleHelp">Only available vehicles matching the request and passenger count can be selected.</small>
                </div>

                <div class="form-group">
                    <label for="driver_name">Driver Name <span>*</span></label>
                    <input type="text" name="driver_name" id="driver_name" maxlength="100" placeholder="Enter driver name" required>
                </div>
                <div class="form-group">
                    <label for="driver_employee_id">Driver Employee ID</label>
                    <input type="text" name="driver_employee_id" id="driver_employee_id" maxlength="50" placeholder="Optional">
                </div>
                <div class="form-group">
                    <label for="driver_phone">Driver Contact Number</label>
                    <input type="text" name="driver_phone" id="driver_phone" maxlength="20" placeholder="Optional">
                </div>
                <div class="form-group">
                    <label>Scheduled Return</label>
                    <input type="text" id="scheduledReturnDisplay" readonly value="Calculated from request duration">
                </div>
                <div class="form-group full-width">
                    <label for="remarks">Assignment Remarks</label>
                    <textarea name="remarks" id="remarks" rows="3" maxlength="2000" placeholder="Enter assignment remarks, if any"></textarea>
                </div>
            </div>

            <div class="modal-footer">
                <p>Saving this assignment will change the vehicle status to <strong>Assigned</strong>.</p>
                <div class="modal-buttons">
                    <button type="button" class="secondary-button" id="cancelAssignment">Cancel</button>
                    <button type="submit" class="primary-button" id="saveAssignment">Confirm Assignment</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const sidebar = document.getElementById("garageSidebar");
    const menuToggle = document.getElementById("menuToggle");
    const backdrop = document.getElementById("sidebarBackdrop");

    function closeSidebar() {
        sidebar.classList.remove("open");
        backdrop.classList.remove("show");
        menuToggle.setAttribute("aria-expanded", "false");
    }

    menuToggle.addEventListener("click", function () {
        const isOpen = sidebar.classList.toggle("open");
        backdrop.classList.toggle("show", isOpen);
        menuToggle.setAttribute("aria-expanded", isOpen ? "true" : "false");
    });

    backdrop.addEventListener("click", closeSidebar);
    sidebar.querySelectorAll(".sidebar-link, .logout-link").forEach(function (link) {
        link.addEventListener("click", function () {
            if (window.innerWidth <= 900) closeSidebar();
        });
    });

    const modal = document.getElementById("assignmentModal");
    const closeButton = document.getElementById("closeAssignmentModal");
    const cancelButton = document.getElementById("cancelAssignment");
    const requestIdInput = document.getElementById("assignmentRequestId");
    const vehicleSelect = document.getElementById("vehicle_id");
    const vehicleHelp = document.getElementById("vehicleHelp");
    const returnDisplay = document.getElementById("scheduledReturnDisplay");
    const assignmentForm = document.getElementById("assignmentForm");
    let lastFocusedButton = null;

    function closeModal() {
        modal.classList.remove("show");
        modal.setAttribute("aria-hidden", "true");
        document.body.classList.remove("modal-open");
        if (lastFocusedButton) lastFocusedButton.focus();
    }

    document.querySelectorAll(".assign-button").forEach(function (button) {
        button.addEventListener("click", function () {
            lastFocusedButton = button;
            const requestId = button.dataset.requestId || "";
            const requestedType = button.dataset.vehicleType || "";
            const passengers = parseInt(button.dataset.passengers || "0", 10);

            requestIdInput.value = requestId;
            document.getElementById("modalRequestNumber").textContent = "#" + requestId;
            document.getElementById("modalRequestedType").textContent = requestedType || "Not specified";
            document.getElementById("modalPassengers").textContent = String(passengers);
            document.getElementById("modalTravel").textContent =
                (button.dataset.travelDate || "—") + " · " + (button.dataset.travelTime || "—");
            document.getElementById("modalDestination").textContent = button.dataset.destination || "—";
            document.getElementById("modalDuration").textContent = button.dataset.duration || "—";

            vehicleSelect.value = "";
            let matchingCount = 0;
            Array.from(vehicleSelect.options).forEach(function (option, index) {
                if (index === 0) return;
                const vehicleType = (option.dataset.type || "").toLowerCase();
                const capacity = parseInt(option.dataset.capacity || "0", 10);
                const typeMatches = !requestedType || requestedType.toLowerCase() === "other" || vehicleType === requestedType.toLowerCase();
                const capacityMatches = capacity >= passengers;
                const show = typeMatches && capacityMatches;
                option.hidden = !show;
                option.disabled = !show;
                if (show) matchingCount++;
            });

            vehicleHelp.textContent = matchingCount > 0
                ? matchingCount + " available vehicle(s) match this request."
                : "No available vehicle matches this requested type and passenger capacity. Add or release a suitable vehicle before assigning.";

            returnDisplay.value = "Travel date + " + (button.dataset.duration || "request duration");
            document.getElementById("driver_name").value = "";
            document.getElementById("driver_employee_id").value = "";
            document.getElementById("driver_phone").value = "";
            document.getElementById("remarks").value = "";

            modal.classList.add("show");
            modal.setAttribute("aria-hidden", "false");
            document.body.classList.add("modal-open");
            closeButton.focus();
        });
    });

    closeButton.addEventListener("click", closeModal);
    cancelButton.addEventListener("click", closeModal);
    modal.addEventListener("click", function (event) {
        if (event.target === modal) closeModal();
    });
    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") {
            if (modal.classList.contains("show")) closeModal();
            closeSidebar();
        }
    });

    assignmentForm.addEventListener("submit", function (event) {
        if (!vehicleSelect.value) {
            event.preventDefault();
            alert("Select an available vehicle that matches the request.");
            return;
        }
        const button = document.getElementById("saveAssignment");
        button.disabled = true;
        button.textContent = "Saving Assignment...";
    });

    document.querySelectorAll(".alert-close").forEach(function (button) {
        button.addEventListener("click", function () {
            const alertBox = button.closest(".garage-alert");
            if (alertBox) alertBox.remove();
        });
    });
});
</script>

</body>
</html>
