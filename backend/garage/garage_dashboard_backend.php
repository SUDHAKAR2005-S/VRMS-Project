
<?php
// ==================================================
// SAIL - SALEM STEEL PLANT
// AUTO GARAGE DASHBOARD - BACKEND
// ED APPROVED REQUESTS + VEHICLE ASSIGNMENT
// ==================================================

require_once __DIR__ . "/../includes/auth_check.php";
require_once __DIR__ . "/../config/database.php";

date_default_timezone_set("Asia/Kolkata");
$conn->query("SET time_zone = '+05:30'");

// ==================================================
// 1. GARAGE ACCESS CONTROL
// ==================================================

$role = strtoupper(trim((string)($_SESSION["role"] ?? "")));

if ($role !== "GARAGE") {
    http_response_code(403);
    exit("Access denied. Only Garage Operators can access this page.");
}

$employeeId = trim((string)($_SESSION["employee_id"] ?? ""));
$name = (string)($_SESSION["employee_name"] ?? "Garage Operator");
$department = (string)($_SESSION["department"] ?? "Garage");

if ($employeeId === "") {
    http_response_code(401);
    exit("Your session is invalid. Please log in again.");
}

// ==================================================
// 2. HELPERS
// ==================================================

function garageEscape($value): string
{
    return htmlspecialchars(
        (string)($value ?? ""),
        ENT_QUOTES | ENT_SUBSTITUTE,
        "UTF-8"
    );
}

function garageSetMessage(string $type, string $message): void
{
    $_SESSION["garage_message"] = [
        "type" => $type,
        "text" => $message
    ];
}

function garageRedirect(): void
{
    header("Location: garage_dashboard.php#approved-requests");
    exit;
}

function garageCount(mysqli $conn, string $sql, bool &$queryError, string $label): int
{
    $result = $conn->query($sql);

    if (!$result) {
        error_log("Garage dashboard {$label} query error: " . $conn->error);
        $queryError = true;
        return 0;
    }

    $row = $result->fetch_assoc();
    $result->free();

    return (int)($row["total"] ?? 0);
}

function garageFormatDate($value): string
{
    if (empty($value) || $value === "0000-00-00") {
        return "—";
    }

    $timestamp = strtotime((string)$value);
    return $timestamp !== false ? date("d M Y", $timestamp) : (string)$value;
}

function garageFormatTime($value): string
{
    if (empty($value)) {
        return "—";
    }

    $timestamp = strtotime((string)$value);
    return $timestamp !== false ? date("h:i A", $timestamp) : (string)$value;
}

function garageDurationDays($duration): int
{
    if (!preg_match('/(\d+)/', (string)$duration, $matches)) {
        throw new Exception("The request duration is invalid. Please contact the administrator.");
    }

    $days = (int)$matches[1];

    if ($days < 1 || $days > 365) {
        throw new Exception("The request duration must be between 1 and 365 days.");
    }

    return $days;
}

// ==================================================
// 3. CSRF TOKEN
// ==================================================

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION["csrf_token"];

// ==================================================
// 4. PROCESS VEHICLE ASSIGNMENT
// ==================================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $postedToken = $_POST["csrf_token"] ?? "";
    $action = trim((string)($_POST["action"] ?? ""));

    if (!is_string($postedToken) || !hash_equals($csrfToken, $postedToken)) {
        garageSetMessage("error", "Your session expired. Refresh the page and try again.");
        garageRedirect();
    }

    if ($action !== "assign_vehicle") {
        garageSetMessage("error", "Invalid garage action.");
        garageRedirect();
    }

    $requestId = filter_var($_POST["request_id"] ?? "", FILTER_VALIDATE_INT);
    $vehicleId = filter_var($_POST["vehicle_id"] ?? "", FILTER_VALIDATE_INT);
    $driverName = trim((string)($_POST["driver_name"] ?? ""));
    $driverEmployeeId = trim((string)($_POST["driver_employee_id"] ?? ""));
    $driverPhone = trim((string)($_POST["driver_phone"] ?? ""));
    $remarks = trim((string)($_POST["remarks"] ?? ""));

    if (!$requestId || $requestId < 1 || !$vehicleId || $vehicleId < 1) {
        garageSetMessage("error", "Select a valid approved request and vehicle.");
        garageRedirect();
    }

    if ($driverName === "" || strlen($driverName) > 100) {
        garageSetMessage("error", "Enter a valid driver name (maximum 100 characters).");
        garageRedirect();
    }

    if (
        strlen($driverEmployeeId) > 50 ||
        strlen($driverPhone) > 20 ||
        strlen($remarks) > 2000
    ) {
        garageSetMessage("error", "One or more assignment fields exceed the allowed length.");
        garageRedirect();
    }

    if ($driverPhone !== "" && !preg_match('/^[0-9+()\-\s]{7,20}$/', $driverPhone)) {
        garageSetMessage("error", "Enter a valid driver contact number.");
        garageRedirect();
    }

    try {
        $conn->begin_transaction();

        // Lock and verify the request. Only final ED-approved requests are assignable.
        $requestSql = "
            SELECT
                request_id,
                vehicle_type,
                travel_date,
                travel_time,
                duration,
                passengers,
                ed_status,
                overall_status
            FROM vehicle_requests
            WHERE request_id = ?
              AND ed_status = 'Approved'
              AND overall_status = 'Approved'
            LIMIT 1
            FOR UPDATE
        ";

        $requestStmt = $conn->prepare($requestSql);
        if (!$requestStmt) {
            throw new Exception("Unable to prepare approved request verification.");
        }

        $requestStmt->bind_param("i", $requestId);
        if (!$requestStmt->execute()) {
            $requestStmt->close();
            throw new Exception("Unable to verify the approved request.");
        }

        $requestResult = $requestStmt->get_result();
        $request = $requestResult->fetch_assoc();
        $requestStmt->close();

        if (!$request) {
            throw new Exception("This request is not approved by ED or is no longer available for assignment.");
        }

        // The request_id is unique in vehicle_assignments, so do not create a second assignment.
        $existingSql = "SELECT id FROM vehicle_assignments WHERE request_id = ? LIMIT 1 FOR UPDATE";
        $existingStmt = $conn->prepare($existingSql);
        if (!$existingStmt) {
            throw new Exception("Unable to check the existing vehicle assignment.");
        }

        $existingStmt->bind_param("i", $requestId);
        if (!$existingStmt->execute()) {
            $existingStmt->close();
            throw new Exception("Unable to check whether this request was already assigned.");
        }

        $existingStmt->store_result();
        $alreadyAssigned = ($existingStmt->num_rows > 0);
        $existingStmt->close();

        if ($alreadyAssigned) {
            throw new Exception("A vehicle has already been assigned to this request.");
        }

        // Lock the selected vehicle to prevent two operators allocating it simultaneously.
        $vehicleSql = "
            SELECT id, vehicle_number, vehicle_name, vehicle_type, capacity, status
            FROM vehicles
            WHERE id = ?
            LIMIT 1
            FOR UPDATE
        ";

        $vehicleStmt = $conn->prepare($vehicleSql);
        if (!$vehicleStmt) {
            throw new Exception("Unable to prepare vehicle verification.");
        }

        $vehicleStmt->bind_param("i", $vehicleId);
        if (!$vehicleStmt->execute()) {
            $vehicleStmt->close();
            throw new Exception("Unable to verify the selected vehicle.");
        }

        $vehicleResult = $vehicleStmt->get_result();
        $vehicle = $vehicleResult->fetch_assoc();
        $vehicleStmt->close();

        if (!$vehicle) {
            throw new Exception("The selected vehicle does not exist.");
        }

        if ($vehicle["status"] !== "Available") {
            throw new Exception("The selected vehicle is no longer available. Refresh and choose another vehicle.");
        }

        $requestedType = trim((string)($request["vehicle_type"] ?? ""));
        $actualType = trim((string)($vehicle["vehicle_type"] ?? ""));

        if ($requestedType !== "" && strcasecmp($requestedType, "Other") !== 0 && strcasecmp($requestedType, $actualType) !== 0) {
            throw new Exception("The selected vehicle type does not match the request.");
        }

        $passengerCount = (int)($request["passengers"] ?? 0);
        $capacity = (int)($vehicle["capacity"] ?? 0);

        if ($passengerCount > 0 && $capacity < $passengerCount) {
            throw new Exception("The selected vehicle capacity is insufficient for {$passengerCount} passengers.");
        }

        // Build the schedule from the request travel date, time, and duration.
        $travelDate = (string)($request["travel_date"] ?? "");
        $travelTime = (string)($request["travel_time"] ?? "");
        $start = DateTime::createFromFormat("!Y-m-d H:i:s", $travelDate . " " . $travelTime);

        if (!$start) {
            $start = DateTime::createFromFormat("!Y-m-d H:i", $travelDate . " " . $travelTime);
        }

        if (!$start) {
            throw new Exception("The request travel date or time is invalid.");
        }

        $durationDays = garageDurationDays($request["duration"] ?? "");
        $return = clone $start;
        $return->add(new DateInterval("P" . $durationDays . "D"));

        $scheduledStart = $start->format("Y-m-d H:i:s");
        $scheduledReturn = $return->format("Y-m-d H:i:s");

        // Check overlapping active allocations for the same vehicle.
        $overlapSql = "
            SELECT id
            FROM vehicle_assignments
            WHERE vehicle_id = ?
              AND assignment_status IN ('Assigned', 'Dispatched')
              AND scheduled_start < ?
              AND scheduled_return > ?
            LIMIT 1
            FOR UPDATE
        ";

        $overlapStmt = $conn->prepare($overlapSql);
        if (!$overlapStmt) {
            throw new Exception("Unable to check vehicle schedule availability.");
        }

        $overlapStmt->bind_param("iss", $vehicleId, $scheduledReturn, $scheduledStart);
        if (!$overlapStmt->execute()) {
            $overlapStmt->close();
            throw new Exception("Unable to verify vehicle schedule availability.");
        }

        $overlapStmt->store_result();
        $hasOverlap = ($overlapStmt->num_rows > 0);
        $overlapStmt->close();

        if ($hasOverlap) {
            throw new Exception("This vehicle already has an overlapping active assignment.");
        }

        // Create the assignment record.
        $assignmentStatus = "Assigned";
        $insertSql = "
            INSERT INTO vehicle_assignments (
                request_id,
                vehicle_id,
                driver_name,
                driver_employee_id,
                driver_phone,
                assigned_by,
                scheduled_start,
                scheduled_return,
                assignment_status,
                remarks
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ";

        $insertStmt = $conn->prepare($insertSql);
        if (!$insertStmt) {
            throw new Exception("Unable to prepare vehicle assignment.");
        }

        $insertStmt->bind_param(
            "iissssssss",
            $requestId,
            $vehicleId,
            $driverName,
            $driverEmployeeId,
            $driverPhone,
            $employeeId,
            $scheduledStart,
            $scheduledReturn,
            $assignmentStatus,
            $remarks
        );

        if (!$insertStmt->execute()) {
            $insertError = $insertStmt->error;
            $insertStmt->close();
            error_log("Garage assignment insert error: " . $insertError);
            throw new Exception("Unable to save the vehicle assignment. Please try again.");
        }
        $insertStmt->close();

        // Mark the vehicle as assigned. The status condition protects against a stale form.
        $updateVehicleSql = "UPDATE vehicles SET status = 'Assigned' WHERE id = ? AND status = 'Available'";
        $updateVehicleStmt = $conn->prepare($updateVehicleSql);
        if (!$updateVehicleStmt) {
            throw new Exception("Unable to update vehicle availability.");
        }

        $updateVehicleStmt->bind_param("i", $vehicleId);
        if (!$updateVehicleStmt->execute() || $updateVehicleStmt->affected_rows !== 1) {
            $updateVehicleStmt->close();
            throw new Exception("Vehicle availability changed. Refresh the dashboard and try again.");
        }
        $updateVehicleStmt->close();

        $conn->commit();

        garageSetMessage(
            "success",
            "Vehicle " . $vehicle["vehicle_number"] . " assigned successfully to request #" . $requestId . "."
        );

    } catch (Throwable $exception) {
        try {
            $conn->rollback();
        } catch (Throwable $rollbackError) {
            error_log("Garage rollback error: " . $rollbackError->getMessage());
        }

        error_log("Garage assignment error: " . $exception->getMessage());
        garageSetMessage("error", $exception->getMessage());
    }

    garageRedirect();
}

// ==================================================
// 5. FLASH MESSAGE
// ==================================================

$garageMessage = $_SESSION["garage_message"] ?? null;
unset($_SESSION["garage_message"]);

// ==================================================
// 6. DASHBOARD STATISTICS
// ==================================================

$queryError = false;

$stats = [
    "awaiting_assignment" => 0,
    "available_vehicles" => 0,
    "assigned_vehicles" => 0,
    "in_use_vehicles" => 0,
    "maintenance_vehicles" => 0,
    "completed_trips" => 0
];

$stats["awaiting_assignment"] = garageCount(
    $conn,
    "SELECT COUNT(*) AS total
     FROM vehicle_requests vr
     LEFT JOIN vehicle_assignments va ON va.request_id = vr.request_id
     WHERE vr.ed_status = 'Approved'
       AND vr.overall_status = 'Approved'
       AND va.id IS NULL",
    $queryError,
    "awaiting assignment"
);

$stats["available_vehicles"] = garageCount(
    $conn,
    "SELECT COUNT(*) AS total FROM vehicles WHERE status = 'Available'",
    $queryError,
    "available vehicles"
);

$stats["assigned_vehicles"] = garageCount(
    $conn,
    "SELECT COUNT(*) AS total FROM vehicles WHERE status = 'Assigned'",
    $queryError,
    "assigned vehicles"
);

$stats["in_use_vehicles"] = garageCount(
    $conn,
    "SELECT COUNT(*) AS total FROM vehicles WHERE status = 'In Use'",
    $queryError,
    "in-use vehicles"
);

$stats["maintenance_vehicles"] = garageCount(
    $conn,
    "SELECT COUNT(*) AS total FROM vehicles WHERE status = 'Maintenance'",
    $queryError,
    "maintenance vehicles"
);

$stats["completed_trips"] = garageCount(
    $conn,
    "SELECT COUNT(*) AS total FROM vehicle_assignments WHERE assignment_status = 'Completed'",
    $queryError,
    "completed trips"
);

// ==================================================
// 7. FETCH ED-APPROVED REQUESTS AWAITING ASSIGNMENT
// ==================================================

$approvedRequests = [];
$approvedSql = "
    SELECT
        vr.request_id,
        vr.employee_id,
        COALESCE(NULLIF(TRIM(emp.full_name), ''), vr.employee_id) AS employee_name,
        vr.department,
        vr.vehicle_type,
        vr.reporting_place,
        vr.destination,
        vr.travel_date,
        vr.travel_time,
        vr.duration,
        vr.passengers,
        vr.request_date,
        vr.ed_employee_id
    FROM vehicle_requests AS vr
    LEFT JOIN employees AS emp
        ON emp.employee_id = vr.employee_id
    LEFT JOIN vehicle_assignments AS va
        ON va.request_id = vr.request_id
    WHERE vr.ed_status = 'Approved'
      AND vr.overall_status = 'Approved'
      AND va.id IS NULL
    ORDER BY vr.travel_date ASC, vr.travel_time ASC, vr.request_id DESC
    LIMIT 20
";

$approvedStmt = $conn->prepare($approvedSql);
if ($approvedStmt && $approvedStmt->execute()) {
    $approvedResult = $approvedStmt->get_result();
    while ($row = $approvedResult->fetch_assoc()) {
        $approvedRequests[] = $row;
    }
    $approvedStmt->close();
} else {
    $queryError = true;
    error_log("Garage approved requests query error: " . ($approvedStmt ? $approvedStmt->error : $conn->error));
    if ($approvedStmt) {
        $approvedStmt->close();
    }
}

// ==================================================
// 8. FETCH RECENT VEHICLE ASSIGNMENTS
// ==================================================

$recentAssignments = [];
$recentSql = "
    SELECT
        va.id,
        va.request_id,
        va.driver_name,
        va.assignment_status,
        va.assigned_at,
        va.scheduled_start,
        va.scheduled_return,
        v.vehicle_number,
        v.vehicle_name,
        vr.destination,
        vr.employee_id,
        COALESCE(NULLIF(TRIM(emp.full_name), ''), vr.employee_id) AS employee_name
    FROM vehicle_assignments AS va
    INNER JOIN vehicles AS v
        ON v.id = va.vehicle_id
    INNER JOIN vehicle_requests AS vr
        ON vr.request_id = va.request_id
    LEFT JOIN employees AS emp
        ON emp.employee_id = vr.employee_id
    ORDER BY va.assigned_at DESC, va.id DESC
    LIMIT 8
";

$recentStmt = $conn->prepare($recentSql);
if ($recentStmt && $recentStmt->execute()) {
    $recentResult = $recentStmt->get_result();
    while ($row = $recentResult->fetch_assoc()) {
        $recentAssignments[] = $row;
    }
    $recentStmt->close();
} else {
    $queryError = true;
    error_log("Garage recent assignments query error: " . ($recentStmt ? $recentStmt->error : $conn->error));
    if ($recentStmt) {
        $recentStmt->close();
    }
}

// ==================================================
// 9. FETCH AVAILABLE VEHICLES FOR ASSIGNMENT MODAL
// ==================================================

$availableVehicles = [];
$vehicleSql = "
    SELECT id, vehicle_number, vehicle_name, vehicle_type, capacity, fuel_type
    FROM vehicles
    WHERE status = 'Available'
    ORDER BY vehicle_type ASC, vehicle_number ASC
";

$vehicleResult = $conn->query($vehicleSql);
if ($vehicleResult) {
    while ($row = $vehicleResult->fetch_assoc()) {
        $availableVehicles[] = $row;
    }
    $vehicleResult->free();
} else {
    $queryError = true;
    error_log("Garage available vehicles query error: " . $conn->error);
}

?>
