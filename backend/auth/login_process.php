
<?php

// ==========================================
// SAIL VRMS - LOGIN PROCESSING
// GARAGE ROLE INTEGRATION
// ==========================================

// START SESSION

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// DATABASE CONNECTION

require_once __DIR__ . "/../config/database.php";

date_default_timezone_set("Asia/Kolkata");


// ==========================================
// 1. ALLOW POST ONLY
// ==========================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: ../../frontend/pages/login.php");
    exit;

}


// ==========================================
// 2. GET FORM VALUES
// ==========================================

$employeeId = trim($_POST["employee_id"] ?? "");

$password = $_POST["password"] ?? "";


// ==========================================
// 3. VALIDATE EMPTY FIELDS
// ==========================================

if ($employeeId === "" || $password === "") {

    $_SESSION["login_error"] =
        "Enter Employee ID and Password";

    header("Location: ../../frontend/pages/login.php");
    exit;

}


// ==========================================
// 4. FIND EMPLOYEE
// ==========================================

$sql = "
    SELECT
        employee_id,
        full_name,
        password_hash,
        role,
        department,
        status
    FROM employees
    WHERE employee_id = ?
    LIMIT 1
";

$stmt = $conn->prepare($sql);

if (!$stmt) {

    error_log("Login query error: " . $conn->error);

    $_SESSION["login_error"] =
        "Something went wrong. Please try again.";

    header("Location: ../../frontend/pages/login.php");
    exit;

}


$stmt->bind_param("s", $employeeId);

$stmt->execute();

$result = $stmt->get_result();

$employee = $result->fetch_assoc();

$stmt->close();


// ==========================================
// 5. VERIFY CREDENTIALS
// ==========================================

if (
    $employee &&
    password_verify($password, $employee["password_hash"])
) {


    // ======================================
    // CHECK ACCOUNT STATUS
    // ======================================

    if (
        strtoupper(trim($employee["status"] ?? "")) !== "ACTIVE"
    ) {

        $_SESSION["login_error"] =
            "Your account is inactive. Contact Administrator.";

        header("Location: ../../frontend/pages/login.php");
        exit;

    }


    // ======================================
    // REGENERATE SESSION ID
    // ======================================

    session_regenerate_id(true);


    // ======================================
    // STORE EMPLOYEE DETAILS
    // ======================================

    $_SESSION["logged_in"] = true;

    $_SESSION["employee_id"] = $employee["employee_id"];

    $_SESSION["employee_name"] = $employee["full_name"];

    $_SESSION["role"] = strtoupper(
        trim($employee["role"] ?? "EMPLOYEE")
    );

    $_SESSION["department"] =
        $employee["department"] ?? "Not assigned";


    // CLEAR LOGIN ERROR

    unset($_SESSION["login_error"]);


    // ======================================
    // 6. ROLE-BASED REDIRECTION
    // ======================================

    $role = $_SESSION["role"];


    switch ($role) {


        // ADMIN

        case "ADMIN":

            header(
                "Location: ../../frontend/pages/admin_dashboard.php"
            );

            exit;


        // HOD

        case "HOD":

            header(
                "Location: ../../frontend/pages/hod_requests.php"
            );

            exit;


        // CGM

        case "CGM":

            header(
                "Location: ../../frontend/pages/cgm_requests.php"
            );

            exit;


        // ED

        case "ED":

            header(
                "Location: ../../frontend/pages/ed_requests.php"
            );

            exit;


        // GARAGE OPERATOR

        case "GARAGE":

            header(
                "Location: ../../frontend/pages/garage_dashboard.php"
            );

            exit;


        // EMPLOYEE

        case "EMPLOYEE":
        case "USER":

            header(
                "Location: ../../frontend/pages/dashboard.php"
            );

            exit;


        // UNKNOWN ROLE

        default:

            session_unset();

            session_destroy();

            header(
                "Location: ../../frontend/pages/login.php"
            );

            exit;

    }


} else {


    // ======================================
    // INVALID LOGIN
    // ======================================

    $_SESSION["login_error"] =
        "Invalid Employee ID or Password";

    header("Location: ../../frontend/pages/login.php");
    exit;

}

?>
