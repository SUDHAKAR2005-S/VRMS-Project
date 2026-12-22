
<?php
// ==========================================
// SAIL - SALEM STEEL PLANT
// CREATE VEHICLE REQUEST FRONTEND
// EMPLOYEE / HOD / CGM ROLE-BASED FORM
// ==========================================

require_once __DIR__ . "/../../backend/includes/auth_check.php";

date_default_timezone_set("Asia/Kolkata");


// ==========================================
// 1. EMPLOYEE DETAILS
// ==========================================

$name = $_SESSION["employee_name"] ?? "Employee";
$employeeId = $_SESSION["employee_id"] ?? "";
$department = $_SESSION["department"] ?? "Not assigned";

$role = strtoupper(trim($_SESSION["role"] ?? "EMPLOYEE"));


// ==========================================
// 2. ROLE-BASED APPROVER FIELD
// ==========================================

$isHod = ($role === "HOD");
$isCgm = ($role === "CGM");

if ($isCgm) {

    $approverLabel = "ED Employee ID";
    $approverFieldName = "ed_employee_id";
    $approverPlaceholder = "Enter ED Employee ID";
    $approverHelp = "Enter the active Executive Director Employee ID.";

} elseif ($isHod) {

    $approverLabel = "CGM Employee ID";
    $approverFieldName = "cgm_employee_id";
    $approverPlaceholder = "Enter CGM Employee ID";
    $approverHelp = "Enter the CGM Employee ID responsible for forwarding this request to ED.";

} else {

    $approverLabel = "HOD Employee ID";
    $approverFieldName = "hod_employee_id";
    $approverPlaceholder = "Enter HOD Employee ID";
    $approverHelp = "Enter your department HOD Employee ID.";

}


// ==========================================
// 3. DASHBOARD LINK
// ==========================================

$dashboardUrl = ($role === "ADMIN")
    ? "admin_dashboard.php"
    : "dashboard.php";


// ==========================================
// 4. DATE AND TIME
// ==========================================

$today = date("Y-m-d");
$currentTime = date("H:i");


// ==========================================
// 5. CSRF TOKEN
// ==========================================

if (empty($_SESSION["csrf_token"])) {

    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

}


// ==========================================
// 6. ERROR MESSAGE
// ==========================================

$error = $_SESSION["request_error"] ?? "";

unset($_SESSION["request_error"]);


// ==========================================
// 7. ESCAPE OUTPUT
// ==========================================

function e($value)
{
    return htmlspecialchars(
        (string)($value ?? ""),
        ENT_QUOTES,
        "UTF-8"
    );
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Vehicle Request | SSP VRMS</title>

    <link rel="stylesheet" href="../assets/css/request.css?v=107">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

</head>

<body>


<!-- ==========================================
     STICKY HEADER
========================================== -->

<header class="header">

    <div class="header-inner">

        <div class="brand">

            <div class="brand-logo">

                <img
                    src="../assets/images/SAIL.png"
                    alt="SAIL Logo"
                >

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


        <a href="<?= e($dashboardUrl) ?>" class="dashboard-link">

            <svg viewBox="0 0 24 24" aria-hidden="true">

                <path d="M19 12H5M12 19l-7-7 7-7"/>

            </svg>

            <span>Dashboard</span>

        </a>

    </div>

</header>



<!-- ==========================================
     MAIN CONTAINER
========================================== -->

<main class="container">


    <!-- ==========================================
         PAGE INTRODUCTION
    ========================================== -->

    <section class="page-heading">

        <div class="heading-icon">

            <svg viewBox="0 0 24 24" aria-hidden="true">

                <path d="M5 17h14l1-5-2-5H6l-2 5 1 5Z"/>

                <path d="M4 12h16M7 17v2m10-2v2M7 7l1-3h8l1 3"/>

                <circle cx="7.5" cy="14.5" r="1"/>

                <circle cx="16.5" cy="14.5" r="1"/>

            </svg>

        </div>


        <div class="heading-content">

            <span class="page-label">
                VEHICLE MANAGEMENT
            </span>

            <h1>Create Vehicle Request</h1>

            <p>
                Submit a vehicle requisition for official travel and
                departmental requirements.
            </p>

        </div>


        <div class="heading-status">

            <span class="status-dot"></span>

            New Requisition

        </div>

    </section>



    <!-- ==========================================
         MAIN FORM CARD
    ========================================== -->

    <section class="form-card">


        <!-- FORM CARD HEADER -->

        <div class="form-card-top">

            <div class="form-card-heading">

                <div class="form-overline">
                    REQUISITION FORM
                </div>

                <h2>Vehicle Request Details</h2>

                <p>
                    Enter the required information to initiate your
                    vehicle request.
                </p>

            </div>


            <div class="form-card-icon">

                <svg viewBox="0 0 24 24" aria-hidden="true">

                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/>

                    <path d="M14 2v6h6M8 13h8M8 17h8"/>

                </svg>

            </div>

        </div>



        <!-- ERROR MESSAGE -->

        <?php if (!empty($error)): ?>

            <div class="form-error">

                <span class="error-icon">!</span>

                <span><?= e($error) ?></span>

            </div>

        <?php endif; ?>



        <!-- ==========================================
             REQUEST FORM
        ========================================== -->

        <form
            action="../../backend/requests/submit_request.php"
            method="POST"
            id="requestForm"
        >


            <!-- CSRF TOKEN -->

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e($_SESSION["csrf_token"]) ?>"
            >



            <!-- ======================================
                 SECTION 01
                 EMPLOYEE & REQUEST DETAILS
            ====================================== -->

            <div class="form-section">


                <div class="section-heading">

                    <div class="section-number">
                        01
                    </div>

                    <div class="section-title">

                        <h3>Employee & Request Details</h3>

                        <p>
                            Employee information and vehicle requirements
                        </p>

                    </div>

                    <div class="section-icon">

                        <svg viewBox="0 0 24 24" aria-hidden="true">

                            <circle cx="12" cy="8" r="4"/>

                            <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>

                        </svg>

                    </div>

                </div>



                <div class="form-grid">


                    <!-- EMPLOYEE NAME -->

                    <div class="form-group">

                        <label for="employee_name">
                            Employee Name
                        </label>

                        <input
                            type="text"
                            id="employee_name"
                            value="<?= e($name) ?>"
                            readonly
                        >

                        <small>
                            Automatically fetched from your account.
                        </small>

                    </div>



                    <!-- EMPLOYEE ID -->

                    <div class="form-group">

                        <label for="employee_id">
                            Employee ID
                        </label>

                        <input
                            type="text"
                            id="employee_id"
                            value="<?= e($employeeId) ?>"
                            readonly
                        >

                    </div>



                    <!-- ROLE-BASED APPROVER -->

                    <div class="form-group">

                        <label for="approver_employee_id">

                            <?= e($approverLabel) ?> <span>*</span>

                        </label>

                        <input
                            type="text"
                            id="approver_employee_id"
                            name="<?= e($approverFieldName) ?>"
                            maxlength="50"
                            placeholder="<?= e($approverPlaceholder) ?>"
                            required
                        >

                        <small>
                            <?= e($approverHelp) ?>
                        </small>

                    </div>



                    <!-- TYPE OF USE -->

                    <div class="form-group">

                        <label for="type_of_use">
                            Type of Use <span>*</span>
                        </label>

                        <select
                            id="type_of_use"
                            name="type_of_use"
                            required
                        >

                            <option value="">
                                Select type of use
                            </option>

                            <option value="Official">Official</option>

                            <option value="VIP">VIP</option>

                            <option value="Guest">Guest</option>

                            <option value="Inspection">Inspection</option>

                            <option value="Emergency">Emergency</option>

                            <option value="Other">Other</option>

                        </select>

                    </div>



                    <!-- REQUEST DATE -->

                    <div class="form-group">

                        <label for="request_date">
                            Request Date
                        </label>

                        <input
                            type="date"
                            id="request_date"
                            name="request_date"
                            value="<?= e($today) ?>"
                            readonly
                        >

                        <small>
                            Automatically generated on submission.
                        </small>

                    </div>



                    <!-- REQUEST TIME -->

                    <div class="form-group">

                        <label for="request_time">
                            Request Time
                        </label>

                        <input
                            type="time"
                            id="request_time"
                            name="request_time"
                            value="<?= e($currentTime) ?>"
                            readonly
                        >

                        <small>
                            Automatically generated on submission.
                        </small>

                    </div>



                    <!-- VEHICLE TYPE -->

                    <div class="form-group">

                        <label for="vehicle_type">
                            Vehicle Type <span>*</span>
                        </label>

                        <select
                            id="vehicle_type"
                            name="vehicle_type"
                            required
                        >

                            <option value="">
                                Select vehicle
                            </option>

                            <option value="Innova">Innova</option>

                            <option value="Etios">Etios</option>

                            <option value="Fortuner">Fortuner</option>

                            <option value="Other">Other</option>

                        </select>

                    </div>



                    <!-- TRAVEL DATE -->

                    <div class="form-group">

                        <label for="travel_date">
                            Travel Date <span>*</span>
                        </label>

                        <input
                            type="date"
                            id="travel_date"
                            name="travel_date"
                            min="<?= e($today) ?>"
                            required
                        >

                    </div>



                    <!-- TRAVEL TIME -->

                    <div class="form-group">

                        <label for="travel_time">
                            Travel Time <span>*</span>
                        </label>

                        <input
                            type="time"
                            id="travel_time"
                            name="travel_time"
                            required
                        >

                    </div>



                    <!-- DEPARTMENT -->

                    <div class="form-group">

                        <label for="department">
                            Department
                        </label>

                        <input
                            type="text"
                            id="department"
                            value="<?= e($department) ?>"
                            readonly
                        >

                    </div>



                    <!-- NUMBER OF DAYS -->

                    <div class="form-group">

                        <label for="duration">
                            Number of Days <span>*</span>
                        </label>

                        <input
                            type="number"
                            id="duration"
                            name="duration"
                            min="1"
                            max="365"
                            step="1"
                            placeholder="Enter number of days"
                            required
                        >

                        <small>
                            Enter the total number of days required.
                        </small>

                    </div>


                </div>

            </div>



            <!-- ======================================
                 SECTION 02
                 JOURNEY DETAILS
            ====================================== -->

            <div class="form-section">


                <div class="section-heading">

                    <div class="section-number">
                        02
                    </div>

                    <div class="section-title">

                        <h3>Journey Details</h3>

                        <p>
                            Pickup location, destination and passenger details
                        </p>

                    </div>

                    <div class="section-icon">

                        <svg viewBox="0 0 24 24" aria-hidden="true">

                            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>

                            <circle cx="12" cy="10" r="2.5"/>

                        </svg>

                    </div>

                </div>



                <div class="form-grid">


                    <!-- REPORTING PLACE -->

                    <div class="form-group">

                        <label for="reporting_place">
                            Reporting Place <span>*</span>
                        </label>

                        <input
                            type="text"
                            id="reporting_place"
                            name="reporting_place"
                            maxlength="255"
                            placeholder="Enter reporting or pickup location"
                            required
                        >

                    </div>



                    <!-- DESTINATION -->

                    <div class="form-group">

                        <label for="destination">
                            Destination <span>*</span>
                        </label>

                        <input
                            type="text"
                            id="destination"
                            name="destination"
                            maxlength="255"
                            placeholder="Enter destination"
                            required
                        >

                    </div>



                    <!-- NUMBER OF PERSONS -->

                    <div class="form-group">

                        <label for="persons">
                            Number of Persons Travelling <span>*</span>
                        </label>

                        <input
                            type="number"
                            id="persons"
                            name="persons"
                            min="1"
                            max="100"
                            placeholder="Enter number of persons"
                            required
                        >

                    </div>


                </div>

            </div>



            <!-- ======================================
                 SECTION 03
                 PURPOSE & APPROVAL DETAILS
            ====================================== -->

            <div class="form-section">


                <div class="section-heading">

                    <div class="section-number">
                        03
                    </div>

                    <div class="section-title">

                        <h3>Purpose & Approval Details</h3>

                        <p>
                            Travel purpose and approval reference information
                        </p>

                    </div>

                    <div class="section-icon">

                        <svg viewBox="0 0 24 24" aria-hidden="true">

                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/>

                            <path d="M14 2v6h6M8 13h8M8 17h5"/>

                        </svg>

                    </div>

                </div>



                <div class="form-grid">


                    <!-- PURPOSE -->

                    <div class="form-group full-width">

                        <label for="purpose">
                            Purpose of Travel <span>*</span>
                        </label>

                        <textarea
                            id="purpose"
                            name="purpose"
                            rows="4"
                            maxlength="2000"
                            placeholder="Describe the purpose of your vehicle requirement..."
                            required
                        ></textarea>

                    </div>



                    <!-- APPROVAL NUMBER -->

                    <div class="form-group full-width">

                        <label for="approval_no">
                            Approval Number
                        </label>

                        <input
                            type="text"
                            id="approval_no"
                            name="approval_no"
                            maxlength="100"
                            placeholder="Enter approval number if available"
                        >

                        <small>
                            Enter the approval reference number, if applicable.
                        </small>

                    </div>


                </div>

            </div>



            <!-- ======================================
                 FORM FOOTER
            ====================================== -->

            <div class="form-footer">


                <p class="required-note">

                    <span>*</span>

                    Required fields must be completed.

                </p>



                <div class="form-actions">


                    <!-- RESET BUTTON -->

                    <button
                        type="reset"
                        class="reset-btn"
                    >

                        <svg viewBox="0 0 24 24" aria-hidden="true">

                            <path d="M3 12a9 9 0 1 0 2.64-6.36L3 8"/>

                            <path d="M3 3v5h5"/>

                        </svg>

                        Reset Form

                    </button>



                    <!-- SUBMIT BUTTON -->

                    <button
                        type="submit"
                        class="submit-btn"
                    >

                        Submit Request

                        <svg viewBox="0 0 24 24" aria-hidden="true">

                            <path d="M5 12h14M13 6l6 6-6 6"/>

                        </svg>

                    </button>


                </div>

            </div>


        </form>

    </section>



    <!-- ==========================================
         PAGE FOOTER
    ========================================== -->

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
