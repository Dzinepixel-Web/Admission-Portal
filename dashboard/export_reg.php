<?php
// session_start();
require 'connection.php';

if (isset($_POST["dataExport"])) {

    // Filters
    $fcourse = isset($_POST['fcourse']) && $_POST['fcourse'] != "" ? 
        " AND c.course_id = " . intval($_POST['fcourse']) : "";
        $stream_filter = isset($_POST['fstream']) && $_POST['fstream'] != "" ? 
        " AND c.program_type = " . intval($_POST['fstream']) : "";
    $year_filter = isset($_POST['year_filter']) && $_POST['year_filter'] != "" ? 
        " AND YEAR(c.creation_date) = " . intval($_POST['year_filter']) : "";

    $month_filter = isset($_POST['month_filter']) && $_POST['month_filter'] != "" ? 
        " AND MONTH(c.creation_date) = " . intval($_POST['month_filter']) : "";

    // SQL Query with Proper Joins
    $sqlQuery = "SELECT 
    (@row_number := @row_number + 1) AS `Serial_No`,
    c.id,
    c.creation_date,
    cc.name AS course_name,
    cb.name AS branch_name,
    CONCAT(c.first_name, ' ', c.middle_name, ' ', c.last_name) AS applicant_name,
    c.email_address AS applicant_email_id,
    c.phone_number AS applicant_phone_no,
    c.select_gender,
    c.date_of_birth,
    c.aadhaar_no,
    c.select_religion,
    c.select_category,
    c.select_nationality,
    c.blood_group,
    c.father_name,
    c.father_profession,
    c.father_phone_no,
    c.father_mail_id,
    c.mother_name,
    c.mother_profession,
    c.mother_phone_no,
    c.mother_mail_id,
    c.per_address,
    c.per_city,
    c.per_district,
    c.per_state,
    c.per_postal_code
FROM 
    (SELECT @row_number := 0) AS init
    INNER JOIN student_admission_form c ON 1=1
    INNER JOIN cr_course cc ON c.course_id = cc.id
    INNER JOIN cr_branch cb ON c.program_type = cb.id
WHERE 
    1=1
    AND c.first_name != '' 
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
    $fileName = "cgu_registration_export_" . date('Ymd') . ".xls";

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
