
<?php
// ==========================================
// SAIL - SALEM STEEL PLANT
// VEHICLE REQUISITION MANAGEMENT SYSTEM
// SUBMIT VEHICLE REQUEST BACKEND
//
// EMPLOYEE → HOD → CGM → ED
// HOD → CGM → ED
// CGM → ED
// ==========================================


// ==========================================
// 1. AUTHENTICATION AND DATABASE
// ==========================================

require_once __DIR__ . "/../includes/auth_check.php";
require_once __DIR__ . "/../config/database.php";

date_default_timezone_set("Asia/Kolkata");

$conn->query("SET time_zone = '+05:30'");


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

$employeeId = trim(
    (string)($_SESSION["employee_id"] ?? "")
);

$department = trim(
    (string)($_SESSION["department"] ?? "")
);

$role = strtoupper(
    trim((string)($_SESSION["role"] ?? "EMPLOYEE"))
);


if ($employeeId === "" || $department === "") {

    requestError(
        "Employee session expired. Please login again."
    );

}


// ==========================================
// 5. ROLE VALIDATION
// ==========================================

$allowedRoles = [
    "EMPLOYEE",
    "USER",
    "HOD",
    "CGM"
];

if (!in_array($role, $allowedRoles, true)) {

    requestError(
        "Your account is not permitted to create vehicle requests."
    );

}

$isHod = ($role === "HOD");

$isCgm = ($role === "CGM");


// ==========================================
// 6. CSRF VALIDATION
// ==========================================

$csrfToken = $_POST["csrf_token"] ?? "";

$sessionToken = $_SESSION["csrf_token"] ?? "";

if (
    !is_string($csrfToken) ||
    empty($sessionToken) ||
    !hash_equals($sessionToken, $csrfToken)
) {

    requestError(
        "Invalid submission. Please refresh the page."
    );

}


// ==========================================
// 7. GET FORM DATA
// ==========================================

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
// 8. ROLE-BASED APPROVER ID
// ==========================================

if ($isCgm) {

    // CGM enters ED Employee ID.

    $approverEmployeeId = trim(
        $_POST["ed_employee_id"] ?? ""
    );

    $requiredApproverRole = "ED";

} elseif ($isHod) {

    // HOD enters CGM Employee ID.

    $approverEmployeeId = trim(
        $_POST["cgm_employee_id"] ?? ""
    );

    $requiredApproverRole = "CGM";

} else {

    // Employee enters HOD Employee ID.

    $approverEmployeeId = trim(
        $_POST["hod_employee_id"] ?? ""
    );

    $requiredApproverRole = "HOD";

}


if ($approverEmployeeId === "") {

    requestError(
        "Please enter the required " .
        $requiredApproverRole .
        " Employee ID."
    );

}


// ==========================================
// 9. VALIDATE APPROVER EMPLOYEE ID
// ==========================================

$approverSql = "

    SELECT employee_id

    FROM employees

    WHERE employee_id = ?

      AND UPPER(TRIM(role)) = ?

      AND UPPER(TRIM(status)) = 'ACTIVE'

    LIMIT 1

";


$approverStmt = $conn->prepare($approverSql);

if (!$approverStmt) {

    error_log(
        "Approver SQL Error: " . $conn->error
    );

    requestError(
        "Unable to validate approver details."
    );

}


$approverStmt->bind_param(
    "ss",
    $approverEmployeeId,
    $requiredApproverRole
);


if (!$approverStmt->execute()) {

    error_log(
        "Approver Execution Error: " . $approverStmt->error
    );

    $approverStmt->close();

    requestError(
        "Unable to validate approver details."
    );

}


$approverStmt->store_result();

$approverExists = ($approverStmt->num_rows > 0);

$approverStmt->close();


if (!$approverExists) {

    requestError(

        "Invalid " .
        $requiredApproverRole .
        " Employee ID. Please enter an active " .
        $requiredApproverRole .
        " Employee ID."

    );

}


// ==========================================
// 10. AUTOMATIC REQUEST DATE AND TIME
// ==========================================

$requestDate = date("Y-m-d");

$requestTime = date("H:i:s");

$requestDateTime = date("Y-m-d H:i:s");


// ==========================================
// 11. ALLOWED FORM VALUES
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
// 12. VALIDATE NUMBER OF DAYS
// ==========================================

$durationDays = filter_var(
    $durationInput,
    FILTER_VALIDATE_INT
);


if (
    $durationDays === false ||
    $durationDays < 1 ||
    $durationDays > 365
) {

    requestError(
        "Please enter a valid number of days (1 to 365)."
    );

}


$duration = $durationDays . (

    $durationDays === 1
        ? " Day"
        : " Days"

);


// ==========================================
// 13. VALIDATE PASSENGERS
// ==========================================

$passengerCount = filter_var(
    $persons,
    FILTER_VALIDATE_INT
);


if (
    $passengerCount === false ||
    $passengerCount < 1 ||
    $passengerCount > 100
) {

    requestError(
        "Please enter a valid passenger count (1 to 100)."
    );

}


// ==========================================
// 14. VALIDATE REQUIRED FIELDS
// ==========================================

if (

    !in_array($typeOfUse, $allowedTypes, true) ||

    !in_array($vehicleType, $allowedVehicles, true) ||

    $travelDate === "" ||

    $travelTime === "" ||

    $reportingPlace === "" ||

    $destination === "" ||

    $purpose === ""

) {

    requestError(
        "Please fill in all required fields correctly."
    );

}


// ==========================================
// 15. VALIDATE TRAVEL DATE
// ==========================================

function isValidDate($date)
{
    $d = DateTime::createFromFormat(
        "!Y-m-d",
        $date
    );

    return $d && $d->format("Y-m-d") === $date;
}


if (!isValidDate($travelDate)) {

    requestError("Invalid travel date.");

}


if ($travelDate < date("Y-m-d")) {

    requestError(
        "Travel date cannot be in the past."
    );

}


// ==========================================
// 16. VALIDATE TRAVEL TIME
// ==========================================

$time = DateTime::createFromFormat(
    "!H:i",
    $travelTime
);


if (
    !$time ||
    $time->format("H:i") !== $travelTime
) {

    requestError("Invalid travel time.");

}


// ==========================================
// 17. VALIDATE TEXT LENGTHS
// ==========================================

if (

    strlen($approverEmployeeId) > 50 ||

    strlen($reportingPlace) > 255 ||

    strlen($destination) > 255 ||

    strlen($purpose) > 2000 ||

    strlen($approvalNo) > 100

) {

    requestError(
        "One or more fields exceed the allowed length."
    );

}


// ==========================================
// 18. ROLE-BASED APPROVAL ASSIGNMENT
// ==========================================

// Initialize all approver IDs.

$hodEmployeeId = "";

$cgmEmployeeId = "";

$edEmployeeId = "";


// Initialize timestamps.

$hodForwardedAt = null;

$cgmForwardedAt = null;


// ==========================================
// EMPLOYEE REQUEST
// EMPLOYEE → HOD → CGM → ED
// ==========================================

if (!$isHod && !$isCgm) {

    $hodEmployeeId = $approverEmployeeId;

    $cgmEmployeeId = "";

    $edEmployeeId = "";

    $hodStatus = "Pending";

    $cgmStatus = "Pending";

    $edStatus = "Pending";

    $overallStatus = "Pending";

}


// ==========================================
// HOD REQUEST
// HOD → CGM → ED
// ==========================================

elseif ($isHod) {

    // Logged-in HOD is recorded automatically.

    $hodEmployeeId = $employeeId;

    // Entered CGM ID.

    $cgmEmployeeId = $approverEmployeeId;

    $edEmployeeId = "";

    // HOD approval is skipped.

    $hodStatus = "Forwarded";

    $cgmStatus = "Pending";

    $edStatus = "Pending";

    $overallStatus = "Pending";

    // HOD submission time.

    $hodForwardedAt = $requestDateTime;

}


// ==========================================
// CGM REQUEST
// CGM → ED
// ==========================================

else {

    // No HOD approval is required.

    $hodEmployeeId = "";

    // Logged-in CGM is recorded automatically.

    $cgmEmployeeId = $employeeId;

    // Directly assign entered ED.

    $edEmployeeId = $approverEmployeeId;

    // HOD approval is skipped.

    $hodStatus = "Forwarded";

    // CGM approval is also skipped because CGM submitted it.

    $cgmStatus = "Forwarded";

    // ED must review and make the final decision.

    $edStatus = "Pending";

    $overallStatus = "Pending";

    // Record direct CGM forwarding timestamp.

    $cgmForwardedAt = $requestDateTime;

}


// ==========================================
// 19. INSERT INTO VEHICLE_REQUESTS
// ==========================================

$sql = "

    INSERT INTO vehicle_requests (

        employee_id,

        type_of_use,

        hod_employee_id,

        cgm_employee_id,

        ed_employee_id,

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

        overall_status,

        hod_forwarded_at,

        cgm_forwarded_at

    )

    VALUES (

        ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,

        ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?

    )

";


$stmt = $conn->prepare($sql);


if (!$stmt) {

    error_log(
        "SQL Prepare Error: " . $conn->error
    );

    requestError(
        "Unable to prepare your vehicle request."
    );

}


// ==========================================
// 20. BIND PARAMETERS
// ==========================================

// 13 strings
// 1 integer (passengers)
// 9 strings

$types = str_repeat("s", 13) .
         "i" .
         str_repeat("s", 9);


$stmt->bind_param(

    $types,

    $employeeId,

    $typeOfUse,

    $hodEmployeeId,

    $cgmEmployeeId,

    $edEmployeeId,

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

    $overallStatus,

    $hodForwardedAt,

    $cgmForwardedAt

);


// ==========================================
// 21. EXECUTE QUERY
// ==========================================

if (!$stmt->execute()) {

    error_log(
        "SQL Insert Error: " . $stmt->error
    );

    $stmt->close();

    requestError(
        "Vehicle request submission failed. Please try again."
    );

}


// ==========================================
// 22. GET NEW REQUEST ID
// ==========================================

$requestId = $stmt->insert_id;

$stmt->close();

$conn->close();


// ==========================================
// 23. SUCCESS MESSAGE
// ==========================================

unset($_SESSION["csrf_token"]);

$_SESSION["request_success"] =

    "Vehicle Request #" .
    $requestId .
    " submitted successfully!";


// ==========================================
// 24. REDIRECT
// ==========================================

header(
    "Location: ../../frontend/pages/my_request.php?submitted=1"
);

exit;

?>
