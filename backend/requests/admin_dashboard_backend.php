
<?php
// ==================================================
// SAIL - SALEM STEEL PLANT
// ADMIN DASHBOARD BACKEND
// ==================================================

require_once __DIR__ . "/../includes/auth_check.php";
require_once __DIR__ . "/../config/database.php";

// ==================================================
// 1. ADMIN ACCESS CONTROL
// ==================================================

$role = strtoupper(trim($_SESSION["role"] ?? ""));

if ($role !== "ADMIN") {
    header("Location: ../../frontend/pages/dashboard.php");
    exit;
}

// ==================================================
// 2. ADMIN SESSION DETAILS
// ==================================================

$name = $_SESSION["employee_name"] ?? "Administrator";

$employeeId = trim($_SESSION["employee_id"] ?? "");

$department = $_SESSION["department"] ?? "Administration";

// ==================================================
// 3. DEFAULT STATISTICS
// ==================================================

$totalRequests = 0;
$approvedRequests = 0;
$pendingRequests = 0;
$rejectedRequests = 0;

$databaseError = "";

// ==================================================
// 4. FETCH VEHICLE REQUEST STATISTICS
// ==================================================

$sql = "
    SELECT
        COUNT(*) AS total_requests,

        COALESCE(
            SUM(
                CASE
                    WHEN LOWER(TRIM(overall_status)) = 'approved'
                    THEN 1
                    ELSE 0
                END
            ), 0
        ) AS approved_requests,

        COALESCE(
            SUM(
                CASE
                    WHEN LOWER(TRIM(overall_status)) = 'pending'
                    THEN 1
                    ELSE 0
                END
            ), 0
        ) AS pending_requests,

        COALESCE(
            SUM(
                CASE
                    WHEN LOWER(TRIM(overall_status)) = 'rejected'
                    THEN 1
                    ELSE 0
                END
            ), 0
        ) AS rejected_requests

    FROM vehicle_requests
";

$result = $conn->query($sql);

if ($result) {

    $stats = $result->fetch_assoc();

    $totalRequests = (int)($stats["total_requests"] ?? 0);

    $approvedRequests = (int)($stats["approved_requests"] ?? 0);

    $pendingRequests = (int)($stats["pending_requests"] ?? 0);

    $rejectedRequests = (int)($stats["rejected_requests"] ?? 0);

    $result->free();

} else {

    $databaseError = "Unable to load request statistics. Check the vehicle_requests table and overall_status column.";

    error_log("Admin Dashboard Statistics Error: " . $conn->error);
}

// ==================================================
// 5. OUTPUT ESCAPING FUNCTION
// ==================================================

function adminEscape($value)
{
    return htmlspecialchars(
        (string)($value ?? ""),
        ENT_QUOTES,
        "UTF-8"
    );
}

// ==================================================
// 6. ADMIN AVATAR INITIAL
// ==================================================

$avatarInitial = strtoupper(
    substr(trim($name), 0, 1)
);

if ($avatarInitial === "") {
    $avatarInitial = "A";
}
