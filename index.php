<!DOCTYPE html>
<html>
<head>
    <title>Online Doctor Appointment</title>
</head>
<body>
    <h1>Book Your Appointment</h1>
    <form action="book.php" method="POST">
        <label>Patient Name:</label>
        <input type="text" name="patient_name" required><br><br>

        <label>Email:</label>
        <input type="email" name="patient_email" required><br><br>

        <label>Select Doctor:</label>
        <select name="doctor_id" required>
            <?php
            // Fetch doctors from DB
            $conn = mysqli_connect("localhost", "root", "", "medical_subscription");
            $result = mysqli_query($conn, "SELECT * FROM doctors");
            while($row = mysqli_fetch_assoc($result)){
                echo "<option value='{$row['id']}'>{$row['name']} - {$row['specialization']}</option>";
            }
            ?>
        </select><br><br>

        <label>Date:</label>
        <input type="date" name="appointment_date" required><br><br>

        <label>Time:</label>
        <input type="time" name="appointment_time" required><br><br>

        <label>Message:</label>
        <textarea name="message"></textarea><br><br>

        <button type="submit">Book Appointment</button>
    </form>
</body>
</html>