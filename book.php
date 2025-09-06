<?php
$conn = mysqli_connect("localhost", "root", "", "medical_subscription");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$patient_name = $_POST['patient_name'];
$patient_email = $_POST['patient_email'];
$doctor_id = $_POST['doctor_id'];
$appointment_date = $_POST['appointment_date'];
$appointment_time = $_POST['appointment_time'];
$message = $_POST['message'];

$sql = "INSERT INTO appointments (patient_name, patient_email, doctor_id, appointment_date, appointment_time, message)
        VALUES ('$patient_name', '$patient_email', '$doctor_id', '$appointment_date', '$appointment_time', '$message')";

if (mysqli_query($conn, $sql)) {
    echo "Appointment booked successfully!";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>