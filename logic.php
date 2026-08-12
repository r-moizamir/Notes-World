<?php
session_start();
include 'db.php';

$students_result = null;
$documents_result = null;
$feedbacks_result = null; 
$student_feedbacks = null;
$contact_data = null;
$about_data = null;
$error_msg = "";
$search_query = "";
$all_depts = null;
$all_sems = null;
$all_students_list = null;
$student_data = null; 

//  ADD STUDENT
if (isset($_POST['add_student'])) {
    $mis = $_POST['mis_id'];
    $name = $_POST['name'];
    $dept = $_POST['dept'];
    $sem = $_POST['sem'];
    $sec = $_POST['sec'];
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $conn->query("INSERT INTO students (mis_id, name, department, semester, section, email, password) VALUES ('$mis', '$name', '$dept', '$sem', '$sec', '$email', '$pass')");
    header("Location: admin.php"); exit();
}

// UPDATE STUDENT
if (isset($_POST['update_student'])) {
    $id = $_POST['edit_id'];
    $mis = $_POST['edit_mis'];
    $name = $_POST['edit_name'];
    $dept = $_POST['edit_dept'];
    $sem = $_POST['edit_sem'];
    $sec = $_POST['edit_sec'];
    $email = $_POST['edit_email'];
    $pass = $_POST['edit_password'];
    $conn->query("UPDATE students SET mis_id='$mis', name='$name', department='$dept', semester='$sem', section='$sec', email='$email', password='$pass' WHERE id='$id'");
    header("Location: admin.php"); exit();
}

// DELETE STUDENT
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM students WHERE id=$id");
    header("Location: admin.php"); exit();
}

// DELETE DOCUMENT
if (isset($_GET['delete_doc'])) {
    $doc_id = $_GET['delete_doc'];
    $res = $conn->query("SELECT file_path FROM documents WHERE id='$doc_id'");
    if($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        if(file_exists($row['file_path'])) { unlink($row['file_path']); }
    }
    $conn->query("DELETE FROM documents WHERE id='$doc_id'");
    header("Location: admin.php"); exit();
}

// UPDATE PROFILE
if (isset($_POST['update_admin_profile'])) {
    $new_mis = $_POST['admin_mis'];
    $new_name = $_POST['admin_name'];
    $new_email = $_POST['admin_email'];
    $new_pass = $_POST['admin_password'];
    $conn->query("UPDATE admins SET mis_id='$new_mis', name='$new_name', email='$new_email', password='$new_pass' WHERE id=1");
    $_SESSION['user'] = $new_email;
    header("Location: admin.php?success=profile_updated"); exit();
}

// UPLOAD FILE
if (isset($_POST['upload_doc'])) {
    $filename = basename($_FILES["file"]["name"]);
    $target_file = "uploads/" . $filename;
    $dept_arr = isset($_POST['target_dept']) ? $_POST['target_dept'] : [];
    $target_dept = empty($dept_arr) ? "All" : implode(", ", $dept_arr);
    $sem_arr = isset($_POST['target_sem']) ? $_POST['target_sem'] : [];
    $target_sem = empty($sem_arr) ? "All" : implode(", ", $sem_arr);
    $stu_arr = isset($_POST['target_student']) ? $_POST['target_student'] : [];
    $target_student = empty($stu_arr) ? "All" : implode(", ", $stu_arr);
    
    if (move_uploaded_file($_FILES["file"]["tmp_name"], $target_file)) {
        $conn->query("INSERT INTO documents (file_name, file_path, target_dept, target_sem, target_student) VALUES ('$filename', '$target_file', '$target_dept', '$target_sem', '$target_student')");
    }
    header("Location: admin.php"); exit();
}

// LOGIN
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $role = $_POST['role']; 
    if ($role == 'admin') {
        $result = $conn->query("SELECT * FROM admins WHERE email='$email' AND password='$pass'");
        if ($result->num_rows > 0) { $_SESSION['role'] = 'admin'; $_SESSION['user'] = $email; header("Location: admin.php"); exit(); } 
        else { $error_msg = "Invalid Admin Credentials!"; }
    } else {
        $result = $conn->query("SELECT * FROM students WHERE email='$email' AND password='$pass'");
        if ($result->num_rows > 0) { $_SESSION['user'] = $email; $_SESSION['role'] = 'student'; header("Location: student_dashboard.php"); exit(); } 
        else { $error_msg = "Invalid Student Email or Password!"; }
    }
}

// DATA FETCHING
if (basename($_SERVER['PHP_SELF']) == 'admin.php') {
    $students_result = $conn->query("SELECT * FROM students");
    $documents_result = $conn->query("SELECT * FROM documents ORDER BY upload_date DESC");
    $feedbacks_result = $conn->query("SELECT * FROM feedbacks ORDER BY submission_date DESC");
    $contact_res = $conn->query("SELECT * FROM contact_details WHERE id=1");
    $contact_data = ($contact_res->num_rows > 0) ? $contact_res->fetch_assoc() : ['name'=>'','phone'=>'','email'=>'','address'=>''];
    $about_res = $conn->query("SELECT * FROM about_us WHERE id=1");
    $about_data = ($about_res->num_rows > 0) ? $about_res->fetch_assoc() : ['description'=>''];
    $admin_data = $conn->query("SELECT * FROM admins WHERE id=1")->fetch_assoc();
    $all_depts = $conn->query("SELECT DISTINCT department FROM students ORDER BY department ASC");
    $all_sems = $conn->query("SELECT DISTINCT semester FROM students ORDER BY semester ASC");
    $all_students_list = $conn->query("SELECT email, name FROM students ORDER BY name ASC");
}

if (basename($_SERVER['PHP_SELF']) == 'student_dashboard.php') {
    $documents_result = $conn->query("SELECT * FROM documents");
    $contact_res = $conn->query("SELECT * FROM contact_details WHERE id=1");
    $contact_data = ($contact_res->num_rows > 0) ? $contact_res->fetch_assoc() : ['name'=>'','phone'=>'','email'=>'','address'=>''];
    $about_res = $conn->query("SELECT * FROM about_us WHERE id=1");
    $about_data = ($about_res->num_rows > 0) ? $about_res->fetch_assoc() : ['description'=>''];
    if(isset($_SESSION['user'])) {
        $email = $_SESSION['user'];
        $student_data = $conn->query("SELECT * FROM students WHERE email='$email'")->fetch_assoc();
        $student_feedbacks = $conn->query("SELECT * FROM feedbacks WHERE email='$email' ORDER BY submission_date DESC");
    }
}

// STUDENT PROFILE AAND FEEDBACK
if (isset($_POST['update_self_student'])) {
    $id = $_POST['stu_id']; $name = $_POST['stu_name']; $email = $_POST['stu_email']; $pass = $_POST['stu_password'];
    $conn->query("UPDATE students SET name='$name', email='$email', password='$pass' WHERE id='$id'");
    $_SESSION['user'] = $email; header("Location: student_dashboard.php?success=profile_updated"); exit();
}
if (isset($_POST['submit_feedback'])) {
    $mis = $_POST['f_mis']; $name = $_POST['f_name']; $email = $_POST['f_email']; $desc = $_POST['f_desc'];
    $conn->query("INSERT INTO feedbacks (mis_id, name, email, description) VALUES ('$mis', '$name', '$email', '$desc')");
    header("Location: student_dashboard.php?success=feedback_sent"); exit();
}
if (isset($_POST['update_feedback'])) {
    $f_id = $_POST['edit_f_id']; $f_desc = $_POST['edit_f_desc'];
    $conn->query("UPDATE feedbacks SET description='$f_desc' WHERE id='$f_id'");
    header("Location: student_dashboard.php?success=feedback_updated"); exit();
}
if (isset($_GET['delete_feedback'])) {
    $f_id = $_GET['delete_feedback'];
    $conn->query("DELETE FROM feedbacks WHERE id='$f_id'");
    header("Location: student_dashboard.php"); exit();
}

// CONTACT & ABOUT US
if (isset($_POST['save_contact'])) {
    $name=$_POST['c_name']; $phone=$_POST['c_phone']; $email=$_POST['c_email']; $addr=$_POST['c_addr'];
    $check = $conn->query("SELECT * FROM contact_details WHERE id=1");
    if($check->num_rows > 0) { $conn->query("UPDATE contact_details SET name='$name', phone='$phone', email='$email', address='$addr' WHERE id=1"); } 
    else { $conn->query("INSERT INTO contact_details (id, name, phone, email, address) VALUES (1, '$name', '$phone', '$email', '$addr')"); }
    header("Location: admin.php?success=contact_updated"); exit();
}
if (isset($_POST['save_about'])) {
    $desc = $_POST['about_desc'];
    $check = $conn->query("SELECT * FROM about_us WHERE id=1");
    if($check->num_rows > 0) { $conn->query("UPDATE about_us SET description='$desc' WHERE id=1"); } 
    else { $conn->query("INSERT INTO about_us (id, description) VALUES (1, '$desc')"); }
    header("Location: admin.php?success=about_updated"); exit();
}

// FORGOT PASSWORD
if (isset($_POST['send_otp'])) {
    $email = $_POST['reset_email'];
    $role = $_POST['reset_role'];     
    $table = ($role == 'admin') ? 'admins' : 'students';
    $check = $conn->query("SELECT * FROM $table WHERE email='$email'");
    if ($check->num_rows > 0) {
        $otp = rand(100000, 999999);
        $conn->query("DELETE FROM password_resets WHERE email='$email'");
        $conn->query("INSERT INTO password_resets (email, otp, role) VALUES ('$email', '$otp', '$role')");
        header("Location: index.php?reset_step=2&email=$email&role=$role&test_otp=$otp"); 
        exit();
    } else {
        $error_msg = "Email not found in $role database!";
    }
}
if (isset($_POST['verify_otp'])) {
    $email = $_POST['verify_email'];
    $role = $_POST['verify_role'];
    $entered_otp = $_POST['otp_code'];
    
    $check = $conn->query("SELECT * FROM password_resets WHERE email='$email' AND otp='$entered_otp' AND role='$role'");
    
    if ($check->num_rows > 0) {
        header("Location: index.php?reset_step=3&email=$email&role=$role&otp=$entered_otp"); exit();
    } else {
        $error_msg = "Invalid OTP! Please try again.";
        $prev_otp = isset($_GET['test_otp']) ? $_GET['test_otp'] : '';
        header("Location: index.php?reset_step=2&email=$email&role=$role&test_otp=$prev_otp&error=invalid_otp"); exit();
    }
}
if (isset($_POST['reset_password_final'])) {
    $email = $_POST['final_email'];
    $role = $_POST['final_role'];
    $otp = $_POST['final_otp']; 
    $new_pass = $_POST['new_password'];
    
    $check = $conn->query("SELECT * FROM password_resets WHERE email='$email' AND otp='$otp'");
    
    if ($check->num_rows > 0) {
        $table = ($role == 'admin') ? 'admins' : 'students';
        $conn->query("UPDATE $table SET password='$new_pass' WHERE email='$email'");
        $conn->query("DELETE FROM password_resets WHERE email='$email'");
        header("Location: index.php?success=password_reset"); exit();
    } else {
        $error_msg = "Session expired. Please start over.";
    }
}
?>