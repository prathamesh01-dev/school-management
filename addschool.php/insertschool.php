<?php
// Database connection
$servername = "localhost";
$username = "root"; // default user in XAMPP
$password = "";     // default password blank hota hai
$dbname = "schooldb";

$conn = new mysqli($servername, $username, $password, $dbname);

// Connection check
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Form data fetch karna
$name     = $_POST['name'];
$address  = $_POST['address'];
$city     = $_POST['city'];
$state    = $_POST['state'];
$contact  = $_POST['contact'];
$email_id = $_POST['email_id'];

// Image upload handling
$target_dir = "schoolImages/";
if (!is_dir($target_dir)) {
  mkdir($target_dir, 0777, true); // agar folder exist nahi karta to create karo
}
$image_name = time() . "_" . basename($_FILES["image"]["name"]);
$target_file = $target_dir . $image_name;

if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
    // Data insert query
    $sql = "INSERT INTO schools (name, address, city, state, contact, email_id, image) 
            VALUES ('$name', '$address', '$city', '$state', '$contact', '$email_id', '$target_file')";

    if ($conn->query($sql) === TRUE) {
        echo "<h3>New school added successfully!</h3>";
        echo "<a href='showSchools.php'>View All Schools</a>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
} else {
    echo "Error uploading image.";
}

$conn->close();
?>
