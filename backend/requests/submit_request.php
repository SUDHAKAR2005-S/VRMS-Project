
<?php
// ==========================================
// SAIL - SALEM STEEL PLANT
// VEHICLE REQUISITION MANAGEMENT SYSTEM
// SUBMIT VEHICLE REQUEST BACKEND
// ==========================================

// ==========================================
// 1. AUTHENTICATION AND DATABASE
// ==========================================

require_once __DIR__ . "/../includes/auth_check.php";
require_once __DIR__ . "/../config/database.php";

date_default_timezone_set("Asia/Kolkata");

// ==========================================
// 2. ERROR REDIRECT
// ==========================================

function requestError($message)
{
    $_SESSION["request_error"] = $message;

    header("Location: ../../frontend/pages/request.php");
    exit;
}

// ==========================================
// 3. CHECK POST METHOD
// ==========================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../../frontend/pages/request.php");
    exit;
}

// ==========================================
// 4. EMPLOYEE SESSION
// ==========================================

$employeeId = $_SESSION["employee_id"] ?? "";
$department = $_SESSION["department"] ?? "";

if ($employeeId === "" || $department === "") {
    requestError("Employee session expired. Please login again.");
}

// ==========================================
// 5. CSRF VALIDATION
// ==========================================

$csrfToken = $_POST["csrf_token"] ?? "";
$sessionToken = $_SESSION["csrf_token"] ?? "";

if (
    empty($sessionToken) ||
    !hash_equals($sessionToken, $csrfToken)
) {
    requestError("Invalid submission. Please refresh the page.");
}

// ==========================================
// 6. GET FORM DATA
// ==========================================

$hodEmployeeId = trim($_POST["hod_employee_id"] ?? "");
$typeOfUse = trim($_POST["type_of_use"] ?? "");
$vehicleType = trim($_POST["vehicle_type"] ?? "");
$travelDate = trim($_POST["travel_date"] ?? "");
$travelTime = trim($_POST["travel_time"] ?? "");

$durationInput = trim($_POST["duration"] ?? "");

$reportingPlace = trim($_POST["reporting_place"] ?? "");
$destination = trim($_POST["destination"] ?? "");
$persons = $_POST["persons"] ?? "";
$purpose = trim($_POST["purpose"] ?? "");
$approvalNo = trim($_POST["approval_no"] ?? "");

// ==========================================
// 7. AUTOMATIC REQUEST DATE AND TIME
// ==========================================

$requestDate = date("Y-m-d");
$requestTime = date("H:i:s");

// ==========================================
// 8. ALLOWED FORM VALUES
// ==========================================

$allowedTypes = [
    "Official",
    "VIP",
    "Guest",
    "Inspection",
    "Emergency",
    "Other"
];

$allowedVehicles = [
    "Innova",
    "Etios",
    "Fortuner",
    "Other"
];

// ==========================================
// 9. VALIDATE NUMBER OF DAYS
// ==========================================

// Frontend sends a number such as 1, 2, 3, etc.
// Store it in the database as "1 Day", "2 Days", etc.

$durationDays = filter_var(
    $durationInput,
    FILTER_VALIDATE_INT
);

if (
    $durationDays === false ||
    $durationDays < 1 ||
    $durationDays > 365
) {
    requestError("Please enter a valid number of days (1 to 365).");
}

$duration = $durationDays . (
    $durationDays === 1 ? " Day" : " Days"
);

// ==========================================
// 10. VALIDATE REQUIRED FIELDS
// ==========================================

$passengerCount = filter_var(
    $persons,
    FILTER_VALIDATE_INT
);

if (
    $hodEmployeeId === "" ||
    !in_array($typeOfUse, $allowedTypes, true) ||
    !in_array($vehicleType, $allowedVehicles, true) ||
    $travelDate === "" ||
    $travelTime === "" ||
    $reportingPlace === "" ||
    $destination === "" ||
    $purpose === "" ||
    $passengerCount === false ||
    $passengerCount < 1 ||
    $passengerCount > 100
) {
    requestError("Please fill in all required fields correctly.");
}

// ==========================================
// 11. VALIDATE TRAVEL DATE
// ==========================================

function isValidDate($date)
{
    $d = DateTime::createFromFormat("!Y-m-d", $date);

    return $d && $d->format("Y-m-d") === $date;
}

if (!isValidDate($travelDate)) {
    requestError("Invalid travel date.");
}

if ($travelDate < date("Y-m-d")) {
    requestError("Travel date cannot be in the past.");
}

// ==========================================
// 12. VALIDATE TRAVEL TIME
// ==========================================

$time = DateTime::createFromFormat("!H:i", $travelTime);

if (!$time || $time->format("H:i") !== $travelTime) {
    requestError("Invalid travel time.");
}

// ==========================================
// 13. VALIDATE TEXT LENGTHS
// ==========================================

if (
    strlen($hodEmployeeId) > 50 ||
    strlen($reportingPlace) > 255 ||
    strlen($destination) > 255 ||
    strlen($purpose) > 2000 ||
    strlen($approvalNo) > 100
) {
    requestError("One or more fields exceed the allowed length.");
}

// ==========================================
// 14. INSERT INTO VEHICLE_REQUESTS
// ==========================================

$sql = "INSERT INTO vehicle_requests (
    employee_id,
    type_of_use,
    hod_employee_id,
    purpose,
    vehicle_type,
    department,
    reporting_place,
    destination,
    travel_date,
    travel_time,
    duration,
    passengers,
    request_date,
    request_time,
    approval_no,
    hod_status,
    cgm_status,
    ed_status,
    overall_status
) VALUES (
    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    error_log("SQL Prepare Error: " . $conn->error);

    requestError("Unable to prepare your vehicle request.");
}

// ==========================================
// 15. APPROVAL STATUS VALUES
// ==========================================

$hodStatus = "Pending";
$cgmStatus = "Pending";
$edStatus = "Pending";
$overallStatus = "Pending";

// ==========================================
// 16. BIND PARAMETERS
// ==========================================

$stmt->bind_param(
    "sssssssssssisssssss",

    $employeeId,
    $typeOfUse,
    $hodEmployeeId,
    $purpose,
    $vehicleType,
    $department,
    $reportingPlace,
    $destination,
    $travelDate,
    $travelTime,
    $duration,
    $passengerCount,
    $requestDate,
    $requestTime,
    $approvalNo,
    $hodStatus,
    $cgmStatus,
    $edStatus,
    $overallStatus
);

// ==========================================
// 17. EXECUTE QUERY
// ==========================================

if (!$stmt->execute()) {

    error_log("SQL Insert Error: " . $stmt->error);

    $stmt->close();
    $conn->close();

    requestError("Vehicle request submission failed. Please try again.");
}

// ==========================================
// 18. GET NEW REQUEST ID
// ==========================================

$requestId = $stmt->insert_id;

$stmt->close();
$conn->close();

// ==========================================
// 19. SUCCESS MESSAGE
// ==========================================

unset($_SESSION["csrf_token"]);

$_SESSION["request_success"] =
    "Vehicle Request #" . $requestId .
    " submitted successfully!";

// ==========================================
// 20. REDIRECT
// ==========================================

header(
    "Location: ../../frontend/pages/my_request.php?submitted=1"
);

exit;

?>
