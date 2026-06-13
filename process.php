<?php
// Database connection details
$host = "localhost";
$dbname = "appointment";
$username = "root";
$password = "";

// Connect to the database
$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $doctor = $_POST['select'];
    $comment = $_POST['comment'];

    // Check for existing appointment
    $stmt = $conn->prepare("SELECT id FROM appointments WHERE email = ? AND date = ? AND time = ?");
    $stmt->bind_param("sss", $email, $date, $time);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        echo "An appointment already exists for this email, date, and time.";
    } else {
        // Insert the new record
        $stmt = $conn->prepare("INSERT INTO appointments (name, email, date, time, doctor, comment) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $name, $email, $date, $time, $doctor, $comment);
        
        if ($stmt->execute()) {
            header("Location: confirmation.php"); // Redirect to a confirmation page
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }
    }
    
    $stmt->close();
}

// Close the database connection
$conn->close();
?>
