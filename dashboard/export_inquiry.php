<?php
// session_start();
require 'connection.php';

if (isset($_POST["dataExport"])) {

    // Filters
    $fcourse = isset($_POST['fcourse']) && $_POST['fcourse'] != "" ? 
        " AND c.applicant_course = " . intval($_POST['fcourse']) : "";
        $stream_filter = isset($_POST['fstream']) && $_POST['fstream'] != "" ? 
        " AND c.course_branch = " . intval($_POST['fstream']) : "";
    $year_filter = isset($_POST['year_filter']) && $_POST['year_filter'] != "" ? 
        " AND YEAR(c.create_date) = " . intval($_POST['year_filter']) : "";

    $month_filter = isset($_POST['month_filter']) && $_POST['month_filter'] != "" ? 
        " AND MONTH(c.create_date) = " . intval($_POST['month_filter']) : "";

    // SQL Query with Proper Joins
    $sqlQuery = "SELECT 
        (@row_number := @row_number + 1) AS `Serial_No`, 
        c.id, 
        c.create_date, 
        cc.name AS course_name, 
        c.applicant_name, 
        c.applicant_email_id, 
        c.applicant_phone_no, 
        con.name AS country_name, 
        cb.name AS branch_name, 
        CASE 
            WHEN c.applicant_state = 0 THEN 'no state' 
            ELSE cs.name 
        END AS applicant_state
    FROM 
        (SELECT @row_number := 0) AS init
        INNER JOIN cr_callback c ON 1=1
        INNER JOIN cr_country con ON c.applicant_country = con.id
        INNER JOIN cr_course cc ON c.applicant_course = cc.id
        INNER JOIN cr_branch cb ON c.course_branch = cb.id
        LEFT JOIN cr_state cs ON c.applicant_state = cs.id
    WHERE 
        1 = 1
        $fcourse
        $stream_filter
        $year_filter
        $month_filter;";

    // Execute Query
    $resultSet = $mysqli->query($sqlQuery);

    if (!$resultSet) {
        die("Database error: " . $mysqli->error);
    }

    // Fetch Data
    $developersData = [];
    while ($developer = $resultSet->fetch_assoc()) {
        $developersData[] = $developer;
    }

    // File Name
    $fileName = "cgu_inquiry_export_" . date('Ymd') . ".xls";

    // Headers for Excel File
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=\"$fileName\"");

    // Output Data
    $showColoumn = false;
    if (!empty($developersData)) {
        foreach ($developersData as $developerInfo) {
            if (!$showColoumn) {
                echo implode("\t", array_keys($developerInfo)) . "\n";
                $showColoumn = true;
            }
            echo implode("\t", array_values($developerInfo)) . "\n";
        }
    }

    exit;
}
?>
