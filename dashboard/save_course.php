<?php
header('Content-Type: application/json');
require 'connection.php'; // mysqli connection

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => false, 'message' => 'Invalid request method']);
    exit;
}

$action = $_POST['action'] ?? '';

// ✅ ADD NEW COURSE
if ($action === 'add_course') {
    $name = htmlspecialchars($_POST['name'] ?? '');
    $session = htmlspecialchars($_POST['session'] ?? '');
    $amount = htmlspecialchars($_POST['amount'] ?? '');

    if ($name === '' || $session === '' || $amount === '') {
        echo json_encode(['status' => false, 'message' => 'All fields are required!']);
        exit;
    }

    if (!preg_match('/^[A-Za-z]+([. ]?[A-Za-z]+)*$/', $name)) {
        echo json_encode(['status' => false, 'message' => 'Invalid course name!']);
        exit;
    }

    if (!preg_match('/^(18|19|20)\d{2}-(18|19|20)\d{2}$/', $session)) {
        echo json_encode(['status' => false, 'message' => 'Invalid session format! Use YYYY-YYYY (e.g., 2024-2025).']);
        exit;
    }

    if (!preg_match('/^(?:\d{1,3}(?:,\d{2,3})*|\d+)$/', $amount)) {
        echo json_encode(['status' => false, 'message' => 'Invalid amount format! Example: 400000 or 4,00,000']);
        exit;
    }

    $checkStmt = $mysqli->prepare("SELECT id FROM cr_course WHERE name = ?");
    $checkStmt->bind_param("s", $name);
    $checkStmt->execute();
    $checkStmt->store_result();

    if ($checkStmt->num_rows > 0) {
        echo json_encode(['status' => false, 'message' => 'This course already exists!']);
        $checkStmt->close();
        exit;
    }
    $checkStmt->close();


    $stmt = $mysqli->prepare("INSERT INTO cr_course (name, session, amount) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $session, $amount);

    if ($stmt->execute()) {
        echo json_encode(['status' => true, 'message' => 'Course added successfully!']);
    } else {
        echo json_encode(['status' => false, 'message' => 'Insert failed: ' . $stmt->error]);
    }

    $stmt->close();
    exit;
}

// 🟡 UPDATE EXISTING COURSE
if ($action === 'update_course') {
    $id = $_POST['id'] ?? '';
    $name = htmlspecialchars(trim($_POST['name'] ?? ''));
    $session = htmlspecialchars(trim($_POST['session'] ?? ''));
    $amount = htmlspecialchars(trim($_POST['amount'] ?? ''));

    // 🛑 1. Required fields check
    if ($name === '' || $session === '' || $amount === '') {
        echo json_encode(['status' => false, 'message' => 'All fields are required!']);
        exit;
    }

    // 🧾 2. Course name validation (letters + one . or space)
    if (!preg_match('/^[A-Za-z]+([. ]?[A-Za-z]+)*$/', $name)) {
        echo json_encode(['status' => false, 'message' => 'Invalid course name format!']);
        exit;
    }

    if (!preg_match('/^(18|19|20)\d{2}-(18|19|20)\d{2}$/', $session)) {
        echo json_encode(['status' => false, 'message' => 'Invalid session format! Use YYYY-YYYY (e.g., 2024-2025).']);
        exit;
    }

    // 💰 3. Amount validation (allow comma-separated format like 4,00,000)
    if (!preg_match('/^(?:\d{1,3}(?:,\d{2,3})*|\d+)$/', $amount)) {
        echo json_encode(['status' => false, 'message' => 'Invalid amount format! Example: 400000 or 4,00,000']);
        exit;
    }

    // 🔍 4. Check for duplicate course name (excluding the current record)
    $checkStmt = $mysqli->prepare("SELECT id FROM cr_course WHERE name = ? AND id != ?");
    $checkStmt->bind_param("si", $name, $id);
    $checkStmt->execute();
    $checkStmt->store_result();

    if ($checkStmt->num_rows > 0) {
        echo json_encode(['status' => false, 'message' => 'This course name already exists!']);
        $checkStmt->close();
        exit;
    }
    $checkStmt->close();

    // ✏️ 5. Update record
    $stmt = $mysqli->prepare("UPDATE cr_course SET name=?, session=?, amount=? WHERE id=?");
    $stmt->bind_param("sssi", $name, $session, $amount, $id);

    if ($stmt->execute()) {
        echo json_encode(['status' => true, 'message' => 'Course updated successfully!']);
    } else {
        echo json_encode(['status' => false, 'message' => 'Update failed: ' . $stmt->error]);
    }

    $stmt->close();
    exit;
}


// ✅ ADD NEW BRANCH
if ($action === 'add_branch') {
    $course_id = htmlspecialchars($_POST['course_id'] ?? '');
    $branch_name = htmlspecialchars($_POST['branch_name'] ?? '');
    $duration = htmlspecialchars($_POST['duration'] ?? '');

    if ($branch_name === '' || $duration === '') {
        echo json_encode(['status' => false, 'message' => 'All fields are required!']);
        exit;
    }

    if($duration <= 0) {
        echo json_encode(['status'=> false, 'message'=> 'Course Branch Duration must be greater than 0.']);
        exit;
    }

    // $selectCourseId = $mysqli->prepare("SELECT id FROM cr_course WHERE name = ?");
    // $selectCourseId -> bind_param("s", $course_name);
    // $selectCourseId->execute();
    // $rowCourseId = $selectCourseId->get_result() -> fetch_assoc();
    // $course_id = $rowCourseId["id"];

    $checkStmt = $mysqli->prepare("SELECT id FROM cr_branch WHERE name = ? AND course_id = ?");
    $checkStmt->bind_param("si", $branch_name, $course_id);
    $checkStmt->execute();
    $checkStmt->store_result();

    if ($checkStmt->num_rows > 0) {
        echo json_encode(['status' => false, 'message' => 'This branch name already exists!']);
        $checkStmt->close();
        exit;
    }
    $checkStmt->close();


    $stmt = $mysqli->prepare("INSERT INTO cr_branch(course_id, name, duration) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $course_id, $branch_name, $duration);

    if ($stmt->execute()) {
        echo json_encode(['status' => true, 'message' => 'Branch added successfully!']);
    } else {
        echo json_encode(['status' => false, 'message' => 'Insert failed: ' . $stmt->error]);
    }

    $stmt->close();
    exit;
}

// 🟡 UPDATE EXISTING BRANCH
if ($action === 'update_branch') {
    $edit_branch_id = $_POST['edit_branch_id'] ?? '';
    $course_name = htmlspecialchars(trim($_POST['course_name'] ?? ''));
    $branch_name = htmlspecialchars(trim($_POST['branch_name'] ?? ''));
    $duration = htmlspecialchars(trim($_POST['duration'] ?? ''));

    // 🛑 1. Required fields check
    if ($course_name === '' || $branch_name === '' || $duration === '') {
        echo json_encode(['status' => false, 'message' => 'All fields are required!']);
        exit;
    }

    if($duration <= 0) {
        echo json_encode(['status'=> false, 'message'=> 'Course Branch Duration must be greater than 0.']);
        exit;
    }

    $selectCourseId = $mysqli->prepare("SELECT id FROM cr_course WHERE name = ?");
    $selectCourseId -> bind_param("s", $course_name);
    $selectCourseId->execute();
    $rowCourseId = $selectCourseId->get_result() -> fetch_assoc();
    $course_id = $rowCourseId["id"];

    // 🔍 4. Check for duplicate branch name (excluding the current record)
    $checkStmt = $mysqli->prepare("SELECT id FROM cr_branch WHERE name = ? AND course_id = ? AND id != ?");
    $checkStmt->bind_param("sii", $branch_name, $course, $edit_branch_id);
    $checkStmt->execute();
    $checkStmt->store_result();

    if ($checkStmt->num_rows > 0) {
        echo json_encode(['status' => false, 'message' => 'This branch name already exists!']);
        $checkStmt->close();
        exit;
    }
    $checkStmt->close();

    // ✏️ 5. Update record
    $stmt = $mysqli->prepare("UPDATE cr_branch SET name=?, duration=? WHERE id=?");
    $stmt->bind_param("sii", $branch_name, $duration, $edit_branch_id);

    if ($stmt->execute()) {
        echo json_encode(['status' => true, 'message' => 'Branch updated successfully!']);
    } else {
        echo json_encode(['status' => false, 'message' => 'Update failed: ' . $stmt->error]);
    }

    $stmt->close();
    exit;
}

echo json_encode(['status' => false, 'message' => 'Invalid action!']);
exit;
