<?php
// =============================================
// SAIL VRMS - APPROVAL STATUS BACKEND
// HOD → CGM → ED
// =============================================

require_once __DIR__ . "/../includes/auth_check.php";
require_once __DIR__ . "/../config/database.php";

date_default_timezone_set("Asia/Kolkata");

$conn->query("SET time_zone = '+05:30'");

// =============================================
// SESSION DETAILS
// =============================================

$name       = $_SESSION["employee_name"] ?? "Employee";
$employeeId = trim($_SESSION["employee_id"] ?? "");
$role       = strtoupper(trim($_SESSION["role"] ?? "USER"));

if ($employeeId === "") {
    header("Location: login.php");
    exit;
}

$dashboardLink = ($role === "ADMIN")
    ? "admin_dashboard.php"
    : "dashboard.php";

// =============================================
// HELPER FUNCTIONS
// =============================================

function approvalEscape($value)
{
    return htmlspecialchars(
        (string)($value ?? ""),
        ENT_QUOTES,
        "UTF-8"
    );
}

function formatDateTime($value)
{
    if (empty($value) || $value === "0000-00-00 00:00:00") {
        return "Not yet recorded";
    }

    $timestamp = strtotime($value);

    return $timestamp
        ? date("d-m-Y h:i A", $timestamp)
        : "Not yet recorded";
}

function formatDate($value)
{
    if (empty($value) || $value === "0000-00-00") {
        return "—";
    }

    $timestamp = strtotime($value);

    return $timestamp
        ? date("d-m-Y", $timestamp)
        : "—";
}

function statusClass($status)
{
    $status = strtolower(trim((string)$status));

    if ($status === "approved") {
        return "approved";
    }

    if ($status === "rejected") {
        return "rejected";
    }

    if ($status === "forwarded") {
        return "forwarded";
    }

    return "pending";
}

function statusIcon($status)
{
    $status = strtolower(trim((string)$status));

    if ($status === "approved" || $status === "forwarded") {
        return "fa-check";
    }

    if ($status === "rejected") {
        return "fa-xmark";
    }

    return "fa-clock";
}

// =============================================
// GET REQUEST ID
// Supports request_id and legacy id
// =============================================

$requestId = filter_input(
    INPUT_GET,
    "request_id",
    FILTER_VALIDATE_INT
);

if (!$requestId) {
    $requestId = filter_input(
        INPUT_GET,
        "id",
        FILTER_VALIDATE_INT
    );
}

if (!$requestId || $requestId <= 0) {
    http_response_code(400);
    exit("Invalid vehicle request. Please open this page from My Requests.");
}

// =============================================
// FETCH REQUEST
// Employee can view only their own request
// =============================================

$sql = "
    SELECT *
    FROM vehicle_requests
    WHERE request_id = ?
      AND employee_id = ?
    LIMIT 1
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    error_log("Approval status prepare error: " . $conn->error);
    http_response_code(500);
    exit("Unable to retrieve vehicle request.");
}

$stmt->bind_param("is", $requestId, $employeeId);

if (!$stmt->execute()) {
    error_log("Approval status execute error: " . $stmt->error);
    $stmt->close();

    http_response_code(500);
    exit("Unable to retrieve vehicle request.");
}

// =============================================
// FETCH RESULT WITHOUT get_result()
// =============================================

$resultMetadata = $stmt->result_metadata();

if (!$resultMetadata) {
    $stmt->close();

    http_response_code(404);
    exit("Invalid vehicle request or you do not have permission to view it.");
}

$fields = $resultMetadata->fetch_fields();

$rowData = [];
$bindReferences = [];

foreach ($fields as $field) {
    $rowData[$field->name] = null;
    $bindReferences[] = &$rowData[$field->name];
}

call_user_func_array(
    [$stmt, "bind_result"],
    $bindReferences
);

$request = null;

if ($stmt->fetch()) {
    $request = [];

    foreach ($rowData as $column => $value) {
        $request[$column] = $value;
    }
}

$resultMetadata->free();
$stmt->close();

if (!$request) {
    http_response_code(404);
    exit("Invalid vehicle request or you do not have permission to view it.");
}

// =============================================
// REQUEST STATUS DETAILS
// =============================================

$hodStatus = trim($request["hod_status"] ?? "Pending");
$cgmStatus = trim($request["cgm_status"] ?? "Pending");
$edStatus  = trim($request["ed_status"] ?? "Pending");

$overallStatus = trim($request["overall_status"] ?? "Pending");

$hodForwardedAt = $request["hod_forwarded_at"] ?? null;
$cgmForwardedAt = $request["cgm_forwarded_at"] ?? null;
$edDecidedAt    = $request["ed_decided_at"] ?? null;

$hodLower = strtolower($hodStatus);
$cgmLower = strtolower($cgmStatus);
$edLower  = strtolower($edStatus);
$overallLower = strtolower($overallStatus);

$hodClass = statusClass($hodStatus);
$cgmClass = statusClass($cgmStatus);
$edClass  = statusClass($edStatus);

$hodIsRejected = ($hodLower === "rejected");
$cgmIsRejected = ($cgmLower === "rejected");
$edIsRejected  = ($edLower === "rejected");

$hodIsCurrent = ($hodLower === "pending");

$cgmIsCurrent = (
    $hodLower === "forwarded" &&
    $cgmLower === "pending"
);

$edIsCurrent = (
    $cgmLower === "forwarded" &&
    $edLower === "pending"
);

// =============================================
// OVERALL STATUS MESSAGE
// =============================================

if ($overallLower === "approved") {

    $overallMessage = "Your vehicle request has been approved by ED.";
    $overallMessageClass = "success";

} elseif (
    $overallLower === "rejected" ||
    $hodIsRejected ||
    $cgmIsRejected ||
    $edIsRejected
) {

    if ($hodIsRejected) {
        $overallMessage = "Your request was rejected at the HOD approval stage.";
    } elseif ($cgmIsRejected) {
        $overallMessage = "Your request was rejected at the CGM approval stage.";
    } elseif ($edIsRejected) {
        $overallMessage = "Your request was rejected at the ED approval stage.";
    } else {
        $overallMessage = "Your vehicle request has been rejected.";
    }

    $overallMessageClass = "danger";

} elseif ($edIsCurrent) {

    $overallMessage = "Your request has been forwarded to ED and is awaiting a decision.";
    $overallMessageClass = "info";

} elseif ($cgmIsCurrent) {

    $overallMessage = "Your request has been forwarded to CGM and is awaiting review.";
    $overallMessageClass = "info";

} elseif ($hodIsCurrent) {

    $overallMessage = "Your request is waiting for HOD approval.";
    $overallMessageClass = "info";

} else {

    $overallMessage = "Your request approval process is being updated.";
    $overallMessageClass = "info";
}
?>