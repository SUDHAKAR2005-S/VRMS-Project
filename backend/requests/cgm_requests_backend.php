
<?php
// ==================================================
// SAIL - SALEM STEEL PLANT
// CGM PENDING VEHICLE REQUESTS - BACKEND
// EMPLOYEE → HOD → CGM → ED
// HOD → CGM → ED
// FORWARD + REJECT
// AUTOMATIC ED ASSIGNMENT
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
// 3. FLASH MESSAGE HELPER
// ==================================================

function cgmRedirect()
{
    header("Location: cgm_requests.php");
    exit;
}


function cgmSetMessage($type, $text)
{
    $_SESSION["cgm_message"] = [
        "type" => $type,
        "text" => $text
    ];
}


// ==================================================
// 4. CSRF TOKEN
// ==================================================

if (empty($_SESSION["csrf_token"])) {

    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

}

$csrfToken = $_SESSION["csrf_token"];


// ==================================================
// 5. RESOLVE ED EMPLOYEE ID
// ==================================================

function cgmResolveEdEmployeeId(
    mysqli $conn,
    $hodEmployeeId,
    $cgmEmployeeId
) {

    $hodEmployeeId = trim((string)$hodEmployeeId);

    $cgmEmployeeId = trim((string)$cgmEmployeeId);


    if ($hodEmployeeId === "" || $cgmEmployeeId === "") {

        throw new Exception(
            "HOD or CGM Employee ID is missing. Unable to identify ED."
        );

    }


    // --------------------------------------------------
    // FIND ED USING HOD + CGM APPROVAL HIERARCHY
    // --------------------------------------------------

    $sql = "

        SELECT DISTINCT

            ah.ed_employee_id

        FROM approval_hierarchy AS ah

        INNER JOIN employees AS ed

            ON ed.employee_id = ah.ed_employee_id

        WHERE ah.hod_employee_id = ?

          AND ah.cgm_employee_id = ?

          AND ah.ed_employee_id IS NOT NULL

          AND TRIM(ah.ed_employee_id) <> ''

          AND UPPER(TRIM(ed.role)) = 'ED'

          AND UPPER(TRIM(ed.status)) = 'ACTIVE'

        LIMIT 2

    ";


    $stmt = $conn->prepare($sql);

    if (!$stmt) {

        error_log(
            "ED Assignment Prepare Error: " . $conn->error
        );

        throw new Exception(
            "Unable to retrieve ED assignment from approval hierarchy."
        );

    }


    $stmt->bind_param(
        "ss",
        $hodEmployeeId,
        $cgmEmployeeId
    );


    if (!$stmt->execute()) {

        error_log(
            "ED Assignment Execute Error: " . $stmt->error
        );

        $stmt->close();

        throw new Exception(
            "Unable to retrieve ED employee details."
        );

    }


    $result = $stmt->get_result();

    $edAssignments = [];


    while ($row = $result->fetch_assoc()) {

        $edId = trim((string)$row["ed_employee_id"]);

        if ($edId !== "") {

            $edAssignments[] = $edId;

        }

    }


    $stmt->close();


    // --------------------------------------------------
    // NO ED ASSIGNMENT
    // --------------------------------------------------

    if (count($edAssignments) === 0) {

        throw new Exception(

            "No active ED assignment found for HOD " .
            $hodEmployeeId .
            " and CGM " .
            $cgmEmployeeId .
            ". Please configure this combination in approval_hierarchy."

        );

    }


    // --------------------------------------------------
    // MULTIPLE ED ASSIGNMENTS
    // --------------------------------------------------

    if (count($edAssignments) > 1) {

        throw new Exception(

            "Multiple ED assignments found for this HOD and CGM. " .
            "Please ask the administrator to correct approval_hierarchy."

        );

    }


    return $edAssignments[0];

}


// ==================================================
// 6. VALIDATE EXISTING ED EMPLOYEE ID
// ==================================================

function cgmValidateEdEmployeeId(mysqli $conn, $edEmployeeId)
{
    $edEmployeeId = trim((string)$edEmployeeId);

    if ($edEmployeeId === "") {

        return false;

    }


    $sql = "

        SELECT employee_id

        FROM employees

        WHERE employee_id = ?

          AND UPPER(TRIM(role)) = 'ED'

          AND UPPER(TRIM(status)) = 'ACTIVE'

        LIMIT 1

    ";


    $stmt = $conn->prepare($sql);

    if (!$stmt) {

        throw new Exception(
            "Unable to validate ED employee account."
        );

    }


    $stmt->bind_param("s", $edEmployeeId);


    if (!$stmt->execute()) {

        $stmt->close();

        throw new Exception(
            "Unable to validate ED employee account."
        );

    }


    $stmt->store_result();

    $valid = ($stmt->num_rows === 1);

    $stmt->close();

    return $valid;

}


// ==================================================
// 7. HANDLE CGM FORWARD / REJECT ACTION
// ==================================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {


    // ==========================================
    // CSRF VALIDATION
    // ==========================================

    $submittedToken = $_POST["csrf_token"] ?? "";

    $sessionToken = $_SESSION["csrf_token"] ?? "";


    if (

        !is_string($submittedToken) ||

        $sessionToken === "" ||

        !hash_equals($sessionToken, $submittedToken)

    ) {

        cgmSetMessage(
            "error",
            "Invalid submission. Please refresh the page and try again."
        );

        cgmRedirect();

    }


    // ==========================================
    // REQUEST ID
    // ==========================================

    $requestId = filter_var(
        $_POST["request_id"] ?? "",
        FILTER_VALIDATE_INT
    );


    if (!$requestId || $requestId < 1) {

        cgmSetMessage(
            "error",
            "Invalid vehicle request."
        );

        cgmRedirect();

    }


    // ==========================================
    // ACTION
    // ==========================================

    $action = strtolower(
        trim((string)($_POST["action"] ?? "forward"))
    );


    if (!in_array($action, ["forward", "reject"], true)) {

        cgmSetMessage(
            "error",
            "Invalid action. Please try again."
        );

        cgmRedirect();

    }


    // ==========================================
    // BEGIN TRANSACTION
    // ==========================================

    try {

        $conn->begin_transaction();


        // ==========================================
        // LOCK REQUEST
        // ==========================================

        $checkSql = "

            SELECT

                request_id,

                employee_id,

                cgm_employee_id,

                cgm_status,

                hod_status,

                hod_employee_id,

                ed_employee_id,

                overall_status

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

            $checkStmt->close();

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


        // ==========================================
        // CHECK HOD STATUS
        // ==========================================

        if ($checkRow["hod_status"] !== "Forwarded") {

            throw new Exception(
                "The HOD has not forwarded this request."
            );

        }


        // ==========================================
        // CHECK CGM STATUS
        // ==========================================

        if ($checkRow["cgm_status"] !== "Pending") {

            throw new Exception(
                "This request has already been forwarded or processed."
            );

        }


        // ==========================================
        // 7A. REJECT REQUEST
        // ==========================================

        if ($action === "reject") {


            $rejectSql = "

                UPDATE vehicle_requests

                SET

                    cgm_status = 'Rejected',

                    overall_status = 'Rejected'

                WHERE request_id = ?

                  AND cgm_employee_id = ?

                  AND hod_status = 'Forwarded'

                  AND cgm_status = 'Pending'

            ";


            $rejectStmt = $conn->prepare($rejectSql);

            if (!$rejectStmt) {

                throw new Exception(
                    "Unable to prepare CGM rejection update."
                );

            }


            $rejectStmt->bind_param(
                "is",
                $requestId,
                $employeeId
            );


            if (!$rejectStmt->execute()) {

                $rejectStmt->close();

                throw new Exception(
                    "Unable to reject the vehicle request."
                );

            }


            if ($rejectStmt->affected_rows !== 1) {

                $rejectStmt->close();

                throw new Exception(
                    "The request was not rejected. Please refresh and try again."
                );

            }


            $rejectStmt->close();


            // ======================================
            // VERIFY REJECTION
            // ======================================

            $verifyRejectSql = "

                SELECT

                    cgm_status,

                    overall_status

                FROM vehicle_requests

                WHERE request_id = ?

                  AND cgm_employee_id = ?

                LIMIT 1

            ";


            $verifyRejectStmt = $conn->prepare($verifyRejectSql);

            if (!$verifyRejectStmt) {

                throw new Exception(
                    "Unable to verify CGM rejection status."
                );

            }


            $verifyRejectStmt->bind_param(
                "is",
                $requestId,
                $employeeId
            );


            if (!$verifyRejectStmt->execute()) {

                $verifyRejectStmt->close();

                throw new Exception(
                    "Unable to verify rejected request."
                );

            }


            $verifyRejectResult = $verifyRejectStmt->get_result();

            $rejected = $verifyRejectResult->fetch_assoc();

            $verifyRejectStmt->close();


            if (

                !$rejected ||

                $rejected["cgm_status"] !== "Rejected" ||

                $rejected["overall_status"] !== "Rejected"

            ) {

                throw new Exception(
                    "Request rejection could not be verified."
                );

            }


            $conn->commit();


            cgmSetMessage(
                "success",
                "Request #" . $requestId .
                " has been rejected successfully."
            );


        } else {


            // ==========================================
            // 7B. FORWARD REQUEST TO ED
            // ==========================================


            $hodEmployeeId = trim(
                (string)($checkRow["hod_employee_id"] ?? "")
            );


            $edEmployeeId = trim(
                (string)($checkRow["ed_employee_id"] ?? "")
            );


            // ======================================
            // CHECK EXISTING ED ASSIGNMENT
            // ======================================

            if ($edEmployeeId !== "") {

                // ED is already assigned.
                // Verify that the account is active.

                if (!cgmValidateEdEmployeeId(
                    $conn,
                    $edEmployeeId
                )) {

                    throw new Exception(
                        "The assigned ED account is invalid or inactive. Please check approval_hierarchy."
                    );

                }

            } else {

                // ======================================
                // AUTOMATICALLY FIND ED
                // ======================================

                $edEmployeeId = cgmResolveEdEmployeeId(

                    $conn,

                    $hodEmployeeId,

                    $employeeId

                );

            }


            // ======================================
            // SAVE ED + FORWARD TO ED
            // ======================================

            $updateSql = "

                UPDATE vehicle_requests

                SET

                    ed_employee_id = ?,

                    cgm_status = 'Forwarded',

                    cgm_forwarded_at = NOW()

                WHERE request_id = ?

                  AND cgm_employee_id = ?

                  AND hod_status = 'Forwarded'

                  AND cgm_status = 'Pending'

            ";


            $updateStmt = $conn->prepare($updateSql);

            if (!$updateStmt) {

                throw new Exception(
                    "Unable to prepare CGM approval update."
                );

            }


            $updateStmt->bind_param(

                "sis",

                $edEmployeeId,

                $requestId,

                $employeeId

            );


            if (!$updateStmt->execute()) {

                $updateStmt->close();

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
            // VERIFY FORWARD UPDATE
            // ==========================================

            $verifySql = "

                SELECT

                    cgm_status,

                    cgm_forwarded_at,

                    ed_employee_id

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

                $verifyStmt->close();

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

                empty($verified["cgm_forwarded_at"]) ||

                trim((string)$verified["ed_employee_id"]) !== $edEmployeeId

            ) {

                throw new Exception(
                    "Request forwarding could not be verified."
                );

            }


            // ======================================
            // COMMIT TRANSACTION
            // ======================================

            $conn->commit();


            cgmSetMessage(

                "success",

                "Request #" . $requestId .
                " successfully forwarded to ED (" .
                $edEmployeeId .
                ")."

            );

        }


    } catch (Throwable $e) {


        // ==========================================
        // ROLLBACK
        // ==========================================

        try {

            $conn->rollback();

        } catch (Throwable $rollbackError) {

            error_log(
                "CGM Rollback Error: " .
                $rollbackError->getMessage()
            );

        }


        error_log(
            "CGM Action Error: " . $e->getMessage()
        );


        cgmSetMessage(
            "error",
            $e->getMessage()
        );

    }


    cgmRedirect();

}


// ==================================================
// 8. FLASH MESSAGE
// ==================================================

$cgmMessage = $_SESSION["cgm_message"] ?? null;

unset($_SESSION["cgm_message"]);


// ==================================================
// 9. FETCH CGM PENDING REQUESTS WITH EMPLOYEE NAME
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


    $stmt->bind_param(
        "s",
        $employeeId
    );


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
