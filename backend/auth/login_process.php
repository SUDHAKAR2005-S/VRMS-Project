
<?php

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Connect to MySQL database
require_once "../config/database.php";

// Set timezone
date_default_timezone_set("Asia/Kolkata");

// Allow only POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../../frontend/pages/login.php");
    exit;
}

// Get form values
$employeeId = trim($_POST["employee_id"] ?? "");
$password = $_POST["password"] ?? "";

// Validate empty fields
if ($employeeId === "" || $password === "") {
    $_SESSION["login_error"] = "Enter Employee ID and Password";
    header("Location: ../../frontend/pages/login.php");
    exit;
}

// Find employee from database
$sql = "SELECT employee_id, full_name, password_hash, role, department, status
        FROM employees
        WHERE employee_id = ?
        LIMIT 1";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    error_log("Login query error: " . $conn->error);

    $_SESSION["login_error"] = "Something went wrong. Please try again.";

    header("Location: ../../frontend/pages/login.php");
    exit;
}

$stmt->bind_param("s", $employeeId);
$stmt->execute();

$result = $stmt->get_result();
$employee = $result->fetch_assoc();

$stmt->close();

// Check employee credentials
if ($employee && password_verify($password, $employee["password_hash"])) {

    // Check account status
    if (strtoupper(trim($employee["status"] ?? "")) !== "ACTIVE") {

        $_SESSION["login_error"] = "Your account is inactive. Contact Administrator.";

        header("Location: ../../frontend/pages/login.php");
        exit;
    }

    // Regenerate session ID for security
    session_regenerate_id(true);

    // Store employee details in session
    $_SESSION["logged_in"] = true;
    $_SESSION["employee_id"] = $employee["employee_id"];
    $_SESSION["employee_name"] = $employee["full_name"];
    $_SESSION["role"] = strtoupper(trim($employee["role"] ?? "USER"));
    $_SESSION["department"] = $employee["department"] ?? "Not assigned";

    // Clear previous login errors
    unset($_SESSION["login_error"]);

    // Get employee role
    $role = $_SESSION["role"];

    // =====================================
    // REDIRECT BASED ON EMPLOYEE ROLE
    // =====================================

    switch ($role) {

        case "ADMIN":

            header("Location: ../../frontend/pages/admin_dashboard.php");
            exit;

        case "HOD":

            header("Location: ../../frontend/pages/hod_requests.php");
            exit;

        case "CGM":

            header("Location: ../../frontend/pages/cgm_requests.php");
            exit;

        case "ED":

            header("Location: ../../frontend/pages/ed_requests.php");
            exit;

        case "EMPLOYEE":
        case "USER":
        default:

            header("Location: ../../frontend/pages/dashboard.php");
            exit;
    }

} else {

    // Invalid login
    $_SESSION["login_error"] = "Invalid Employee ID or Password";

    header("Location: ../../frontend/pages/login.php");
    exit;
}

?>
