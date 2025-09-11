<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1><u><b>Resgister as a doctor</b></u></h1>
    <form action="../MEDICAL-SUBSCRIPTION-MODEL/doctor-db.php" method="POST">
        Name: <input type="text" id="name" name="name">
        Specialization: <select name="specialization" id="specialization">
            <option disabled>Select an option</option>
            <option value="Cardiologist">Cardiologist</option>
            <option value="Orthologist">Orthologist</option>
            <option value="Neurologist">Neurologist</option>
            <option value="Darmatologist">Darmatologist</option>
            <option value="Gynocologist">Gynocologist</option>
            <option value="General physician">General physician</option>
        </select>
        <button>Submit</button>
    </form>
</body>
</html>