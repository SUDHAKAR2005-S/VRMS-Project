
<?php
// ==================================================
// SAIL - SALEM STEEL PLANT
// HOD PENDING VEHICLE REQUESTS - BACKEND
// HOD → CGM → ED
// FORWARD + REJECT
// ==================================================

require_once __DIR__ . "/../includes/auth_check.php";
require_once __DIR__ . "/../config/database.php";

date_default_timezone_set("Asia/Kolkata");

$conn->query("SET time_zone = '+05:30'");

// ==================================================
// 1. SESSION DETAILS AND ACCESS CONTROL
// ==================================================

$employeeId = $_SESSION["employee_id"] ?? "";
$name = $_SESSION["employee_name"] ?? "HOD";
$department = $_SESSION["department"] ?? "Not assigned";
$role = strtoupper(trim($_SESSION["role"] ?? ""));

if ($role !== "HOD") {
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

function hodEscape($value)
{
    return htmlspecialchars(
        (string)($value ?? ""),
        ENT_QUOTES,
        "UTF-8"
    );
}

function hodFormatDate($value)
{
    if (empty($value)) {
        return "Not available";
    }

    $timestamp = strtotime($value);

    return $timestamp !== false
        ? date("d M Y", $timestamp)
        : "Not available";
}

function hodFormatTime($value)
{
    if (empty($value)) {
        return "Not available";
    }

    $timestamp = strtotime($value);

    return $timestamp !== false
        ? date("h:i A", $timestamp)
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
// 4. HANDLE HOD FORWARD / REJECT REQUEST
// ==================================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $postedToken = $_POST["csrf_token"] ?? "";
    $sessionToken = $_SESSION["csrf_token"] ?? "";

    if (
        empty($sessionToken) ||
        !hash_equals($sessionToken, $postedToken)
    ) {

        $_SESSION["hod_message"] = [
            "type" => "error",
            "text" => "Invalid submission. Please refresh the page and try again."
        ];

        header("Location: hod_requests.php");
        exit;
    }

    $requestId = filter_var(
        $_POST["request_id"] ?? "",
        FILTER_VALIDATE_INT
    );

    if (!$requestId || $requestId < 1) {

        $_SESSION["hod_message"] = [
            "type" => "error",
            "text" => "Invalid vehicle request. Please select a valid request."
        ];

        header("Location: hod_requests.php");
        exit;
    }

    $action = strtolower(trim($_POST["action"] ?? "forward"));

    // ==================================================
    // 4A. REJECT REQUEST
    // ==================================================

    if ($action === "reject") {

        // Only the assigned HOD can reject a Pending request.

        $rejectSql = "
            UPDATE vehicle_requests
            SET
                hod_status = 'Rejected',
                overall_status = 'Rejected'
            WHERE
                request_id = ?
                AND hod_employee_id = ?
                AND hod_status = 'Pending'
        ";

        $rejectStmt = $conn->prepare($rejectSql);

        if (!$rejectStmt) {

            error_log("HOD Reject Prepare Error: " . $conn->error);

            $_SESSION["hod_message"] = [
                "type" => "error",
                "text" => "Unable to reject this request. Please try again."
            ];

        } else {

            $rejectStmt->bind_param(
                "is",
                $requestId,
                $employeeId
            );

            if ($rejectStmt->execute()) {

                if ($rejectStmt->affected_rows === 1) {

                    $_SESSION["hod_message"] = [
                        "type" => "success",
                        "text" => "Request #" . $requestId . " has been rejected successfully."
                    ];

                } else {

                    $_SESSION["hod_message"] = [
                        "type" => "error",
                        "text" => "Request could not be rejected. It may already have been processed or may not belong to you."
                    ];
                }

            } else {

                error_log("HOD Reject Execute Error: " . $rejectStmt->error);

                $_SESSION["hod_message"] = [
                    "type" => "error",
                    "text" => "Something went wrong while rejecting the request."
                ];
            }

            $rejectStmt->close();
        }

    // ==================================================
    // 4B. FORWARD REQUEST TO CGM
    // ==================================================

    } elseif ($action === "forward") {

        $updateSql = "
            UPDATE vehicle_requests AS vr

            INNER JOIN approval_hierarchy AS ah
                ON ah.hod_employee_id = vr.hod_employee_id

            SET
                vr.hod_status = 'Forwarded',
                vr.hod_forwarded_at = NOW(),
                vr.cgm_employee_id = ah.cgm_employee_id,
                vr.ed_employee_id = ah.ed_employee_id

            WHERE
                vr.request_id = ?
                AND vr.hod_employee_id = ?
                AND vr.hod_status = 'Pending'
                AND ah.cgm_employee_id IS NOT NULL
                AND ah.cgm_employee_id <> ''
                AND ah.ed_employee_id IS NOT NULL
                AND ah.ed_employee_id <> ''
        ";

        $updateStmt = $conn->prepare($updateSql);

        if (!$updateStmt) {

            error_log("HOD Update Prepare Error: " . $conn->error);

            $_SESSION["hod_message"] = [
                "type" => "error",
                "text" => "Unable to process this request. Please try again."
            ];

        } else {

            $updateStmt->bind_param(
                "is",
                $requestId,
                $employeeId
            );

            if ($updateStmt->execute()) {

                if ($updateStmt->affected_rows === 1) {

                    $_SESSION["hod_message"] = [
                        "type" => "success",
                        "text" => "Request #" . $requestId . " successfully forwarded to CGM."
                    ];

                } else {

                    $_SESSION["hod_message"] = [
                        "type" => "error",
                        "text" => "Request could not be forwarded. It may already have been processed, may not belong to you, or the approval hierarchy may not be configured."
                    ];
                }

            } else {

                error_log("HOD Update Error: " . $updateStmt->error);

                $_SESSION["hod_message"] = [
                    "type" => "error",
                    "text" => "Something went wrong while forwarding the request."
                ];
            }

            $updateStmt->close();
        }

    } else {

        $_SESSION["hod_message"] = [
            "type" => "error",
            "text" => "Invalid action. Please try again."
        ];
    }

    header("Location: hod_requests.php");
    exit;
}

// ==================================================
// 5. FLASH MESSAGE
// ==================================================

$hodMessage = $_SESSION["hod_message"] ?? null;

unset($_SESSION["hod_message"]);

// ==================================================
// 6. FETCH PENDING REQUESTS WITH EMPLOYEE NAME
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
        vr.approval_no

    FROM vehicle_requests AS vr

    LEFT JOIN employees AS emp
        ON emp.employee_id = vr.employee_id

    WHERE vr.hod_employee_id = ?
      AND vr.hod_status = 'Pending'

    ORDER BY
        vr.request_date DESC,
        vr.request_time DESC,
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
            "HOD Query Execute Error: " . $stmt->error
        );
    }

    $stmt->close();

} else {

    $queryError = true;

    error_log(
        "HOD Query Prepare Error: " . $conn->error
    );
}

?>
