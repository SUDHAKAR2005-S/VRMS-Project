<?php
// ==========================================================
// SAIL - SALEM STEEL PLANT
// VEHICLE REQUISITION MANAGEMENT SYSTEM
// ALL REQUESTS - BACKEND
//
// FEATURES:
// 1. Employee name from employees table
// 2. Employee ID and employee name search
// 3. Request status filters
// 4. Request statistics
// 5. Pagination
// 6. Prepared SQL statements
// 7. Dynamic vehicle_requests columns
// ==========================================================


// ==========================================================
// TIMEZONE
// ==========================================================

date_default_timezone_set("Asia/Kolkata");


// ==========================================================
// SESSION
// ==========================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// ==========================================================
// AUTHENTICATION AND DATABASE
// ==========================================================

require_once __DIR__ . "/../includes/auth_check.php";
require_once __DIR__ . "/../config/database.php";


// ==========================================================
// ADMIN ACCESS
// ==========================================================

$role = strtoupper(trim($_SESSION["role"] ?? ""));

if ($role !== "ADMIN") {

    header("Location: /VRMS/frontend/pages/dashboard.php");

    exit;
}


// ==========================================================
// ADMIN DETAILS
// ==========================================================

$name = $_SESSION["employee_name"] ?? "Administrator";

$employeeId = $_SESSION["employee_id"] ?? "";

$department = $_SESSION["department"] ?? "Administration";


$avatarInitial = strtoupper(
    substr(trim($name), 0, 1)
);

if ($avatarInitial === "") {
    $avatarInitial = "A";
}


// ==========================================================
// HELPER FUNCTIONS
// ==========================================================

if (!function_exists("e")) {

    function e($value) {

        return htmlspecialchars(
            (string)($value ?? ""),
            ENT_QUOTES,
            "UTF-8"
        );
    }

}


if (!function_exists("formatColumnName")) {

    function formatColumnName($column) {

        return strtoupper(
            str_replace("_", " ", $column)
        );
    }

}


if (!function_exists("formatRequestValue")) {

    function formatRequestValue($column, $value) {

        if ($value === null || $value === "") {

            return "—";
        }

        $columnLower = strtolower($column);

        if (
            strpos($columnLower, "date") !== false ||
            strpos($columnLower, "time") !== false ||
            strpos($columnLower, "created_at") !== false
        ) {

            $timestamp = strtotime((string)$value);

            if ($timestamp !== false) {

                if (
                    strpos($columnLower, "time") !== false &&
                    strpos($columnLower, "date") === false
                ) {

                    return date("h:i A", $timestamp);
                }

                return date("d M Y", $timestamp);
            }
        }

        return (string)$value;
    }

}


if (!function_exists("getStatusClass")) {

    function getStatusClass($status) {

        $status = strtolower(
            trim((string)$status)
        );

        switch ($status) {

            case "approved":

                return "approved";

            case "rejected":

                return "rejected";

            case "pending":

                return "pending";

            default:

                return "other";
        }
    }

}


if (!function_exists("pageUrl")) {

    function pageUrl($pageNumber) {

        $params = $_GET;

        $params["page"] = $pageNumber;

        return "all_requests.php?" .
            http_build_query($params);
    }

}


// ==========================================================
// SQL COLUMN ESCAPING
// ==========================================================

if (!function_exists("quoteColumn")) {

    function quoteColumn($column) {

        return "`" .
            str_replace("`", "``", $column) .
            "`";
    }

}


// ==========================================================
// PREPARED STATEMENT PARAMETER BINDING
// ==========================================================

if (!function_exists("bindDynamicParams")) {

    function bindDynamicParams(
        $statement,
        $types,
        &$values
    ) {

        if ($types === "") {

            return true;
        }

        $references = [];

        foreach ($values as $key => &$value) {

            $references[$key] = &$value;
        }

        unset($value);

        array_unshift($references, $types);

        return call_user_func_array(
            [$statement, "bind_param"],
            $references
        );
    }

}


// ==========================================================
// INITIAL VARIABLES
// ==========================================================

// ALLOWED STATUS FILTERS

$allowedStatuses = [

    "approved",
    "pending",
    "rejected"

];


// GET FILTER VALUES

$statusFilter = strtolower(
    trim($_GET["status"] ?? "")
);

$search = trim(
    $_GET["search"] ?? ""
);


// VALIDATE STATUS

if (!in_array($statusFilter, $allowedStatuses, true)) {

    $statusFilter = "";
}


// PAGE TITLES

$statusTitles = [

    "approved" => "Approved Requests",

    "pending" => "Pending Requests",

    "rejected" => "Rejected Requests"

];


$pageTitle = $statusFilter !== ""
    ? $statusTitles[$statusFilter]
    : "All Requests";


// EXPORT QUERY

$exportQuery = http_build_query([

    "status" => $statusFilter,

    "search" => $search

]);


// ==========================================================
// DATABASE VARIABLES
// ==========================================================

$columns = [];

$displayColumns = [];

$requestRows = [];


// DATABASE COLUMN CHECKS

$hasIdColumn = false;

$hasStatusColumn = false;

$hasRequestIdColumn = false;


// EMPLOYEE JOIN VARIABLES

$employeeIdColumn = null;

$hasEmployeeJoin = false;


// STATISTICS

$totalRequests = 0;

$approvedRequests = 0;

$pendingRequests = 0;

$rejectedRequests = 0;


// PAGINATION

$totalRecords = 0;

$totalPages = 1;

$limit = 10;

$page = max(
    1,
    (int)($_GET["page"] ?? 1)
);

$offset = 0;


// DATABASE ERROR

$databaseError = "";


// ==========================================================
// DATABASE PROCESSING
// ==========================================================

try {

    // ======================================================
    // DATABASE CONNECTION CHECK
    // ======================================================

    if (
        !isset($conn) ||
        !($conn instanceof mysqli)
    ) {

        throw new Exception(
            "Database connection variable is missing."
        );
    }


    if ($conn->connect_error) {

        throw new Exception(
            "Database connection failed."
        );
    }


    $conn->query("SET time_zone = '+05:30'");


    // ======================================================
    // CHECK VEHICLE REQUEST TABLE COLUMNS
    // ======================================================

    $columnResult = $conn->query(
        "SHOW COLUMNS FROM `vehicle_requests`"
    );


    if (!$columnResult) {

        throw new Exception(
            "Unable to access vehicle_requests table: " .
            $conn->error
        );
    }


    while ($column = $columnResult->fetch_assoc()) {

        $columnName = $column["Field"];

        $lowerColumn = strtolower($columnName);


        // STORE DATABASE COLUMNS

        $columns[] = $columnName;


        // CHECK ID

        if ($lowerColumn === "id") {

            $hasIdColumn = true;
        }


        // CHECK REQUEST ID

        if ($lowerColumn === "request_id") {

            $hasRequestIdColumn = true;
        }


        // CHECK STATUS

        if ($lowerColumn === "overall_status") {

            $hasStatusColumn = true;
        }


        // FIND EMPLOYEE ID COLUMN

        if (
            in_array(
                $lowerColumn,
                ["employee_id", "emp_id"],
                true
            )
        ) {

            $employeeIdColumn = $columnName;
        }


        // HIDE DATABASE ID

        if ($lowerColumn !== "id") {

            $displayColumns[] = $columnName;
        }

    }


    $columnResult->free();


    if (empty($columns)) {

        throw new Exception(
            "No columns found in vehicle_requests."
        );
    }


    // ======================================================
    // CHECK EMPLOYEES TABLE
    // ======================================================

    if ($employeeIdColumn !== null) {

        $employeeColumnResult = $conn->query(
            "SHOW COLUMNS FROM `employees`"
        );


        if (!$employeeColumnResult) {

            throw new Exception(
                "Unable to access employees table: " .
                $conn->error
            );
        }


        $employeeTableColumns = [];


        while (
            $employeeColumn = $employeeColumnResult->fetch_assoc()
        ) {

            $employeeTableColumns[] =
                strtolower($employeeColumn["Field"]);
        }


        $employeeColumnResult->free();


        // VERIFY REQUIRED EMPLOYEE COLUMNS

        if (
            !in_array(
                "employee_id",
                $employeeTableColumns,
                true
            ) ||
            !in_array(
                "full_name",
                $employeeTableColumns,
                true
            )
        ) {

            throw new Exception(
                "The employees table must contain employee_id and full_name columns."
            );
        }


        $hasEmployeeJoin = true;


        // ==================================================
        // PREPARE DISPLAY COLUMNS
        // ==================================================

        // REMOVE ANY EXISTING employee_name COLUMN
        // The actual name will come from employees.full_name.

        $filteredColumns = [];


        foreach ($displayColumns as $columnName) {

            if (
                strtolower($columnName) !== "employee_name"
            ) {

                $filteredColumns[] = $columnName;
            }

        }


        $displayColumns = $filteredColumns;


        // INSERT EMPLOYEE NAME AFTER EMPLOYEE ID

        $employeeIdPosition = array_search(
            $employeeIdColumn,
            $displayColumns,
            true
        );


        if ($employeeIdPosition !== false) {

            array_splice(
                $displayColumns,
                $employeeIdPosition + 1,
                0,
                ["employee_name"]
            );

        } else {

            $displayColumns[] = "employee_name";
        }

    }


    // ======================================================
    // BUILD SQL FROM CLAUSE
    // ======================================================

    $fromSQL = "

        FROM `vehicle_requests` AS vr

    ";


    // EMPLOYEE TABLE JOIN

    if ($hasEmployeeJoin) {

        $fromSQL .= "

            LEFT JOIN `employees` AS emp

                ON emp.`employee_id` = vr." .
                quoteColumn($employeeIdColumn);

    }


    // ======================================================
    // REQUEST STATISTICS
    // ======================================================

    if ($hasStatusColumn) {


        $statisticsSQL = "

            SELECT

                COUNT(*) AS total,


                COALESCE(

                    SUM(

                        LOWER(
                            TRIM(overall_status)
                        ) = 'approved'

                    ),

                    0

                ) AS approved,


                COALESCE(

                    SUM(

                        LOWER(
                            TRIM(overall_status)
                        ) = 'pending'

                    ),

                    0

                ) AS pending,


                COALESCE(

                    SUM(

                        LOWER(
                            TRIM(overall_status)
                        ) = 'rejected'

                    ),

                    0

                ) AS rejected


            FROM `vehicle_requests`

        ";


        $statisticsStatement = $conn->prepare(
            $statisticsSQL
        );


        if (!$statisticsStatement) {

            throw new Exception(
                "Unable to prepare statistics query: " .
                $conn->error
            );
        }


        $statisticsStatement->execute();


        $statisticsStatement->bind_result(

            $totalRequests,

            $approvedRequests,

            $pendingRequests,

            $rejectedRequests

        );


        if (!$statisticsStatement->fetch()) {

            throw new Exception(
                "Unable to fetch request statistics."
            );
        }


        $statisticsStatement->close();


    } else {


        // FALLBACK IF overall_status DOES NOT EXIST

        $statisticsStatement = $conn->prepare(

            "SELECT COUNT(*) FROM `vehicle_requests`"

        );


        if (!$statisticsStatement) {

            throw new Exception(
                "Unable to prepare total request query."
            );
        }


        $statisticsStatement->execute();


        $statisticsStatement->bind_result(
            $totalRequests
        );


        $statisticsStatement->fetch();


        $statisticsStatement->close();

    }


    // CONVERT STATISTICS TO INTEGER

    $totalRequests = (int)$totalRequests;

    $approvedRequests = (int)$approvedRequests;

    $pendingRequests = (int)$pendingRequests;

    $rejectedRequests = (int)$rejectedRequests;


    // ======================================================
    // SEARCH AND STATUS FILTER
    // ======================================================

    $conditions = [];

    $parameters = [];


    // ======================================================
    // STATUS FILTER
    // ======================================================

    if (
        $statusFilter !== "" &&
        $hasStatusColumn
    ) {

        $conditions[] = "

            LOWER(
                TRIM(vr.`overall_status`)
            ) = ?

        ";

        $parameters[] = $statusFilter;

    }


    // ======================================================
    // SEARCH FILTER
    // ======================================================

    if ($search !== "") {

        $searchConditions = [];


        // SEARCH VEHICLE REQUEST COLUMNS

        foreach ($columns as $columnName) {

            $lowerColumn = strtolower($columnName);


            // SKIP DATABASE ID

            if ($lowerColumn === "id") {

                continue;
            }


            // SKIP ANY OLD EMPLOYEE NAME COLUMN

            if ($lowerColumn === "employee_name") {

                continue;
            }


            $safeColumn = quoteColumn($columnName);


            $searchConditions[] = "

                CAST(
                    vr.$safeColumn AS CHAR
                ) LIKE ?

            ";


            $parameters[] = "%" . $search . "%";

        }


        // ==================================================
        // SEARCH EMPLOYEE FULL NAME
        // ==================================================

        if ($hasEmployeeJoin) {

            $searchConditions[] = "

                CAST(
                    emp.`full_name` AS CHAR
                ) LIKE ?

            ";


            $parameters[] = "%" . $search . "%";

        }


        // COMBINE SEARCH CONDITIONS

        if (!empty($searchConditions)) {

            $conditions[] = "(" .

                implode(
                    " OR ",
                    $searchConditions
                )

            . ")";

        }

    }


    // ======================================================
    // BUILD WHERE SQL
    // ======================================================

    $whereSQL = "";


    if (!empty($conditions)) {

        $whereSQL = "

            WHERE " .

            implode(
                " AND ",
                $conditions
            );

    }


    // ======================================================
    // COUNT FILTERED RECORDS
    // ======================================================

    $countSQL = "

        SELECT COUNT(*)

        $fromSQL

        $whereSQL

    ";


    $countStatement = $conn->prepare(
        $countSQL
    );


    if (!$countStatement) {

        throw new Exception(
            "Unable to prepare filtered count query: " .
            $conn->error
        );
    }


    // BIND FILTER PARAMETERS

    if (!empty($parameters)) {

        $countParameters = $parameters;

        $types = str_repeat(
            "s",
            count($countParameters)
        );


        bindDynamicParams(
            $countStatement,
            $types,
            $countParameters
        );

    }


    $countStatement->execute();


    $countStatement->bind_result(
        $totalRecords
    );


    $countStatement->fetch();


    $countStatement->close();


    $totalRecords = (int)$totalRecords;


    // ======================================================
    // PAGINATION
    // ======================================================

    $totalPages = max(

        1,

        (int)ceil(
            $totalRecords / $limit
        )

    );


    if ($page > $totalPages) {

        $page = $totalPages;

    }


    $offset = ($page - 1) * $limit;


    // ======================================================
    // FETCH VEHICLE REQUESTS WITH EMPLOYEE NAME
    // ======================================================

    if (!empty($displayColumns)) {


        // ==================================================
        // SELECT REQUEST TABLE COLUMNS
        // ==================================================

        // Select actual vehicle_requests columns individually.
        // This prevents duplicate employee_name aliases if an
        // old employee_name column exists in vehicle_requests.

        $selectFields = [];


        foreach ($columns as $columnName) {

            if (
                strtolower($columnName) === "employee_name"
            ) {

                continue;
            }


            $safeColumn = quoteColumn($columnName);


            $selectFields[] = "

                vr.$safeColumn AS $safeColumn

            ";

        }


        // ==================================================
        // SELECT ACTUAL EMPLOYEE FULL NAME
        // ==================================================

        if ($hasEmployeeJoin) {

            $selectFields[] = "

                emp.`full_name` AS `employee_name`

            ";

        }


        $selectSQL = "

            SELECT

                " . implode(
                    ",",
                    $selectFields
                ) . "

        ";


        // ==================================================
        // ORDER BY
        // ==================================================

        if ($hasIdColumn) {

            $orderColumn = "vr.`id`";

        } elseif ($hasRequestIdColumn) {

            $orderColumn = "vr.`request_id`";

        } else {

            $orderColumn =
                "vr." . quoteColumn($columns[0]);

        }


        // ==================================================
        // FINAL REQUEST SQL
        // ==================================================

        $sql = "

            $selectSQL

            $fromSQL

            $whereSQL

            ORDER BY $orderColumn DESC

            LIMIT ? OFFSET ?

        ";


        $statement = $conn->prepare($sql);


        if (!$statement) {

            throw new Exception(
                "Unable to prepare vehicle request query: " .
                $conn->error
            );
        }


        // ==================================================
        // BIND QUERY PARAMETERS
        // ==================================================

        $queryParameters = $parameters;


        $queryParameters[] = $limit;

        $queryParameters[] = $offset;


        $types = str_repeat(

            "s",

            count($parameters)

        ) . "ii";


        bindDynamicParams(

            $statement,

            $types,

            $queryParameters

        );


        // ==================================================
        // EXECUTE QUERY
        // ==================================================

        $statement->execute();


        // ==================================================
        // FETCH RESULT WITHOUT get_result()
        // ==================================================

        $metadata = $statement->result_metadata();


        if (!$metadata) {

            throw new Exception(
                "Unable to read request result columns."
            );
        }


        $fieldNames = [];

        $rowValues = [];

        $bindReferences = [];


        // GET RESULT COLUMN NAMES

        while ($field = $metadata->fetch_field()) {

            $fieldNames[] = $field->name;

            $rowValues[$field->name] = null;

        }


        $metadata->free();


        // ==================================================
        // BIND RESULT VARIABLES
        // ==================================================

        foreach ($fieldNames as $fieldName) {

            $bindReferences[] = &$rowValues[$fieldName];

        }


        call_user_func_array(

            [$statement, "bind_result"],

            $bindReferences

        );


        // ==================================================
        // STORE REQUEST RECORDS
        // ==================================================

        while ($statement->fetch()) {

            $row = [];


            foreach ($fieldNames as $fieldName) {

                $row[$fieldName] =
                    $rowValues[$fieldName];

            }


            $requestRows[] = $row;

        }


        $statement->close();

    }


} catch (Throwable $exception) {


    // ======================================================
    // ERROR LOGGING
    // ======================================================

    error_log(

        "SAIL All Requests Error: " .
        $exception->getMessage()

    );


    // USER-FRIENDLY ERROR

    $databaseError =

        "Unable to load vehicle requests. " .

        "Please check the database table and connection settings.";


    $requestRows = [];

}

?>