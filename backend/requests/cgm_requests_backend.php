<?php
// ==================================================
// SAIL - SALEM STEEL PLANT
// CGM PENDING VEHICLE REQUESTS - BACKEND
// HOD → CGM → ED
// ==================================================

require_once __DIR__ . "/../includes/auth_check.php";
require_once __DIR__ . "/../config/database.php";

date_default_timezone_set("Asia/Kolkata");

$conn->query("SET time_zone = '+05:30'");

// ==================================================
// 1. SESSION AND ACCESS CONTROL
// ==================================================

$employeeId = trim((string)($_SESSION["employee_id"] ?? ""));
$name = $_SESSION["employee_name"] ?? "CGM";
$department = $_SESSION["department"] ?? "Not assigned";
$role = strtoupper(trim((string)($_SESSION["role"] ?? "")));

if ($role !== "CGM") {
    header("Location: dashboard.php");
    exit;
}

if ($employeeId === "") {
    header("Location: login.php");
    exit;
}

// ==================================================
// 2. HELPER FUNCTIONS
// ==================================================

function cgmEscape($value)
{
    return htmlspecialchars(
        (string)($value ?? ""),
        ENT_QUOTES | ENT_SUBSTITUTE,
        "UTF-8"
    );
}

function cgmFormatDate($value)
{
    if (empty($value) || $value === "0000-00-00") {
        return "—";
    }

    $timestamp = strtotime((string)$value);

    return $timestamp !== false
        ? date("d M Y", $timestamp)
        : (string)$value;
}

function cgmFormatTime($value)
{
    if (empty($value)) {
        return "—";
    }

    $timestamp = strtotime((string)$value);

    return $timestamp !== false
        ? date("h:i A", $timestamp)
        : (string)$value;
}

// ==================================================
// 3. CSRF TOKEN
// ==================================================

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION["csrf_token"];

// ==================================================
// 4. HANDLE CGM FORWARD ACTION
// ==================================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $submittedToken = $_POST["csrf_token"] ?? "";
    $sessionToken = $_SESSION["csrf_token"] ?? "";

    if (
        !is_string($submittedToken) ||
        $sessionToken === "" ||
        !hash_equals($sessionToken, $submittedToken)
    ) {

        $_SESSION["cgm_message"] = [
            "type" => "error",
            "text" => "Invalid submission. Please refresh the page and try again."
        ];

        header("Location: cgm_requests.php");
        exit;
    }

    $requestId = filter_var(
        $_POST["request_id"] ?? "",
        FILTER_VALIDATE_INT
    );

    if (!$requestId || $requestId < 1) {

        $_SESSION["cgm_message"] = [
            "type" => "error",
            "text" => "Invalid vehicle request."
        ];

        header("Location: cgm_requests.php");
        exit;
    }

    // ==========================================
    // UPDATE REQUEST
    // ==========================================

    try {

        $conn->begin_transaction();

        // Lock the request before updating.

        $checkSql = "
            SELECT
                request_id,
                cgm_employee_id,
                cgm_status,
                hod_status,
                ed_employee_id

            FROM vehicle_requests

            WHERE request_id = ?
              AND cgm_employee_id = ?

            LIMIT 1
            FOR UPDATE
        ";

        $checkStmt = $conn->prepare($checkSql);

        if (!$checkStmt) {
            throw new Exception(
                "Unable to prepare request verification."
            );
        }

        $checkStmt->bind_param(
            "is",
            $requestId,
            $employeeId
        );

        if (!$checkStmt->execute()) {
            throw new Exception(
                "Unable to verify vehicle request."
            );
        }

        $checkResult = $checkStmt->get_result();
        $checkRow = $checkResult->fetch_assoc();

        $checkStmt->close();

        if (!$checkRow) {
            throw new Exception(
                "This request was not found or is not assigned to your CGM account."
            );
        }

        if ($checkRow["hod_status"] !== "Forwarded") {
            throw new Exception(
                "The HOD has not forwarded this request."
            );
        }

        if ($checkRow["cgm_status"] !== "Pending") {
            throw new Exception(
                "This request has already been forwarded or processed."
            );
        }

        if (
            empty($checkRow["ed_employee_id"]) ||
            trim((string)$checkRow["ed_employee_id"]) === ""
        ) {
            throw new Exception(
                "ED employee assignment is missing. Contact the administrator."
            );
        }

        // ==========================================
        // FORWARD TO ED
        // ==========================================

        $updateSql = "
            UPDATE vehicle_requests

            SET
                cgm_status = 'Forwarded',
                cgm_forwarded_at = NOW()

            WHERE request_id = ?
              AND cgm_employee_id = ?
              AND hod_status = 'Forwarded'
              AND cgm_status = 'Pending'
              AND ed_employee_id IS NOT NULL
              AND TRIM(ed_employee_id) <> ''
        ";

        $updateStmt = $conn->prepare($updateSql);

        if (!$updateStmt) {
            throw new Exception(
                "Unable to prepare CGM approval update."
            );
        }

        $updateStmt->bind_param(
            "is",
            $requestId,
            $employeeId
        );

        if (!$updateStmt->execute()) {
            throw new Exception(
                "Unable to forward the vehicle request."
            );
        }

        if ($updateStmt->affected_rows !== 1) {

            $updateStmt->close();

            throw new Exception(
                "The request was not updated. Please refresh and try again."
            );
        }

        $updateStmt->close();

        // ==========================================
        // VERIFY UPDATE
        // ==========================================

        $verifySql = "
            SELECT
                cgm_status,
                cgm_forwarded_at

            FROM vehicle_requests

            WHERE request_id = ?
              AND cgm_employee_id = ?

            LIMIT 1
        ";

        $verifyStmt = $conn->prepare($verifySql);

        if (!$verifyStmt) {
            throw new Exception(
                "Unable to verify CGM approval status."
            );
        }

        $verifyStmt->bind_param(
            "is",
            $requestId,
            $employeeId
        );

        if (!$verifyStmt->execute()) {
            throw new Exception(
                "Unable to verify forwarded request."
            );
        }

        $verifyResult = $verifyStmt->get_result();
        $verified = $verifyResult->fetch_assoc();

        $verifyStmt->close();

        if (
            !$verified ||
            $verified["cgm_status"] !== "Forwarded" ||
            empty($verified["cgm_forwarded_at"])
        ) {
            throw new Exception(
                "Request forwarding could not be verified."
            );
        }

        $conn->commit();

        $_SESSION["cgm_message"] = [
            "type" => "success",
            "text" => "Request #" . $requestId .
                " successfully forwarded to ED."
        ];

    } catch (Throwable $e) {

        try {
            $conn->rollback();
        } catch (Throwable $rollbackError) {
            error_log(
                "CGM Rollback Error: " .
                $rollbackError->getMessage()
            );
        }

        error_log(
            "CGM Forward Error: " . $e->getMessage()
        );

        $_SESSION["cgm_message"] = [
            "type" => "error",
            "text" => $e->getMessage()
        ];
    }

    header("Location: cgm_requests.php");
    exit;
}

// ==================================================
// 5. FLASH MESSAGE
// ==================================================

$cgmMessage = $_SESSION["cgm_message"] ?? null;

unset($_SESSION["cgm_message"]);

// ==================================================
// 6. FETCH CGM PENDING REQUESTS WITH EMPLOYEE NAME
// ==================================================

$pendingRequests = [];
$totalPending = 0;
$queryError = false;

$sql = "
    SELECT

        vr.request_id,
        vr.employee_id,

        COALESCE(
            NULLIF(TRIM(emp.full_name), ''),
            ''
        ) AS employee_name,

        vr.hod_employee_id,
        vr.ed_employee_id,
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
        vr.hod_forwarded_at

    FROM vehicle_requests AS vr

    LEFT JOIN employees AS emp
        ON emp.employee_id = vr.employee_id

    WHERE vr.cgm_employee_id = ?
      AND vr.hod_status = 'Forwarded'
      AND vr.cgm_status = 'Pending'

    ORDER BY
        vr.hod_forwarded_at DESC,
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
            "CGM Fetch Execute Error: " . $stmt->error
        );
    }

    $stmt->close();

} else {

    $queryError = true;

    error_log(
        "CGM Fetch Prepare Error: " . $conn->error
    );
}

?>