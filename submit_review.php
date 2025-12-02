<?php

$host = "localhost"; 
$username = "root";  
$password = "";      
$database = "van_go"; 

// Create a connection
$conn = new mysqli($host, $username, $password, $database);

// Check the connection para sa database 
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $message = $conn->real_escape_string($_POST['message']);
    $rating = (int) $_POST['rating'];

    // Handle file upload and store image as BLOB
    $imageData = null;
    if (isset($_FILES['image-upload']) && isset($_FILES['image-upload']['tmp_name'][0]) && is_uploaded_file($_FILES['image-upload']['tmp_name'][0])) {
        $imageTmpPath = $_FILES['image-upload']['tmp_name'][0];
        $imageData = file_get_contents($imageTmpPath);
    }

    // Prepare and execute the SQL statement with image as BLOB
    $stmt = $conn->prepare("INSERT INTO reviews (name, message, rating, image) VALUES (?, ?, ?, ?)");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    $null = null;
    $stmt->bind_param("ssib", $name, $message, $rating, $null);
    if ($imageData !== null) {
        $stmt->send_long_data(3, $imageData);
    }
    $result = $stmt->execute();

    if ($result) {
        echo "
        <div style='text-align: center; font-size: 18px; margin-top: 20px;'>
            <p> Thank you For the Feedback !! </p>
            <p> hope to see you again !!! </P>
        </div>
        <script type='text/javascript'>
            setTimeout(function() {
                window.location.href = 'index.php';
            }, 2000); // 2000 milliseconds = 2 seconds
        </script>";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}

// Close the connection
$conn->close();
?>
