<?php
// session_start();
require 'connection.php';

if (isset($_POST["dataExport"])) {
    $fcourse = isset($_POST['fcourse']) && $_POST['fcourse'] != "" ? 
        " AND p.id =" . intval($_POST['fcourse']) : "";

    $year_filter = isset($_POST['year_filter']) && $_POST['year_filter'] != "" ? 
        " AND p.id =" . intval($_POST['year_filter']) : "";

    $month_filter = isset($_POST['month_filter']) && $_POST['month_filter'] != "" ? 
        " AND p.id =" . intval($_POST['month_filter']) : "";

    $sqlQuery = "SELECT 
        (@row_number := @row_number + 1) AS `Serial No`, 
        r.name AS Applicant, 
        r.gender AS Gender, 
        r.category AS Category, 
        r.phone AS Phone, 
        r.address AS `Address`, 
        r.stream AS `Stream`, 
        r.accomodation AS `Accomodation`, 
        r.highest_qualification AS `Qualification`, 
        r.grade AS `Grade`, 
        r.creation_date AS `Creation Date` 
    FROM 
        (SELECT @row_number := 0) AS init, nme_admission_form r 
    WHERE 
        1=1 $fcourse $year_filter $month_filter;";

    $resultSet = $mysqli->query($sqlQuery);
    if (!$resultSet) {
        die("Database error: " . $mysqli->error);
    }

    $developersData = [];
    while ($developer = $resultSet->fetch_assoc()) {
        $developersData[] = $developer;
    }

    $fileName = "ojaprogramme_export_" . date('Ymd') . ".xls";

    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=\"$fileName\"");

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
