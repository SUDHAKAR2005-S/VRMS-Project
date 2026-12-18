<?php
// =============================================
// SAIL VRMS - MANAGE EMPLOYEES FRONTEND
// =============================================

require_once __DIR__ . "/../../backend/requests/manage_employees_backend.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Employees | SAIL - Salem Steel Plant</title>

    <!-- MANAGE EMPLOYEES CSS -->
    <link rel="stylesheet" href="../assets/css/manage_employees.css?v=5">

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- GOOGLE FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

</head>

<body>

<div class="dashboard-layout">

    <!-- =========================================
         SIDEBAR
    ========================================== -->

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


            <!-- ADMINISTRATION -->

            <div class="sidebar-label secondary-label">
                ADMINISTRATION
            </div>


            <!-- MANAGE EMPLOYEES -->

            <a href="manage_employees.php" class="nav-link active">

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


        <!-- =========================================
             SIDEBAR BOTTOM
        ========================================== -->

        <div class="sidebar-bottom">


            <!-- ADMIN PROFILE -->

            <div class="admin-profile">

                <div class="profile-avatar">

                    <?= e($avatarInitial) ?>

                </div>

                <div class="profile-details">

                    <strong><?= e($name) ?></strong>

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



    <!-- =========================================
         MAIN CONTENT
    ========================================== -->

    <main class="main-content">


        <!-- =========================================
             STICKY TOPBAR
        ========================================== -->

        <header class="topbar">


            <div class="topbar-left">


                <!-- MOBILE MENU -->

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

                    <h2>Manage Employees</h2>

                </div>


            </div>



            <!-- TOPBAR RIGHT -->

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



        <!-- =========================================
             CONTENT AREA
        ========================================== -->

        <div class="content-area">


            <!-- =====================================
                 NOTIFICATION
            ====================================== -->

            <?php if ($message !== ""): ?>


                <div class="notification <?= e($messageType) ?>"
                     id="notification"
                     role="alert">


                    <div class="notification-icon">


                        <?php if ($messageType === "success"): ?>

                            <i class="fa-solid fa-circle-check"></i>

                        <?php else: ?>

                            <i class="fa-solid fa-circle-exclamation"></i>

                        <?php endif; ?>


                    </div>


                    <div class="notification-content">

                        <strong>

                            <?= $messageType === "success"
                                ? "Success!"
                                : "Attention!" ?>

                        </strong>

                        <p><?= e($message) ?></p>

                    </div>


                    <button type="button"
                            class="notification-close"
                            onclick="closeNotification()">

                        <i class="fa-solid fa-xmark"></i>

                    </button>


                </div>


            <?php endif; ?>



            <!-- =====================================
                 PAGE HEADING
            ====================================== -->

            <section class="page-heading">


                <div>

                    <span class="section-eyebrow">
                        ADMINISTRATION
                    </span>

                    <h1>Employee Management</h1>

                    <p>
                        View, add and update employee information
                        in the Salem Steel Plant system.
                    </p>

                </div>



                <!-- ADD EMPLOYEE BUTTON -->

                <button class="add-employee-btn"
                        type="button"
                        onclick="openAddModal()">

                    <i class="fa-solid fa-user-plus"></i>

                    Add Employee

                </button>


            </section>



            <!-- =====================================
                 STATISTICS
            ====================================== -->

            <section class="stats-grid">


                <!-- TOTAL EMPLOYEES -->

                <article class="stat-card total-card">

                    <div class="stat-info">

                        <span>Total Employees</span>

                        <h3>
                            <?= number_format($totalEmployees) ?>
                        </h3>

                        <small>Registered employees</small>

                    </div>


                    <div class="stat-icon">

                        <i class="fa-solid fa-users"></i>

                    </div>

                </article>



                <!-- ACTIVE EMPLOYEES -->

                <article class="stat-card active-card">

                    <div class="stat-info">

                        <span>Active Employees</span>

                        <h3>
                            <?= number_format($activeEmployees) ?>
                        </h3>

                        <small>Currently active</small>

                    </div>


                    <div class="stat-icon">

                        <i class="fa-solid fa-user-check"></i>

                    </div>

                </article>



                <!-- INACTIVE EMPLOYEES -->

                <article class="stat-card inactive-card">

                    <div class="stat-info">

                        <span>Inactive Employees</span>

                        <h3>
                            <?= number_format($inactiveEmployees) ?>
                        </h3>

                        <small>Currently inactive</small>

                    </div>


                    <div class="stat-icon">

                        <i class="fa-solid fa-user-slash"></i>

                    </div>

                </article>


            </section>



            <!-- =====================================
                 EMPLOYEE TABLE
            ====================================== -->

            <section class="employee-section">


                <!-- TABLE HEADER -->

                <div class="table-heading">


                    <div>

                        <h2>Employee Directory</h2>

                        <p>
                            Manage registered employee accounts
                        </p>

                    </div>



                    <!-- SEARCH FORM -->

                    <form method="GET" class="search-form">


                        <div class="search-box">

                            <i class="fa-solid fa-magnifying-glass"></i>

                            <input type="text"
                                   name="search"
                                   placeholder="Search employee..."
                                   value="<?= e($search) ?>">


                            <?php if ($search !== ""): ?>


                                <a href="manage_employees.php"
                                   class="clear-search">

                                    <i class="fa-solid fa-xmark"></i>

                                </a>


                            <?php endif; ?>


                        </div>



                        <button type="submit" class="search-btn">

                            Search

                        </button>


                    </form>


                </div>



                <!-- =================================
                     EMPLOYEE TABLE
                ================================== -->

                <div class="table-responsive">


                    <table class="employee-table">


                        <thead>

                            <tr>

                                <th>EMPLOYEE</th>

                                <th>EMPLOYEE ID</th>

                                <th>ROLE</th>

                                <th>DEPARTMENT</th>

                                <th>STATUS</th>


                                <?php if ($hasCreatedAt): ?>

                                    <th>JOINED DATE</th>

                                <?php endif; ?>


                                <th>ACTION</th>

                            </tr>

                        </thead>



                        <tbody>


                        <?php if (!empty($employees)): ?>


                            <?php foreach ($employees as $employee): ?>


                                <tr>


                                    <!-- EMPLOYEE NAME -->

                                    <td>

                                        <div class="employee-name-cell">


                                            <div class="employee-avatar">

                                                <i class="fa-solid fa-user"></i>

                                            </div>


                                            <div>

                                                <strong>
                                                    <?= e($employee["full_name"]) ?>
                                                </strong>

                                                <span>
                                                    Employee Account
                                                </span>

                                            </div>


                                        </div>

                                    </td>



                                    <!-- EMPLOYEE ID -->

                                    <td>

                                        <span class="employee-id">

                                            <?= e($employee["employee_id"]) ?>

                                        </span>

                                    </td>



                                    <!-- ROLE -->

                                    <td>

                                        <span class="role-badge">

                                            <?= e($employee["role"]) ?>

                                        </span>

                                    </td>



                                    <!-- DEPARTMENT -->

                                    <td>

                                        <?= e($employee["department"]) ?>

                                    </td>



                                    <!-- STATUS -->

                                    <td>

                                        <span class="status-badge <?= strtolower(e($employee["status"])) ?>">

                                            <span class="status-dot"></span>

                                            <?= e($employee["status"]) ?>

                                        </span>

                                    </td>



                                    <!-- JOINED DATE -->

                                    <?php if ($hasCreatedAt): ?>

                                        <td>

                                            <?= !empty($employee["created_at"])

                                                ? e(date(
                                                    "d M Y",
                                                    strtotime($employee["created_at"])
                                                ))

                                                : "—" ?>

                                        </td>

                                    <?php endif; ?>



                                    <!-- EDIT ACTION -->

                                    <td>

                                        <button type="button"
                                                class="edit-btn"

                                                data-id="<?= (int)$employee["id"] ?>"

                                                data-employee-id="<?= e($employee["employee_id"]) ?>"

                                                data-name="<?= e($employee["full_name"]) ?>"

                                                data-role="<?= e($employee["role"]) ?>"

                                                data-department="<?= e($employee["department"]) ?>"

                                                data-status="<?= e($employee["status"]) ?>"

                                                onclick="openEditModal(this)">

                                            <i class="fa-solid fa-pen-to-square"></i>

                                            Edit

                                        </button>

                                    </td>


                                </tr>


                            <?php endforeach; ?>


                        <?php else: ?>


                            <!-- EMPTY STATE -->

                            <tr>

                                <td colspan="<?= $hasCreatedAt ? 7 : 6 ?>"
                                    class="empty-state">


                                    <i class="fa-solid fa-users"></i>


                                    <strong>No employees found</strong>


                                    <p>

                                        <?= $search !== ""

                                            ? "Try another search term."

                                            : "Add an employee to get started." ?>

                                    </p>


                                </td>

                            </tr>


                        <?php endif; ?>


                        </tbody>


                    </table>


                </div>



                <!-- TABLE FOOTER -->

                <div class="table-footer">


                    <span>
                        Employee account directory
                    </span>


                    <span class="secure-label">

                        <i class="fa-solid fa-shield-halved"></i>

                        Secure Admin Access

                    </span>


                </div>


            </section>



            <!-- =====================================
                 PAGE FOOTER
            ====================================== -->

            <footer class="dashboard-footer">


                <p>

                    SAIL - Salem Steel Plant |

                    Vehicle Requisition Management System

                </p>


                <span>
                    Employee Administration
                </span>


            </footer>


        </div>

    </main>

</div>



<!-- ==========================================
     SIDEBAR OVERLAY
========================================== -->

<div class="sidebar-overlay" id="sidebarOverlay"></div>



<!-- ==========================================
     ADD / EDIT EMPLOYEE MODAL
========================================== -->

<div class="modal-overlay" id="employeeModal">


    <div class="employee-modal">


        <!-- MODAL HEADER -->

        <div class="modal-header">


            <div>

                <span class="section-eyebrow">
                    EMPLOYEE DETAILS
                </span>

                <h2 id="modalTitle">
                    Add New Employee
                </h2>

                <p id="modalSubtitle">
                    Enter the employee information below.
                </p>

            </div>


            <button type="button"
                    class="modal-close"
                    onclick="closeEmployeeModal()">

                <i class="fa-solid fa-xmark"></i>

            </button>


        </div>



        <!-- EMPLOYEE FORM -->

        <form method="POST"
              action="manage_employees.php"
              id="employeeForm">


            <!-- CSRF TOKEN -->

            <input type="hidden"
                   name="csrf_token"
                   value="<?= e($_SESSION["csrf_token"]) ?>">


            <!-- ACTION -->

            <input type="hidden"
                   name="action"
                   id="formAction"
                   value="add">


            <!-- RECORD ID -->

            <input type="hidden"
                   name="record_id"
                   id="recordId"
                   value="">


            <!-- LOCKED ROLE -->

            <input type="hidden"
                   name="role"
                   id="lockedRole"
                   value=""
                   disabled>



            <!-- MODAL BODY -->

            <div class="modal-body">


                <div class="form-grid">


                    <!-- EMPLOYEE ID -->

                    <div class="form-group">

                        <label for="employeeId">

                            Employee ID <span>*</span>

                        </label>

                        <input type="text"
                               id="employeeId"
                               name="employee_id"
                               placeholder="Enter employee ID"
                               required>

                    </div>



                    <!-- FULL NAME -->

                    <div class="form-group">

                        <label for="fullName">

                            Full Name <span>*</span>

                        </label>

                        <input type="text"
                               id="fullName"
                               name="full_name"
                               placeholder="Enter full name"
                               required>

                    </div>



                    <!-- EMPLOYEE ROLE -->

                    <div class="form-group">

                        <label for="employeeRole">

                            Employee Role <span>*</span>

                        </label>

                        <select id="employeeRole"
                                name="role"
                                required>


                            <?php foreach ($roles as $roleOption): ?>

                                <option value="<?= e($roleOption) ?>">

                                    <?= e($roleOption) ?>

                                </option>

                            <?php endforeach; ?>


                        </select>

                    </div>



                    <!-- DEPARTMENT -->

                    <div class="form-group">

                        <label for="department">

                            Department <span>*</span>

                        </label>

                        <input type="text"
                               id="department"
                               name="department"
                               placeholder="Enter department"
                               required>

                    </div>



                    <!-- ACCOUNT STATUS -->

                    <div class="form-group">

                        <label for="employeeStatus">

                            Account Status <span>*</span>

                        </label>

                        <select id="employeeStatus"
                                name="status"
                                required>


                            <?php foreach ($statuses as $statusOption): ?>

                                <option value="<?= e($statusOption) ?>">

                                    <?= e($statusOption) ?>

                                </option>

                            <?php endforeach; ?>


                        </select>

                    </div>



                    <!-- PASSWORD -->

                    <div class="form-group">

                        <label for="employeePassword">

                            Password

                            <span id="passwordRequired">*</span>

                        </label>

                        <input type="password"
                               id="employeePassword"
                               name="password"
                               placeholder="Minimum 8 characters"
                               minlength="8"
                               autocomplete="new-password">

                        <small id="passwordHint">

                            Required when creating a new employee.

                        </small>

                    </div>


                </div>


            </div>



            <!-- MODAL FOOTER -->

            <div class="modal-footer">


                <button type="button"
                        class="cancel-btn"
                        onclick="closeEmployeeModal()">

                    Cancel

                </button>


                <button type="submit"
                        class="save-btn"
                        id="saveButton">

                    <i class="fa-solid fa-floppy-disk"></i>

                    Save Employee

                </button>


            </div>


        </form>


    </div>

</div>



<!-- ==========================================
     JAVASCRIPT
========================================== -->

<script>


// ==========================================
// SIDEBAR
// ==========================================

const sidebar = document.getElementById("sidebar");

const menuToggle = document.getElementById("menuToggle");

const overlay = document.getElementById("sidebarOverlay");


menuToggle.addEventListener("click", function() {

    sidebar.classList.toggle("open");

    overlay.classList.toggle("show");

});


overlay.addEventListener("click", function() {

    sidebar.classList.remove("open");

    overlay.classList.remove("show");

});


// ==========================================
// EMPLOYEE MODAL
// ==========================================

const employeeModal = document.getElementById("employeeModal");

const employeeRoleSelect = document.getElementById("employeeRole");

const lockedRoleInput = document.getElementById("lockedRole");

const employeeStatusSelect = document.getElementById("employeeStatus");


// ==========================================
// ACCOUNT STATUS OPTIONS BASED ON ROLE
// ==========================================

function updateStatusOptions(selectedStatus = "ACTIVE") {


    let selectedRole;


    if (
        !lockedRoleInput.disabled &&
        lockedRoleInput.value !== ""
    ) {

        selectedRole = lockedRoleInput.value.toUpperCase();

    } else {

        selectedRole = employeeRoleSelect.value.toUpperCase();

    }


    employeeStatusSelect.innerHTML = "";


    // ADMIN: ACTIVE ONLY

    if (selectedRole === "ADMIN") {


        const activeOption = document.createElement("option");

        activeOption.value = "ACTIVE";

        activeOption.textContent = "ACTIVE";


        employeeStatusSelect.appendChild(activeOption);

        employeeStatusSelect.value = "ACTIVE";


    } else {


        const activeOption = document.createElement("option");

        activeOption.value = "ACTIVE";

        activeOption.textContent = "ACTIVE";


        const inactiveOption = document.createElement("option");

        inactiveOption.value = "INACTIVE";

        inactiveOption.textContent = "INACTIVE";


        employeeStatusSelect.appendChild(activeOption);

        employeeStatusSelect.appendChild(inactiveOption);


        if (
            selectedStatus === "ACTIVE" ||
            selectedStatus === "INACTIVE"
        ) {

            employeeStatusSelect.value = selectedStatus;

        } else {

            employeeStatusSelect.value = "ACTIVE";

        }

    }

}


// UPDATE STATUS WHEN ROLE CHANGES

employeeRoleSelect.addEventListener("change", function() {

    updateStatusOptions("ACTIVE");

});


// ==========================================
// ADD EMPLOYEE
// ==========================================

function openAddModal() {


    document.getElementById("employeeForm").reset();


    document.getElementById("modalTitle").textContent =
        "Add New Employee";


    document.getElementById("modalSubtitle").textContent =
        "Enter the employee information below.";


    document.getElementById("formAction").value = "add";

    document.getElementById("recordId").value = "";


    employeeRoleSelect.disabled = false;

    employeeRoleSelect.name = "role";


    lockedRoleInput.disabled = true;

    lockedRoleInput.value = "";


    Array.from(employeeRoleSelect.options).forEach(function(option) {

        option.hidden = false;

        option.disabled = false;

    });


    employeeRoleSelect.value = "EMPLOYEE";


    updateStatusOptions("ACTIVE");


    document.getElementById("employeePassword").required = true;


    document.getElementById("passwordRequired").style.display =
        "inline";


    document.getElementById("passwordHint").textContent =
        "Required when creating a new employee.";


    document.getElementById("saveButton").innerHTML =
        '<i class="fa-solid fa-floppy-disk"></i> Save Employee';


    employeeModal.classList.add("show");

    document.body.classList.add("modal-open");

}


// ==========================================
// EDIT EMPLOYEE
// ==========================================

function openEditModal(button) {


    const data = button.dataset;

    const currentRole = data.role.toUpperCase();


    document.getElementById("employeeForm").reset();


    document.getElementById("modalTitle").textContent =
        "Edit Employee";


    document.getElementById("modalSubtitle").textContent =
        "Update the employee information below.";


    document.getElementById("formAction").value = "update";

    document.getElementById("recordId").value = data.id;


    document.getElementById("employeeId").value =
        data.employeeId;


    document.getElementById("fullName").value =
        data.name;


    document.getElementById("department").value =
        data.department;


    // HIDE ADMIN AND USER FROM EDIT DROPDOWN

    Array.from(employeeRoleSelect.options).forEach(function(option) {


        if (
            option.value === "ADMIN" ||
            option.value === "USER"
        ) {

            option.hidden = true;

            option.disabled = true;

        } else {

            option.hidden = false;

            option.disabled = false;

        }

    });


    // PRESERVE EXISTING ADMIN / USER ROLE

    if (
        currentRole === "ADMIN" ||
        currentRole === "USER"
    ) {


        employeeRoleSelect.disabled = true;

        employeeRoleSelect.removeAttribute("name");


        lockedRoleInput.value = currentRole;

        lockedRoleInput.disabled = false;


        employeeRoleSelect.value = "EMPLOYEE";


    } else {


        employeeRoleSelect.disabled = false;

        employeeRoleSelect.name = "role";


        lockedRoleInput.value = "";

        lockedRoleInput.disabled = true;


        employeeRoleSelect.value = currentRole;

    }


    updateStatusOptions(
        data.status.toUpperCase()
    );


    document.getElementById("employeePassword").required = false;


    document.getElementById("passwordRequired").style.display =
        "none";


    document.getElementById("passwordHint").textContent =
        "Leave blank to keep the existing password.";


    document.getElementById("saveButton").innerHTML =
        '<i class="fa-solid fa-floppy-disk"></i> Update Employee';


    employeeModal.classList.add("show");

    document.body.classList.add("modal-open");

}


// ==========================================
// CLOSE EMPLOYEE MODAL
// ==========================================

function closeEmployeeModal() {


    employeeModal.classList.remove("show");

    document.body.classList.remove("modal-open");

}


employeeModal.addEventListener("click", function(event) {


    if (event.target === employeeModal) {

        closeEmployeeModal();

    }

});


// ==========================================
// NOTIFICATION
// ==========================================

const notification = document.getElementById("notification");


function closeNotification() {


    if (notification) {


        notification.classList.add("hide");


        setTimeout(function() {

            notification.remove();

        }, 300);

    }

}


if (notification) {


    setTimeout(function() {

        closeNotification();

    }, 5000);

}


// ==========================================
// FORM SUBMISSION
// ==========================================

document.getElementById("employeeForm").addEventListener("submit", function() {


    const saveButton = document.getElementById("saveButton");


    saveButton.disabled = true;


    saveButton.innerHTML =
        '<i class="fa-solid fa-spinner fa-spin"></i> Processing...';

});


// ==========================================
// ESCAPE KEY
// ==========================================

document.addEventListener("keydown", function(event) {


    if (event.key === "Escape") {


        closeEmployeeModal();


        sidebar.classList.remove("open");

        overlay.classList.remove("show");


    }

});

</script>


</body>
</html>