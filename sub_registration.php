<?php
// 1. Error Reporting Enable
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Step 1: PHP script started...<br>";

// 2. Database Configuration File को शामिल करना (पासवर्ड अब यहाँ से हाइड हो गया)
require_once 'db_config.php';

echo "Step 2: Database Connected successfully...<br>";

// 3. Data Collection
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // register.html ke exact name attributes se match kiya gaya hai
    $name = $_POST['fullname']; 
    $blood_group = $_POST['blood_group'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $city = $_POST['city'];
    $age = $_POST['age'];
    $dob = $_POST['dob'];
    $weight = $_POST['weight'];
    $hemoglobin = $_POST['hb']; 
    $last_donation = !empty($_POST['last_donation']) ? $_POST['last_donation'] : NULL;

    echo "Step 3: Data received from form: $name, $email...<br>";

    // 4. SQL Preparation (Ek single string me query set ki hai)
    $sql = "INSERT INTO donors (name, blood_group, email, phone, city, age, dob, weight, hemoglobin, last_donation) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        // Data types sequence: s = string, i = integer, d = double
        mysqli_stmt_bind_param($stmt, "sssssisdds", $name, $blood_group, $email, $mobile, $city, $age, $dob, $weight, $hemoglobin, $last_donation);
        
        if (mysqli_stmt_execute($stmt)) {
            echo "Step 4: Data inserted successfully!<br>";
            echo "<script>alert('Registration Successful!'); window.location.href='index.html';</script>";
        } else {
            echo "Step 4 Failed: " . mysqli_stmt_error($stmt);
        }
    } else {
        echo "Step 4 SQL Prepare Failed: " . mysqli_error($conn);
    }
} else {
    echo "Error: Please submit the form from the register page.";
}
?>