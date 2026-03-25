<?php
include('../config/db.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $applicant_name = mysqli_real_escape_string($conn, $_POST['applicant_name']);
    $age = mysqli_real_escape_string($conn, $_POST['age']);
    $applicant_aadhar = mysqli_real_escape_string($conn, $_POST['applicant_aadhar']);
    $applicant_mobile = mysqli_real_escape_string($conn, $_POST['applicant_mobile']);
    $village = mysqli_real_escape_string($conn, $_POST['village']);
    $taluka = mysqli_real_escape_string($conn, $_POST['taluka']);
    $district = mysqli_real_escape_string($conn, $_POST['district']);
    $customer_number = mysqli_real_escape_string($conn, $_POST['customer_number']);
    $sv_number = mysqli_real_escape_string($conn, $_POST['sv_number']);
    $deceased_applicant_name = mysqli_real_escape_string($conn, $_POST['deceased_applicant_name']);
    $deceased_applicant_aadhar = mysqli_real_escape_string($conn, $_POST['deceased_applicant_aadhar']);
    $date_of_death = mysqli_real_escape_string($conn, $_POST['date_of_death']);
    $relation = mysqli_real_escape_string($conn, $_POST['relation']);

    $sql = "INSERT INTO gas_transfer 
    (applicant_name, age, applicant_aadhar, applicant_mobile, village, taluka, district, customer_number, sv_number, deceased_applicant_name, deceased_applicant_aadhar, date_of_death, relation)
    VALUES
    ('$applicant_name','$age','$applicant_aadhar','$applicant_mobile','$village','$taluka','$district','$customer_number','$sv_number','$deceased_applicant_name','$deceased_applicant_aadhar','$date_of_death','$relation')";

    if (mysqli_query($conn, $sql)) {
        header("Location: list.php?msg=added");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>