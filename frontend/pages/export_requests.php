<?php
// ==========================================================
// SAIL - SALEM STEEL PLANT
// VEHICLE REQUISITION MANAGEMENT SYSTEM
// ALL REQUESTS - PDF / EXCEL / WORD EXPORT
//
// FEATURES:
// 1. PDF export
// 2. Excel export (.xls)
// 3. Word export (.doc)
// 4. Employee name from employees.full_name
// 5. Employee ID and employee name search
// 6. Approved / Pending / Rejected filters
// 7. Exports all matching records (no pagination)
// 8. Uses request_id instead of assuming id exists
// 9. Compatible with MySQLi without get_result()
// ==========================================================


// ==========================================================
// TIMEZONE AND SESSION
// ==========================================================

date_default_timezone_set("Asia/Kolkata");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// ==========================================================
// AUTHENTICATION AND DATABASE
// ==========================================================

require_once __DIR__ . "/../../backend/includes/auth_check.php";
require_once __DIR__ . "/../../backend/config/database.php";


// ==========================================================
// ADMIN ACCESS ONLY
// ==========================================================

if (strtoupper(trim($_SESSION["role"] ?? "")) !== "ADMIN") {
    http_response_code(403);
    exit("Access denied.");
}


// ==========================================================
// DATABASE CONNECTION CHECK
// ==========================================================

if (!isset($conn) || !($conn instanceof mysqli)) {
    http_response_code(500);
    exit("Database connection is unavailable.");
}

if ($conn->connect_error) {
    http_response_code(500);
    exit("Database connection failed.");
}

$conn->set_charset("utf8mb4");

$conn->query("SET time_zone = '+05:30'");


// ==========================================================
// HELPER FUNCTIONS
// ==========================================================

function exportEscape($value) {

    return htmlspecialchars(
        (string)($value ?? ""),
        ENT_QUOTES | ENT_SUBSTITUTE,
        "UTF-8"
    );
}


// ==========================================================
// XML ESCAPING
// ==========================================================

function exportXmlEscape($value) {

    $value = (string)($value ?? "");

    // Remove invalid XML control characters.
    $value = preg_replace(
        '/[\x00-\x08\x0B\x0C\x0E-\x1F]/',
        '',
        $value
    );

    return htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_XML1 | ENT_SUBSTITUTE,
        "UTF-8"
    );
}


// ==========================================================
// COLUMN NAME FORMATTING
// ==========================================================

function exportColumnName($column) {

    return strtoupper(
        str_replace("_", " ", $column)
    );
}


// ==========================================================
// FORMAT DATABASE VALUES
// ==========================================================

function exportValue($column, $value) {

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


// ==========================================================
// SAFE SQL COLUMN NAME
// ==========================================================

function exportQuoteColumn($column) {

    return "`" .
        str_replace("`", "``", $column) .
        "`";
}


// ==========================================================
// BIND DYNAMIC PARAMETERS
// ==========================================================

function exportBind($statement, &$parameters) {

    if (empty($parameters)) {
        return true;
    }

    $types = str_repeat(
        "s",
        count($parameters)
    );

    $values = [];

    foreach ($parameters as $key => &$value) {
        $values[$key] = &$value;
    }

    unset($value);

    array_unshift($values, $types);

    return call_user_func_array(
        [$statement, "bind_param"],
        $values
    );
}


// ==========================================================
// PDF TEXT ESCAPING
// ==========================================================

function pdfEscape($text) {

    $text = (string)$text;

    if (function_exists("iconv")) {

        $converted = @iconv(
            "UTF-8",
            "Windows-1252//TRANSLIT//IGNORE",
            $text
        );

        if ($converted !== false) {
            $text = $converted;
        }
    }

    return str_replace(
        ["\\", "(", ")", "\r", "\n"],
        ["\\\\", "\\(", "\\)", "", " "],
        $text
    );
}


// ==========================================================
// PDF TEXT LENGTH
// ==========================================================

function pdfShortText($text, $length = 180) {

    $text = (string)$text;

    if (function_exists("mb_substr")) {
        return mb_substr($text, 0, $length, "UTF-8");
    }

    return substr($text, 0, $length);
}


// ==========================================================
// CREATE PDF DOCUMENT
// ==========================================================

function createPDF($title, $headers, $rows) {

    $lines = [];

    $lines[] = "SAIL - SALEM STEEL PLANT";

    $lines[] = $title;

    $lines[] = "Generated on: " . date("d M Y h:i A");

    $lines[] = str_repeat("-", 125);

    $lines[] = implode(" | ", $headers);

    $lines[] = str_repeat("-", 125);


    // REQUEST RECORDS

    if (empty($rows)) {

        $lines[] = "No matching vehicle requests found.";

    } else {

        foreach ($rows as $row) {

            $values = [];

            foreach ($row as $value) {

                $value = preg_replace(
                    '/\s+/',
                    ' ',
                    (string)$value
                );

                $values[] = $value;
            }

            $line = implode(" | ", $values);

            $lines[] = pdfShortText($line, 180);
        }
    }


    // SPLIT INTO PDF PAGES

    $pages = array_chunk($lines, 48);

    if (empty($pages)) {
        $pages = [["No records found."]];
    }


    // PDF OBJECTS

    $objects = [];

    $pageObjectIds = [];

    $objects[1] = "<< /Type /Catalog /Pages 2 0 R >>";

    $objects[3] =
        "<< /Type /Font /Subtype /Type1 " .
        "/BaseFont /Helvetica " .
        "/Encoding /WinAnsiEncoding >>";


    $nextId = 4;


    // CREATE EACH PAGE

    foreach ($pages as $pageLines) {

        $pageId = $nextId++;

        $contentId = $nextId++;

        $pageObjectIds[] = $pageId;


        $stream = "BT\n/F1 7 Tf\n40 555 Td\n11 TL\n";


        foreach ($pageLines as $lineIndex => $line) {

            if ($lineIndex > 0) {
                $stream .= "T*\n";
            }

            $stream .=
                "(" . pdfEscape($line) . ") Tj\n";
        }


        $stream .= "ET";


        // CONTENT OBJECT

        $objects[$contentId] =

            "<< /Length " . strlen($stream) . " >>\n" .

            "stream\n" .

            $stream .

            "\nendstream";


        // PAGE OBJECT

        $objects[$pageId] =

            "<< /Type /Page " .

            "/Parent 2 0 R " .

            "/MediaBox [0 0 842 595] " .

            "/Resources << /Font << /F1 3 0 R >> >> " .

            "/Contents " . $contentId . " 0 R >>";
    }


    // PAGE TREE

    $kids = [];

    foreach ($pageObjectIds as $pageId) {

        $kids[] = $pageId . " 0 R";
    }


    $objects[2] =

        "<< /Type /Pages " .

        "/Kids [" . implode(" ", $kids) . "] " .

        "/Count " . count($pageObjectIds) . " >>";


    ksort($objects);


    // BUILD PDF

    $pdf = "%PDF-1.4\n";

    $offsets = [0];


    foreach ($objects as $id => $object) {

        $offsets[$id] = strlen($pdf);

        $pdf .= $id . " 0 obj\n";

        $pdf .= $object . "\n";

        $pdf .= "endobj\n";
    }


    // CROSS REFERENCE TABLE

    $xrefPosition = strlen($pdf);

    $maxId = max(array_keys($objects));


    $pdf .= "xref\n";

    $pdf .= "0 " . ($maxId + 1) . "\n";

    $pdf .= "0000000000 65535 f \n";


    for ($i = 1; $i <= $maxId; $i++) {

        $offset = $offsets[$i] ?? 0;

        $pdf .= sprintf(
            "%010d 00000 n \n",
            $offset
        );
    }


    // PDF TRAILER

    $pdf .= "trailer\n";

    $pdf .=
        "<< /Size " . ($maxId + 1) .
        " /Root 1 0 R >>\n";

    $pdf .= "startxref\n";

    $pdf .= $xrefPosition . "\n";

    $pdf .= "%%EOF";


    return $pdf;
}


// ==========================================================
// FETCH MYSQLI RESULTS WITHOUT get_result()
// ==========================================================

function exportFetchAll($statement) {

    $metadata = $statement->result_metadata();

    if (!$metadata) {
        throw new Exception(
            "Unable to read export result columns."
        );
    }

    $fieldNames = [];

    $rowValues = [];

    $bindReferences = [];


    // GET COLUMN NAMES

    while ($field = $metadata->fetch_field()) {

        $fieldNames[] = $field->name;

        $rowValues[$field->name] = null;
    }


    $metadata->free();


    if (empty($fieldNames)) {
        return [];
    }


    // BIND RESULT VARIABLES

    foreach ($fieldNames as $fieldName) {

        $bindReferences[] = &$rowValues[$fieldName];
    }


    call_user_func_array(
        [$statement, "bind_result"],
        $bindReferences
    );


    // FETCH ROWS

    $records = [];

    while ($statement->fetch()) {

        $record = [];

        foreach ($fieldNames as $fieldName) {

            $record[$fieldName] =
                $rowValues[$fieldName];
        }

        $records[] = $record;
    }


    return $records;
}


// ==========================================================
// GET EXPORT FORMAT
// ==========================================================

$format = strtolower(
    trim($_GET["format"] ?? "")
);


if (!in_array($format, ["pdf", "excel", "doc"], true)) {

    http_response_code(400);

    exit("Invalid export format.");
}


// ==========================================================
// FILTERS
// ==========================================================

$allowedStatuses = [

    "approved",
    "pending",
    "rejected"

];


$statusFilter = strtolower(
    trim($_GET["status"] ?? "")
);


$search = trim(
    $_GET["search"] ?? ""
);


if (!in_array($statusFilter, $allowedStatuses, true)) {

    $statusFilter = "";
}


// ==========================================================
// EXPORT PROCESSING
// ==========================================================

try {


    // ======================================================
    // CHECK VEHICLE REQUEST TABLE
    // ======================================================

    $columnResult = $conn->query(

        "SHOW COLUMNS FROM `vehicle_requests`"

    );


    if (!$columnResult) {

        throw new Exception(
            "Unable to read vehicle_requests columns: " .
            $conn->error
        );
    }


    $vehicleColumns = [];

    $hasIdColumn = false;

    $hasRequestIdColumn = false;

    $hasStatusColumn = false;

    $employeeIdColumn = null;


    // READ VEHICLE REQUEST COLUMNS

    while ($column = $columnResult->fetch_assoc()) {

        $columnName = $column["Field"];

        $lowerColumn = strtolower($columnName);

        $vehicleColumns[] = $columnName;


        if ($lowerColumn === "id") {
            $hasIdColumn = true;
        }


        if ($lowerColumn === "request_id") {
            $hasRequestIdColumn = true;
        }


        if ($lowerColumn === "overall_status") {
            $hasStatusColumn = true;
        }


        if (
            in_array(
                $lowerColumn,
                ["employee_id", "emp_id"],
                true
            )
        ) {

            $employeeIdColumn = $columnName;
        }
    }


    $columnResult->free();


    if (empty($vehicleColumns)) {

        throw new Exception(
            "No columns found in vehicle_requests."
        );
    }


    // ======================================================
    // EMPLOYEE TABLE CHECK
    // ======================================================

    $hasEmployeeJoin = false;


    if ($employeeIdColumn !== null) {


        $employeeColumnResult = $conn->query(

            "SHOW COLUMNS FROM `employees`"

        );


        if (!$employeeColumnResult) {

            throw new Exception(
                "Unable to read employees table columns: " .
                $conn->error
            );
        }


        $employeeColumns = [];


        while (
            $employeeColumn = $employeeColumnResult->fetch_assoc()
        ) {

            $employeeColumns[] = strtolower(
                $employeeColumn["Field"]
            );
        }


        $employeeColumnResult->free();


        // REQUIRED EMPLOYEE COLUMNS

        if (
            !in_array(
                "employee_id",
                $employeeColumns,
                true
            )
        ) {

            throw new Exception(
                "employee_id column is missing from employees table."
            );
        }


        if (
            !in_array(
                "full_name",
                $employeeColumns,
                true
            )
        ) {

            throw new Exception(
                "full_name column is missing from employees table."
            );
        }


        $hasEmployeeJoin = true;
    }


    // ======================================================
    // PREPARE DISPLAY COLUMNS
    // ======================================================

    $displayColumns = [];


    foreach ($vehicleColumns as $columnName) {

        $lowerColumn = strtolower($columnName);


        // HIDE DATABASE ID

        if ($lowerColumn === "id") {
            continue;
        }


        // EMPLOYEE NAME WILL COME FROM employees.full_name

        if (
            $hasEmployeeJoin &&
            $lowerColumn === "employee_name"
        ) {

            continue;
        }


        $displayColumns[] = $columnName;
    }


    // ======================================================
    // INSERT EMPLOYEE NAME AFTER EMPLOYEE ID
    // ======================================================

    if ($hasEmployeeJoin) {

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


    if (empty($displayColumns)) {

        throw new Exception(
            "No exportable columns found."
        );
    }


    // ======================================================
    // BUILD FROM AND JOIN CLAUSE
    // ======================================================

    $fromSQL = "

        FROM `vehicle_requests` AS vr

    ";


    if ($hasEmployeeJoin) {

        $fromSQL .= "

            LEFT JOIN `employees` AS emp

                ON emp.`employee_id` = vr." .

                exportQuoteColumn($employeeIdColumn);
    }


    // ======================================================
    // BUILD STATUS AND SEARCH FILTERS
    // ======================================================

    $conditions = [];

    $parameters = [];


    // STATUS FILTER

    if ($statusFilter !== "") {

        if (!$hasStatusColumn) {

            throw new Exception(
                "overall_status column is missing from vehicle_requests."
            );
        }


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

        foreach ($vehicleColumns as $columnName) {

            $lowerColumn = strtolower($columnName);


            if ($lowerColumn === "id") {
                continue;
            }


            if ($lowerColumn === "employee_name") {
                continue;
            }


            $safeColumn = exportQuoteColumn($columnName);


            $searchConditions[] = "

                CAST(
                    vr.$safeColumn AS CHAR
                ) LIKE ?

            ";


            $parameters[] = "%" . $search . "%";
        }


        // SEARCH EMPLOYEE NAME

        if ($hasEmployeeJoin) {

            $searchConditions[] = "

                CAST(
                    emp.`full_name` AS CHAR
                ) LIKE ?

            ";


            $parameters[] = "%" . $search . "%";
        }


        if (!empty($searchConditions)) {

            $conditions[] = "(" .

                implode(
                    " OR ",
                    $searchConditions
                ) .

            ")";
        }
    }


    // ======================================================
    // BUILD WHERE CLAUSE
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
    // BUILD SELECT COLUMNS
    // ======================================================

    $selectFields = [];


    foreach ($vehicleColumns as $columnName) {

        // SKIP ANY OLD EMPLOYEE NAME COLUMN

        if (strtolower($columnName) === "employee_name") {
            continue;
        }


        $safeColumn = exportQuoteColumn($columnName);


        $selectFields[] = "

            vr.$safeColumn AS $safeColumn

        ";
    }


    // ADD EMPLOYEE FULL NAME

    if ($hasEmployeeJoin) {

        $selectFields[] = "

            emp.`full_name` AS `employee_name`

        ";
    }


    $selectSQL = "

        SELECT

            " . implode(",", $selectFields) . "

    ";


    // ======================================================
    // ORDER BY - SUPPORT request_id AND id
    // ======================================================

    if ($hasRequestIdColumn) {

        $orderColumn = "vr.`request_id`";

    } elseif ($hasIdColumn) {

        $orderColumn = "vr.`id`";

    } else {

        $orderColumn =
            "vr." . exportQuoteColumn($vehicleColumns[0]);
    }


    // ======================================================
    // FINAL EXPORT QUERY
    // ======================================================

    $sql = "

        $selectSQL

        $fromSQL

        $whereSQL

        ORDER BY $orderColumn DESC

    ";


    // ======================================================
    // PREPARE QUERY
    // ======================================================

    $stmt = $conn->prepare($sql);


    if (!$stmt) {

        throw new Exception(
            "Unable to prepare export query: " .
            $conn->error
        );
    }


    // ======================================================
    // BIND SEARCH AND STATUS PARAMETERS
    // ======================================================

    if (!empty($parameters)) {

        exportBind(
            $stmt,
            $parameters
        );
    }


    // ======================================================
    // EXECUTE QUERY
    // ======================================================

    if (!$stmt->execute()) {

        throw new Exception(
            "Unable to execute export query: " .
            $stmt->error
        );
    }


    // ======================================================
    // FETCH ALL MATCHING RECORDS
    // ======================================================

    $records = exportFetchAll($stmt);

    $stmt->close();


    // ======================================================
    // PREPARE HEADERS AND ROWS
    // ======================================================

    $headers = [];

    foreach ($displayColumns as $columnName) {

        $headers[] = exportColumnName($columnName);
    }


    $rows = [];


    foreach ($records as $record) {

        $row = [];


        foreach ($displayColumns as $columnName) {

            $value = $record[$columnName] ?? "";


            $row[] = exportValue(
                $columnName,
                $value
            );
        }


        $rows[] = $row;
    }


    // ======================================================
    // EXPORT TITLE AND FILENAME
    // ======================================================

    $title = $statusFilter !== ""

        ? ucfirst($statusFilter) . " Vehicle Requests"

        : "All Vehicle Requests";


    $filename =

        "SAIL_Vehicle_Requests_" .

        date("Ymd_His");



    // ======================================================
    // PDF EXPORT
    // ======================================================

    if ($format === "pdf") {


        $pdf = createPDF(
            $title,
            $headers,
            $rows
        );


        header("Content-Type: application/pdf");

        header(
            'Content-Disposition: attachment; filename="' .
            $filename . '.pdf"'
        );

        header(
            "Content-Length: " . strlen($pdf)
        );

        header("Cache-Control: private, max-age=0, must-revalidate");

        header("Pragma: public");


        echo $pdf;

        exit;
    }



    // ======================================================
    // EXCEL EXPORT
    // Excel-compatible XML Spreadsheet (.xls)
    // ======================================================

    if ($format === "excel") {


        header(
            "Content-Type: application/vnd.ms-excel; charset=UTF-8"
        );


        header(
            'Content-Disposition: attachment; filename="' .
            $filename . '.xls"'
        );


        header("Cache-Control: private, max-age=0, must-revalidate");

        header("Pragma: public");


        // UTF-8 BOM

        echo "\xEF\xBB\xBF";


        // XML DECLARATION

        echo '<?xml version="1.0" encoding="UTF-8"?>';

        echo '<?mso-application progid="Excel.Sheet"?>';


        ?>

<Workbook
    xmlns="urn:schemas-microsoft-com:office:spreadsheet"
    xmlns:o="urn:schemas-microsoft-com:office:office"
    xmlns:x="urn:schemas-microsoft-com:office:excel"
    xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"
    xmlns:html="http://www.w3.org/TR/REC-html40">

    <DocumentProperties
        xmlns="urn:schemas-microsoft-com:office:office">

        <Author>SAIL - Salem Steel Plant</Author>

        <Title><?= exportXmlEscape($title) ?></Title>

        <Created><?= date("Y-m-d\TH:i:s\Z") ?></Created>

    </DocumentProperties>


    <Worksheet ss:Name="Vehicle Requests">

        <Table>


            <!-- ORGANIZATION NAME -->

            <Row>

                <Cell>

                    <Data ss:Type="String">
                        SAIL - SALEM STEEL PLANT
                    </Data>

                </Cell>

            </Row>


            <!-- REPORT TITLE -->

            <Row>

                <Cell>

                    <Data ss:Type="String">
                        <?= exportXmlEscape($title) ?>
                    </Data>

                </Cell>

            </Row>


            <!-- GENERATED DATE -->

            <Row>

                <Cell>

                    <Data ss:Type="String">
                        Generated: <?= date("d M Y h:i A") ?>
                    </Data>

                </Cell>

            </Row>


            <!-- EMPTY ROW -->

            <Row></Row>


            <!-- TABLE HEADERS -->

            <Row>

                <?php foreach ($headers as $header): ?>

                    <Cell>

                        <Data ss:Type="String"><?= exportXmlEscape($header) ?></Data>

                    </Cell>

                <?php endforeach; ?>

            </Row>


            <!-- REQUEST RECORDS -->

            <?php foreach ($rows as $row): ?>

                <Row>

                    <?php foreach ($row as $value): ?>

                        <Cell>

                            <Data ss:Type="String"><?= exportXmlEscape($value) ?></Data>

                        </Cell>

                    <?php endforeach; ?>

                </Row>

            <?php endforeach; ?>


            <!-- NO RECORDS -->

            <?php if (empty($rows)): ?>

                <Row>

                    <Cell>

                        <Data ss:Type="String">
                            No matching vehicle requests found.
                        </Data>

                    </Cell>

                </Row>

            <?php endif; ?>


        </Table>

    </Worksheet>

</Workbook>

        <?php

        exit;
    }



    // ======================================================
    // WORD DOCUMENT EXPORT
    // ======================================================

    if ($format === "doc") {


        header(
            "Content-Type: application/msword; charset=UTF-8"
        );


        header(
            'Content-Disposition: attachment; filename="' .
            $filename . '.doc"'
        );


        header("Cache-Control: private, max-age=0, must-revalidate");

        header("Pragma: public");


        ?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title><?= exportEscape($title) ?></title>

    <style>

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #172b45;
            font-size: 11px;
        }

        h1 {
            text-align: center;
            color: #102c50;
            font-size: 20px;
            margin-bottom: 8px;
        }

        h2 {
            text-align: center;
            color: #247bb5;
            font-size: 15px;
            margin-bottom: 8px;
        }

        p {
            text-align: center;
            font-size: 10px;
            color: #64748b;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
        }

        th {
            background-color: #102c50;
            color: #ffffff;
            font-weight: bold;
            padding: 7px;
            border: 1px solid #cbd5e1;
            text-align: left;
        }

        td {
            padding: 6px;
            border: 1px solid #cbd5e1;
            vertical-align: top;
        }

        tr:nth-child(even) {
            background-color: #f3f6fb;
        }

        .employee-name {
            font-weight: bold;
            color: #20364c;
        }

        .report-footer {
            margin-top: 20px;
            text-align: right;
            color: #64748b;
            font-size: 9px;
        }

    </style>

</head>

<body>


    <h1>SAIL - SALEM STEEL PLANT</h1>

    <h2><?= exportEscape($title) ?></h2>

    <p>
        Generated on: <?= date("d M Y h:i A") ?>
    </p>


    <table>

        <thead>

            <tr>

                <?php foreach ($headers as $header): ?>

                    <th>
                        <?= exportEscape($header) ?>
                    </th>

                <?php endforeach; ?>

            </tr>

        </thead>


        <tbody>

            <?php foreach ($rows as $row): ?>

                <tr>

                    <?php foreach ($row as $index => $value): ?>

                        <td>

                            <?php if (
                                strtolower($displayColumns[$index] ?? "") === "employee_name"
                            ): ?>

                                <strong class="employee-name">
                                    <?= exportEscape($value) ?>
                                </strong>

                            <?php else: ?>

                                <?= exportEscape($value) ?>

                            <?php endif; ?>

                        </td>

                    <?php endforeach; ?>

                </tr>

            <?php endforeach; ?>


            <?php if (empty($rows)): ?>

                <tr>

                    <td colspan="<?= count($headers) ?>">

                        No matching vehicle requests found.

                    </td>

                </tr>

            <?php endif; ?>

        </tbody>

    </table>


    <div class="report-footer">

        Total Records: <?= number_format(count($rows)) ?>

        <br><br>

        SAIL - Salem Steel Plant |
        Vehicle Requisition Management System

    </div>


</body>

</html>

        <?php

        exit;
    }


} catch (Throwable $exception) {


    // ======================================================
    // ERROR LOGGING
    // ======================================================

    error_log(
        "SAIL Vehicle Request Export Error: " .
        $exception->getMessage()
    );


    // ======================================================
    // USER-FRIENDLY ERROR RESPONSE
    // ======================================================

    if (!headers_sent()) {

        http_response_code(500);

        header("Content-Type: text/plain; charset=UTF-8");
    }


    exit(
        "Unable to export vehicle requests. " .
        "Please check the database and try again."
    );
}

?>