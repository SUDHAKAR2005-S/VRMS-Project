<?php
// ==================================================
// SAIL - SALEM STEEL PLANT
// ED FINAL VEHICLE REQUEST APPROVAL - BACKEND
// HOD → CGM → ED
// ==================================================

require_once __DIR__ . "/../includes/auth_check.php";
require_once __DIR__ . "/../config/database.php";

date_default_timezone_set("Asia/Kolkata");

$conn->query("SET time_zone = '+05:30'");

// ==================================================
// 1. ED SESSION DETAILS AND ACCESS CONTROL
// ==================================================

$employeeId = trim((string)($_SESSION["employee_id"] ?? ""));
$name = $_SESSION["employee_name"] ?? "ED";
$department = $_SESSION["department"] ?? "Not assigned";
$role = strtoupper(trim((string)($_SESSION["role"] ?? "")));

if ($role !== "ED") {
    header("Location: ../../frontend/pages/dashboard.php");
    exit;
}

if ($employeeId === "") {
    header("Location: ../../frontend/pages/login.php");
    exit;
}

// ==================================================
// 2. HELPER FUNCTIONS
// ==================================================

function e($value)
{
    return htmlspecialchars(
        (string)($value ?? ""),
        ENT_QUOTES | ENT_SUBSTITUTE,
        "UTF-8"
    );
}

function formatDate($value)
{
    if (empty($value) || $value === "0000-00-00") {
        return "Not available";
    }

    $timestamp = strtotime((string)$value);

    return $timestamp !== false
        ? date("d M Y", $timestamp)
        : "Not available";
}

function formatTime($value)
{
    if (empty($value)) {
        return "Not available";
    }

    $timestamp = strtotime((string)$value);

    return $timestamp !== false
        ? date("h:i A", $timestamp)
        : "Not available";
}

function formatDateTime($value)
{
    if (empty($value)) {
        return "Not available";
    }

    $timestamp = strtotime((string)$value);

    return $timestamp !== false
        ? date("d M Y, h:i A", $timestamp)
        : "Not available";
}

// ==================================================
// 3. CSRF TOKEN
// ==================================================

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION["csrf_token"];

// ==================================================
// 4. HANDLE ED APPROVAL / REJECTION
// ==================================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $submittedToken = $_POST["csrf_token"] ?? "";
    $sessionToken = $_SESSION["csrf_token"] ?? "";

    if (
        !is_string($submittedToken) ||
        $sessionToken === "" ||
        !hash_equals($sessionToken, $submittedToken)
    ) {

        $_SESSION["ed_message"] = [
            "type" => "error",
            "text" => "Invalid submission. Please refresh the page and try again."
        ];

        header("Location: ../../frontend/pages/ed_requests.php");
        exit;
    }

    $requestId = filter_var(
        $_POST["request_id"] ?? "",
        FILTER_VALIDATE_INT
    );

    if (!$requestId || $requestId < 1) {

        $_SESSION["ed_message"] = [
            "type" => "error",
            "text" => "Invalid vehicle request."
        ];

        header("Location: ../../frontend/pages/ed_requests.php");
        exit;
    }

    $postedAction = $_POST["action"] ?? "";

    $action = is_string($postedAction)
        ? strtolower(trim($postedAction))
        : "";

    if (!in_array($action, ["approve", "reject"], true)) {

        $_SESSION["ed_message"] = [
            "type" => "error",
            "text" => "Invalid approval action."
        ];

        header("Location: ../../frontend/pages/ed_requests.php");
        exit;
    }

    $newStatus = ($action === "approve")
        ? "Approved"
        : "Rejected";

    // ==================================================
    // UPDATE ED APPROVAL / REJECTION
    // ==================================================

    $updateSql = "
        UPDATE vehicle_requests

        SET
            ed_status = ?,
            overall_status = ?,
            ed_decided_at = NOW()

        WHERE
            request_id = ?
            AND ed_employee_id = ?
            AND cgm_status = 'Forwarded'
            AND ed_status = 'Pending'
    ";

    $updateStmt = $conn->prepare($updateSql);

    if (!$updateStmt) {

        error_log("ED Update Prepare Error: " . $conn->error);

        $_SESSION["ed_message"] = [
            "type" => "error",
            "text" => "Database error. Unable to process this request."
        ];

    } else {

        $updateStmt->bind_param(
            "ssis",
            $newStatus,
            $newStatus,
            $requestId,
            $employeeId
        );

        if (!$updateStmt->execute()) {

            error_log(
                "ED Update Execute Error: " . $updateStmt->error
            );

            $_SESSION["ed_message"] = [
                "type" => "error",
                "text" => "Something went wrong while processing the request."
            ];

        } elseif ($updateStmt->affected_rows === 1) {

            $decisionText = ($action === "approve")
                ? "approved"
                : "rejected";

            $_SESSION["ed_message"] = [
                "type" => "success",
                "text" => "Request #" . $requestId .
                    " successfully " . $decisionText . "."
            ];

        } else {

            // ==========================================
            // CHECK WHY REQUEST WAS NOT UPDATED
            // ==========================================

            $checkSql = "
                SELECT
                    ed_employee_id,
                    cgm_status,
                    ed_status

                FROM vehicle_requests

                WHERE request_id = ?

                LIMIT 1
            ";

            $checkStmt = $conn->prepare($checkSql);

            $errorText = "This request could not be processed.";

            if ($checkStmt) {

                $checkStmt->bind_param("i", $requestId);

                $checkStmt->execute();

                $checkResult = $checkStmt->get_result();

                $checkRow = $checkResult->fetch_assoc();

                if (!$checkRow) {

                    $errorText = "Vehicle request not found.";

                } elseif ($checkRow["ed_employee_id"] !== $employeeId) {

                    $errorText = "This request is not assigned to your ED account.";

                } elseif ($checkRow["cgm_status"] !== "Forwarded") {

                    $errorText = "The CGM has not forwarded this request.";

                } elseif ($checkRow["ed_status"] !== "Pending") {

                    $errorText = "This request has already been processed.";
                }

                $checkStmt->close();
            }

            $_SESSION["ed_message"] = [
                "type" => "error",
                "text" => $errorText
            ];
        }

        $updateStmt->close();
    }

    header("Location: ../../frontend/pages/ed_requests.php");
    exit;
}

// ==================================================
// 5. FLASH MESSAGE
// ==================================================

$edMessage = $_SESSION["ed_message"] ?? null;

unset($_SESSION["ed_message"]);

// ==================================================
// 6. FETCH ED PENDING REQUESTS WITH EMPLOYEE NAME
// ==================================================

$pendingRequests = [];
$totalPending = 0;
$queryError = false;

/*
    EMPLOYEE NAME LOOKUP

    employees.employee_id
           =
    vehicle_requests.employee_id

    Employee name is retrieved from employees.full_name.

    LEFT JOIN ensures that vehicle requests are still
    returned even if employee details are missing.
*/

$sql = "
    SELECT

        vr.request_id,
        vr.employee_id,

        COALESCE(
            NULLIF(TRIM(emp.full_name), ''),
            ''
        ) AS employee_name,

        vr.type_of_use,
        vr.purpose,
        vr.vehicle_type,
        vr.department,
        vr.reporting_place,
        vr.destination,
        vr.travel_date,
        vr.travel_time,
        vr.duration,
        vr.passengers,
        vr.request_date,
        vr.request_time,
        vr.approval_no,
        vr.cgm_employee_id,
        vr.cgm_forwarded_at

    FROM vehicle_requests AS vr

    LEFT JOIN employees AS emp
        ON emp.employee_id = vr.employee_id

    WHERE
        vr.ed_employee_id = ?
        AND vr.cgm_status = 'Forwarded'
        AND vr.ed_status = 'Pending'

    ORDER BY
        vr.cgm_forwarded_at DESC,
        vr.request_id DESC
";

$stmt = $conn->prepare($sql);

if ($stmt) {

    $stmt->bind_param("s", $employeeId);

    if ($stmt->execute()) {

        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {

            $pendingRequests[] = $row;

        }

        $totalPending = count($pendingRequests);

    } else {

        $queryError = true;

        error_log(
            "ED Pending Requests Execute Error: " . $stmt->error
        );
    }

    $stmt->close();

} else {

    $queryError = true;

    error_log(
        "ED Pending Requests Prepare Error: " . $conn->error
    );
}

?>