<?php
session_start();
include('smtp/PHPMailerAutoload.php');
// $mail = new PHPMailer();
require 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action_type'] == 'insert_booking_form') {

    $name = isset($_POST["name"]) ? $_POST["name"] : "";
    $dob = isset($_POST["dob"]) ? $_POST["dob"] : "";
    $gender = isset($_POST["gender"]) ? $_POST["gender"] : "";
    $category = isset($_POST["category"]) ? $_POST["category"] : "";
    $phone = isset($_POST["phone"]) ? $_POST["phone"] : "";
    $address = isset($_POST["address"]) ? $_POST["address"] : "";
    $course_program = isset($_POST["course_program"]) ? $_POST["course_program"] : "";
    $stream = isset($_POST["stream"]) ? $_POST["stream"] : "";
    $accomodation = isset($_POST["accomodation"]) ? $_POST["accomodation"] : "";
    $highest_qualification = isset($_POST["highest_qualification"]) ? $_POST["highest_qualification"] : "";
    $grade = isset($_POST["grade"]) ? $_POST["grade"] : "";




    $sql1 = "INSERT INTO nme_admission_form(name,dob,gender,category,phone,address,course_program,stream,accomodation,highest_qualification,grade) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    if($stmt1 = mysqli_prepare($mysqli, $sql1)){
        mysqli_stmt_bind_param($stmt1, "sssssssssss", $name,$dob,$gender,$category,$phone,$address,$course_program,$stream,$accomodation,$highest_qualification,$grade);

        if ($stmt1->execute()) {
            // try{
                // $mail->isSMTP();
				// 		$mail->Host = "smtp.gmail.com";
				// 		$mail->Port = '587';
				// 		$mail->SMTPSecure = "tls";
				// 		$mail->SMTPAuth = true;
				// 		$mail->isHTML(true);

                // $mail->Username = "soumya@dzinepixel.com";
                // $mail->Password = "soumya@1234#";

                // $mail->setFrom("soumya@dzinepixel.com", 'CGU');
                // $mail->addAddress('soumya@dzinepixel.com', $name);
                
                // $mail->Subject = 'Confirmation of Admission Form';
                // $mail->Body    = 'Dear <strong> '  . $name .'</strong>,<br>Your admission form has successfully registered. We have received your form.<br><br>
                // <span><b>Best Regrads,</b></span><br>
                // <span>CGU Collage</span>';

               
                    // $adminMail = new PHPMailer();
                    // $adminMail->isSMTP();
                    // $adminMail->Host = "smtp.gmail.com";
                    // $adminMail->Port = '587';
                    // $adminMail->SMTPSecure = "tls";
                    // $adminMail->SMTPAuth = true;
                    // $adminMail->isHTML(true);
        
                    // $adminMail->Username = "soumya@dzinepixel.com"; // Change this to your admin email
                    // $adminMail->Password = "soumya@1234#"; // Change this to your admin email password
        
                    // $adminMail->setFrom("soumya@dzinepixel.com", 'CGU');
                    // $adminMail->addAddress("soumya@dzinepixel.com", "CGU"); // Change this to your admin's email address
        
                    // $adminMail->Subject = 'New admission form Alert ';
                    // $adminMail->Body    = 'We have received a new  <strong>Admission Form</strong> application';
                    // $adminMail->SMTPOptions = array("ssl" => array(
                    //     "verify_peer" => false,
                    //     "verify_peer_name" => false,
                    //     "allow_self_signed" => false,
                    //   ));                    

            // if ($adminMail->send()){
                echo json_encode(array('success' => true, 'message' => 'Registration Successfully.'));
            // } 
      
            // }catch (Exception $e){
            //     echo json_encode(array('success' => false, 'message' => 'Registration Failed.'));
            // }
            
            // $stmt1->close();
            // print_r($stmt);
        } else {
            echo json_encode(array('success' => false, 'message' => 'Registration Failed.'));
        }
    }
}