
<?php
// ==================================================
// SAIL - SALEM STEEL PLANT
// MY VEHICLE REQUESTS - BACKEND
// ==================================================

require_once __DIR__ . "/../includes/auth_check.php";
require_once __DIR__ . "/../config/database.php";

date_default_timezone_set("Asia/Kolkata");

// Set MySQL timezone
if (isset($conn) && $conn instanceof mysqli) {
    $conn->query("SET time_zone = '+05:30'");
}

// ==================================================
// SESSION DETAILS
// ==================================================

$name = $_SESSION["employee_name"] ?? "Employee";
$employeeId = $_SESSION["employee_id"] ?? "";
$role = $_SESSION["role"] ?? "EMPLOYEE";
$department = $_SESSION["department"] ?? "Not assigned";

if (empty($employeeId)) {
    header("Location: login.php");
    exit;
}

// ==================================================
// HELPER FUNCTIONS
// ==================================================

if (!function_exists("e")) {
    function e($value) {
        return htmlspecialchars(
            (string)($value ?? ""),
            ENT_QUOTES,
            "UTF-8"
        );
    }
}

if (!function_exists("formatDate")) {
    function formatDate($date) {
        if (empty($date)) {
            return "-";
        }

        $timestamp = strtotime($date);

        return $timestamp ? date("d M Y", $timestamp) : "-";
    }
}

if (!function_exists("statusClass")) {
    function statusClass($status) {
        $status = strtolower(trim((string)$status));

        if ($status === "approved") {
            return "approved";
        }

        if ($status === "rejected") {
            return "rejected";
        }

        return "pending";
    }
}

// ==================================================
// FLASH MESSAGES
// ==================================================

$success = $_SESSION["request_success"] ?? "";
$error = $_SESSION["request_error"] ?? "";

unset(
    $_SESSION["request_success"],
    $_SESSION["request_error"]
);

// ==================================================
// INITIALIZE REQUEST DATA
// ==================================================

$requests = [];

$totalRequests = 0;
$approvedRequests = 0;
$pendingRequests = 0;
$rejectedRequests = 0;

// ==================================================
// FETCH EMPLOYEE VEHICLE REQUESTS
// Uses bind_result() instead of get_result()
// ==================================================

$sql = "
    SELECT *
    FROM vehicle_requests
    WHERE employee_id = ?
    ORDER BY request_date DESC, request_id DESC
";

$stmt = $conn->prepare($sql);

if ($stmt) {

    $stmt->bind_param("s", $employeeId);

    if ($stmt->execute()) {

        $metadata = $stmt->result_metadata();

        if ($metadata) {

            $fields = $metadata->fetch_fields();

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

            while ($stmt->fetch()) {

                // Copy current row values
                $row = [];

                foreach ($rowData as $key => $value) {
                    $row[$key] = $value;
                }

                $requests[] = $row;

                // Count request status
                $status = strtolower(
                    trim($row["overall_status"] ?? "pending")
                );

                $totalRequests++;

                if ($status === "approved") {
                    $approvedRequests++;
                } elseif ($status === "rejected") {
                    $rejectedRequests++;
                } else {
                    $pendingRequests++;
                }
            }

            $metadata->free();

        } else {
            $error = "Unable to retrieve your vehicle requests. Please try again.";
        }

    } else {
        error_log("My Requests execute error: " . $stmt->error);
        $error = "Unable to retrieve your vehicle requests. Please try again.";
    }

    $stmt->close();

} else {

    error_log("My Requests prepare error: " . $conn->error);
    $error = "Unable to retrieve your vehicle requests. Please try again.";
}
?>
