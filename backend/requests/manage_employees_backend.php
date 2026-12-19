
<?php
// ==================================================
// SAIL - SALEM STEEL PLANT
// VRMS - MANAGE EMPLOYEES BACKEND
// ==================================================

require_once __DIR__ . "/../includes/auth_check.php";
require_once __DIR__ . "/../config/database.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ==================================================
// ADMIN ACCESS ONLY
// ==================================================

$role = strtoupper(trim($_SESSION["role"] ?? ""));

if ($role !== "ADMIN") {
    header("Location: /VRMS/frontend/pages/dashboard.php");
    exit;
}

// ==================================================
// ADMIN DETAILS
// ==================================================

$name = $_SESSION["employee_name"] ?? "Administrator";
$employeeId = $_SESSION["employee_id"] ?? "";
$department = $_SESSION["department"] ?? "Administration";

// ==================================================
// ESCAPE FUNCTION
// ==================================================

function e($value)
{
    return htmlspecialchars(
        (string)($value ?? ""),
        ENT_QUOTES,
        "UTF-8"
    );
}

// ==================================================
// EMPLOYEE ROLES
// ==================================================

// Roles displayed in the Add Employee / Edit Employee dropdown.
// USER is intentionally excluded.

$roles = [
    "EMPLOYEE",
    "HOD",
    "CGM",
    "ED",
    "ADMIN"
];

// All roles supported internally.
// Existing USER accounts are still supported.

$validRoles = [
    "EMPLOYEE",
    "USER",
    "HOD",
    "CGM",
    "ED",
    "ADMIN"
];

$statuses = [
    "ACTIVE",
    "INACTIVE"
];

// ==================================================
// CSRF TOKEN
// ==================================================

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// ==================================================
// FLASH NOTIFICATION
// ==================================================

$message = $_SESSION["flash_message"] ?? "";
$messageType = $_SESSION["flash_type"] ?? "";

unset(
    $_SESSION["flash_message"],
    $_SESSION["flash_type"]
);

// ==================================================
// REDIRECT WITH MESSAGE
// ==================================================

function redirectWithMessage($message, $type = "success")
{
    $_SESSION["flash_message"] = $message;
    $_SESSION["flash_type"] = $type;

    header("Location: manage_employees.php");
    exit;
}

// ==================================================
// CHECK OPTIONAL CREATED_AT COLUMN
// ==================================================

$hasCreatedAt = false;

$columnResult = $conn->query(
    "SHOW COLUMNS FROM employees LIKE 'created_at'"
);

if ($columnResult && $columnResult->num_rows > 0) {
    $hasCreatedAt = true;
}

// ==================================================
// ADD / UPDATE EMPLOYEE
// ==================================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // --------------------------------------------------
    // CSRF VALIDATION
    // --------------------------------------------------

    $token = $_POST["csrf_token"] ?? "";

    if (
        empty($_SESSION["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $token)
    ) {
        redirectWithMessage(
            "Your session expired. Please try again.",
            "error"
        );
    }

    // --------------------------------------------------
    // GET FORM VALUES
    // --------------------------------------------------

    $action = $_POST["action"] ?? "";

    $empId = trim($_POST["employee_id"] ?? "");
    $fullName = trim($_POST["full_name"] ?? "");
    $empRole = strtoupper(trim($_POST["role"] ?? ""));
    $empDepartment = trim($_POST["department"] ?? "");
    $empStatus = strtoupper(trim($_POST["status"] ?? ""));
    $password = $_POST["password"] ?? "";

    // --------------------------------------------------
    // BASIC VALIDATION
    // --------------------------------------------------

    if (
        $empId === "" ||
        $fullName === "" ||
        $empDepartment === "" ||
        !in_array($empRole, $validRoles, true) ||
        !in_array($empStatus, $statuses, true)
    ) {
        redirectWithMessage(
            "Please fill in all required fields correctly.",
            "error"
        );
    }

    // --------------------------------------------------
    // ADMIN STATUS VALIDATION
    // --------------------------------------------------

    if ($empRole === "ADMIN" && $empStatus !== "ACTIVE") {
        redirectWithMessage(
            "ADMIN accounts can only have ACTIVE status.",
            "error"
        );
    }

    try {

        // ==================================================
        // ADD EMPLOYEE
        // ==================================================

        if ($action === "add") {

            // Prevent creating new USER accounts.

            if ($empRole === "USER") {
                redirectWithMessage(
                    "USER role cannot be assigned when adding a new employee.",
                    "error"
                );
            }

            // --------------------------------------------------
            // PASSWORD VALIDATION
            // --------------------------------------------------

            if (strlen($password) < 8) {
                redirectWithMessage(
                    "Password must contain at least 8 characters.",
                    "error"
                );
            }

            // --------------------------------------------------
            // CHECK DUPLICATE EMPLOYEE ID
            // --------------------------------------------------

            $check = $conn->prepare(
                "SELECT id
                 FROM employees
                 WHERE employee_id = ?
                 LIMIT 1"
            );

            if (!$check) {
                throw new Exception($conn->error);
            }

            $check->bind_param("s", $empId);
            $check->execute();
            $check->bind_result($existingId);

            $duplicate = $check->fetch();

            $check->close();

            if ($duplicate) {
                redirectWithMessage(
                    "This Employee ID already exists.",
                    "error"
                );
            }

            // --------------------------------------------------
            // HASH PASSWORD
            // --------------------------------------------------

            $passwordHash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // --------------------------------------------------
            // INSERT EMPLOYEE
            // --------------------------------------------------

            $insert = $conn->prepare(
                "INSERT INTO employees
                (
                    employee_id,
                    full_name,
                    password_hash,
                    role,
                    department,
                    status
                )
                VALUES (?, ?, ?, ?, ?, ?)"
            );

            if (!$insert) {
                throw new Exception($conn->error);
            }

            $insert->bind_param(
                "ssssss",
                $empId,
                $fullName,
                $passwordHash,
                $empRole,
                $empDepartment,
                $empStatus
            );

            if ($insert->execute()) {

                $insert->close();

                redirectWithMessage(
                    "Employee added successfully!",
                    "success"
                );
            }

            $insert->close();

            redirectWithMessage(
                "Unable to add employee. Please try again.",
                "error"
            );
        }

        // ==================================================
        // UPDATE EMPLOYEE
        // ==================================================

        elseif ($action === "update") {

            // --------------------------------------------------
            // RECORD ID
            // --------------------------------------------------

            $recordId = (int)($_POST["record_id"] ?? 0);

            if ($recordId <= 0) {
                redirectWithMessage(
                    "Invalid employee record.",
                    "error"
                );
            }

            // --------------------------------------------------
            // FETCH EXISTING EMPLOYEE
            // --------------------------------------------------

            $getEmployee = $conn->prepare(
                "SELECT employee_id, role, status
                 FROM employees
                 WHERE id = ?
                 LIMIT 1"
            );

            if (!$getEmployee) {
                throw new Exception($conn->error);
            }

            $getEmployee->bind_param("i", $recordId);
            $getEmployee->execute();

            $getEmployee->bind_result(
                $existingEmployeeId,
                $existingRole,
                $existingStatus
            );

            $employeeFound = $getEmployee->fetch();

            $getEmployee->close();

            if (!$employeeFound) {
                redirectWithMessage(
                    "Employee record not found.",
                    "error"
                );
            }

            $existingRoleUpper = strtoupper($existingRole);

            // --------------------------------------------------
            // PRESERVE EXISTING ADMIN / USER ROLES
            // --------------------------------------------------

            if (
                in_array(
                    $existingRoleUpper,
                    ["ADMIN", "USER"],
                    true
                )
            ) {

                // Existing ADMIN / USER role cannot be changed.

                if ($empRole !== $existingRoleUpper) {
                    redirectWithMessage(
                        "The role of this account cannot be changed here.",
                        "error"
                    );
                }

            } elseif ($empRole === "USER") {

                // Prevent assigning USER to another employee.

                redirectWithMessage(
                    "USER role cannot be assigned to another employee.",
                    "error"
                );
            }

            // --------------------------------------------------
            // PREVENT ADMIN FROM CHANGING OWN ROLE / STATUS
            // --------------------------------------------------

            if ($existingEmployeeId === $employeeId) {

                if (
                    $empRole !== $existingRoleUpper ||
                    $empStatus !== strtoupper($existingStatus)
                ) {
                    redirectWithMessage(
                        "You cannot change your own role or account status.",
                        "error"
                    );
                }
            }

            // --------------------------------------------------
            // CHECK DUPLICATE EMPLOYEE ID
            // --------------------------------------------------

            $check = $conn->prepare(
                "SELECT id
                 FROM employees
                 WHERE employee_id = ?
                   AND id != ?
                 LIMIT 1"
            );

            if (!$check) {
                throw new Exception($conn->error);
            }

            $check->bind_param(
                "si",
                $empId,
                $recordId
            );

            $check->execute();
            $check->bind_result($duplicateId);

            $duplicate = $check->fetch();

            $check->close();

            if ($duplicate) {
                redirectWithMessage(
                    "This Employee ID is already assigned to another employee.",
                    "error"
                );
            }

            // --------------------------------------------------
            // UPDATE WITH NEW PASSWORD
            // --------------------------------------------------

            if ($password !== "") {

                if (strlen($password) < 8) {
                    redirectWithMessage(
                        "New password must contain at least 8 characters.",
                        "error"
                    );
                }

                $passwordHash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $update = $conn->prepare(
                    "UPDATE employees
                     SET employee_id = ?,
                         full_name = ?,
                         password_hash = ?,
                         role = ?,
                         department = ?,
                         status = ?
                     WHERE id = ?"
                );

                if (!$update) {
                    throw new Exception($conn->error);
                }

                $update->bind_param(
                    "ssssssi",
                    $empId,
                    $fullName,
                    $passwordHash,
                    $empRole,
                    $empDepartment,
                    $empStatus,
                    $recordId
                );

            } else {

                // --------------------------------------------------
                // UPDATE WITHOUT CHANGING PASSWORD
                // --------------------------------------------------

                $update = $conn->prepare(
                    "UPDATE employees
                     SET employee_id = ?,
                         full_name = ?,
                         role = ?,
                         department = ?,
                         status = ?
                     WHERE id = ?"
                );

                if (!$update) {
                    throw new Exception($conn->error);
                }

                $update->bind_param(
                    "sssssi",
                    $empId,
                    $fullName,
                    $empRole,
                    $empDepartment,
                    $empStatus,
                    $recordId
                );
            }

            // --------------------------------------------------
            // EXECUTE UPDATE
            // --------------------------------------------------

            if ($update->execute()) {

                $update->close();

                redirectWithMessage(
                    "Employee details updated successfully!",
                    "success"
                );
            }

            $update->close();

            redirectWithMessage(
                "Unable to update employee details.",
                "error"
            );
        }

        // ==================================================
        // INVALID ACTION
        // ==================================================

        else {

            redirectWithMessage(
                "Invalid request action.",
                "error"
            );
        }

    } catch (Throwable $exception) {

        error_log(
            "Manage Employees Error: " .
            $exception->getMessage()
        );

        redirectWithMessage(
            "A database error occurred. Please check the employee details and try again.",
            "error"
        );
    }
}

// ==================================================
// SEARCH EMPLOYEES
// ==================================================

$search = trim($_GET["search"] ?? "");

$employees = [];

$selectColumns = "
    id,
    employee_id,
    full_name,
    role,
    department,
    status
";

if ($hasCreatedAt) {
    $selectColumns .= ", created_at";
}

// ==================================================
// SEARCH WITH FILTER
// ==================================================

if ($search !== "") {

    $searchValue = "%" . $search . "%";

    $sql = "
        SELECT $selectColumns
        FROM employees
        WHERE employee_id LIKE ?
           OR full_name LIKE ?
           OR department LIKE ?
           OR role LIKE ?
        ORDER BY id DESC
    ";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {

        error_log(
            "Employee search prepare error: " .
            $conn->error
        );

        $stmt = false;
    }

    if ($stmt) {

        $stmt->bind_param(
            "ssss",
            $searchValue,
            $searchValue,
            $searchValue,
            $searchValue
        );

        if ($stmt->execute()) {

            // --------------------------------------------------
            // WHEN CREATED_AT COLUMN EXISTS
            // --------------------------------------------------

            if ($hasCreatedAt) {

                $stmt->bind_result(
                    $rowId,
                    $rowEmployeeId,
                    $rowFullName,
                    $rowRole,
                    $rowDepartment,
                    $rowStatus,
                    $rowCreatedAt
                );

                while ($stmt->fetch()) {

                    $employees[] = [
                        "id" => $rowId,
                        "employee_id" => $rowEmployeeId,
                        "full_name" => $rowFullName,
                        "role" => $rowRole,
                        "department" => $rowDepartment,
                        "status" => $rowStatus,
                        "created_at" => $rowCreatedAt
                    ];
                }

            } else {

                // --------------------------------------------------
                // WHEN CREATED_AT COLUMN DOES NOT EXIST
                // --------------------------------------------------

                $stmt->bind_result(
                    $rowId,
                    $rowEmployeeId,
                    $rowFullName,
                    $rowRole,
                    $rowDepartment,
                    $rowStatus
                );

                while ($stmt->fetch()) {

                    $employees[] = [
                        "id" => $rowId,
                        "employee_id" => $rowEmployeeId,
                        "full_name" => $rowFullName,
                        "role" => $rowRole,
                        "department" => $rowDepartment,
                        "status" => $rowStatus
                    ];
                }
            }
        }

        $stmt->close();
    }

} else {

    // ==================================================
    // DISPLAY ALL EMPLOYEES
    // ==================================================

    $sql = "
        SELECT $selectColumns
        FROM employees
        ORDER BY id DESC
    ";

    $result = $conn->query($sql);

    if ($result) {

        while ($row = $result->fetch_assoc()) {
            $employees[] = $row;
        }

    } else {

        error_log(
            "Employee list query error: " .
            $conn->error
        );
    }
}

// ==================================================
// EMPLOYEE STATISTICS
// ==================================================

$countQuery = $conn->query("
    SELECT
        COUNT(*) AS total,
        COALESCE(SUM(status = 'ACTIVE'), 0) AS active,
        COALESCE(SUM(status = 'INACTIVE'), 0) AS inactive
    FROM employees
");

$counts = $countQuery
    ? $countQuery->fetch_assoc()
    : [];

$totalEmployees = (int)($counts["total"] ?? 0);

$activeEmployees = (int)($counts["active"] ?? 0);

$inactiveEmployees = (int)($counts["inactive"] ?? 0);

// ==================================================
// AVATAR INITIAL
// ==================================================

$avatarInitial = strtoupper(
    substr(trim($name), 0, 1)
);

if ($avatarInitial === "") {
    $avatarInitial = "A";
}

?>
