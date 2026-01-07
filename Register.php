<?php
$done = "";

// Connect to database
$conn = new mysqli("localhost", "root", "", "registrationfm");
if ($conn->connect_error) {
    die("Connection error: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $birthdate = $_POST['birthdate'];
    $email = $_POST['email'];
    $contactnum = $_POST['contactnum'];

    $sql = "INSERT INTO registrationfm (firstname, lastname, birthdate, email, contactnum)
            VALUES ('$firstname', '$lastname', '$birthdate', '$email', '$contactnum')";

    if ($conn->query($sql) === TRUE) {
        $done = "Registration Successful!";
    } else {
        $done = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registration Result</title>
<link rel="stylesheet" href="style.css">
<style>
    body { font-family: Arial, sans-serif; padding: 20px; }
    .success { color: green; font-size: 18px; margin-bottom: 15px; }
    table { border-collapse: collapse; width: 100%; margin-top: 20px; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
    th { background-color: #f2f2f2; }
    button { padding: 5px 10px; margin-top: 10px; }
</style>
</head>
<body>

<div class="success"><?php echo $done; ?></div>

<h2>Registered Users</h2>
<table>
<tr>
    <th>ID</th>
    <th>First Name</th>
    <th>Last Name</th>
    <th>Birthdate</th>
    <th>Email</th>
    <th>Contact Number</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM registrationfm");
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['it']}</td>
                <td>{$row['firstname']}</td>
                <td>{$row['lastname']}</td>
                <td>{$row['birthdate']}</td>
                <td>{$row['email']}</td>
                <td>{$row['contactnum']}</td>
                </tr>";
    }
} else {
    echo "<tr><td colspan='6'>No users registered yet.</td></tr>";
}

$conn->close();
?>
</table>

<br>
<a href="index.html"><button>Go Back to Form</button></a>

</body>
</html>
