
<?php
// =============================================
// SAIL - SALEM STEEL PLANT
// ADD EMPLOYEE - BACKEND
// GARAGE ROLE INTEGRATION
// =============================================

require_once __DIR__ . "/../includes/auth_check.php";
require_once __DIR__ . "/../config/database.php";


// =============================================
// 1. ADMIN ACCESS CHECK
// =============================================

if (strtoupper(trim($_SESSION["role"] ?? "")) !== "ADMIN") {

    http_response_code(403);

    exit("Access denied. Only administrators can add employees.");

}


// =============================================
// 2. INITIALIZE VARIABLES
// =============================================

$message = "";

$messageType = "";

$employeeId = trim($_SESSION["employee_id"] ?? "");


// =============================================
// 3. CSRF TOKEN
// =============================================

if (empty($_SESSION["csrf_token"])) {

    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

}


// =============================================
// 4. PROCESS FORM SUBMISSION
// =============================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {


    // =========================================
    // CSRF VALIDATION
    // =========================================

    $postedToken = $_POST["csrf_token"] ?? "";

    if (
        !is_string($postedToken) ||
        !hash_equals($_SESSION["csrf_token"], $postedToken)
    ) {

        $message = "Invalid form submission. Please refresh and try again.";

        $messageType = "error";

    } else {


        // =====================================
        // GET FORM VALUES
        // =====================================

        $newEmployeeId = trim($_POST["employee_id"] ?? "");

        $fullName = trim($_POST["full_name"] ?? "");

        $password = $_POST["password"] ?? "";

        $role = strtoupper(trim($_POST["role"] ?? "EMPLOYEE"));

        $department = trim($_POST["department"] ?? "");


        // =====================================
        // ALLOWED ROLES
        // =====================================

        $allowedRoles = [
            "EMPLOYEE",
            "HOD",
            "CGM",
            "ED",
            "GARAGE"
        ];


        // =====================================
        // VALIDATION
        // =====================================

        if (
            $newEmployeeId === "" ||
            $fullName === "" ||
            $password === "" ||
            $department === ""
        ) {

            $message = "Please fill in all fields.";

            $messageType = "error";

        } elseif (
            strlen($newEmployeeId) > 50 ||
            strlen($fullName) > 100 ||
            strlen($department) > 100
        ) {

            $message = "One or more fields exceed the allowed length.";

            $messageType = "error";

        } elseif (!in_array($role, $allowedRoles, true)) {

            $message = "Invalid employee role.";

            $messageType = "error";

        } elseif (strlen($password) < 8) {

            $message = "Password must contain at least 8 characters.";

            $messageType = "error";

        } else {


            // =========================================
            // CHECK DUPLICATE EMPLOYEE ID
            // =========================================

            $check = $conn->prepare(
                "SELECT id
                 FROM employees
                 WHERE employee_id = ?
                 LIMIT 1"
            );


            if (!$check) {

                error_log(
                    "Employee Check Prepare Error: " . $conn->error
                );

                $message = "Unable to validate employee details.";

                $messageType = "error";

            } else {


                $check->bind_param("s", $newEmployeeId);


                if (!$check->execute()) {

                    error_log(
                        "Employee Check Error: " . $check->error
                    );

                    $message = "Unable to validate employee details.";

                    $messageType = "error";

                } else {


                    $result = $check->get_result();


                    if ($result && $result->num_rows > 0) {

                        $message = "Employee ID already exists.";

                        $messageType = "error";

                    } else {


                        // =========================================
                        // HASH PASSWORD
                        // =========================================

                        $hashedPassword = password_hash(
                            $password,
                            PASSWORD_DEFAULT
                        );


                        if ($hashedPassword === false) {

                            $message = "Unable to secure the employee password.";

                            $messageType = "error";

                        } else {


                            // =========================================
                            // INSERT EMPLOYEE
                            // =========================================

                            $stmt = $conn->prepare(
                                "INSERT INTO employees
                                (
                                    employee_id,
                                    full_name,
                                    password_hash,
                                    role,
                                    department,
                                    status
                                )
                                VALUES (?, ?, ?, ?, ?, 'ACTIVE')"
                            );


                            if (!$stmt) {

                                error_log(
                                    "Employee Insert Prepare Error: " .
                                    $conn->error
                                );

                                $message = "Unable to prepare employee registration.";

                                $messageType = "error";

                            } else {


                                $stmt->bind_param(
                                    "sssss",
                                    $newEmployeeId,
                                    $fullName,
                                    $hashedPassword,
                                    $role,
                                    $department
                                );


                                if ($stmt->execute()) {

                                    $message = "Employee added successfully!";

                                    $messageType = "success";

                                    // Clear submitted values after success.

                                    $_POST = [];

                                } else {

                                    error_log(
                                        "Employee Insert Error: " .
                                        $stmt->error
                                    );


                                    if ($stmt->errno === 1062) {

                                        $message = "Employee ID already exists.";

                                    } else {

                                        $message = "Unable to add employee. Please try again.";

                                    }

                                    $messageType = "error";

                                }

                                $stmt->close();

                            }

                        }

                    }

                }

                $check->close();

            }

        }

    }

}

?>
