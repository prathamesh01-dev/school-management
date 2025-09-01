<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "schooldb";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT name, address, city, image FROM schools ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Schools List</title>
  <!-- Bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-4">
    <h2 class="text-center mb-4">Schools List</h2>
    <div class="row">
      <?php
      if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
          echo "<div class='col-md-4 col-sm-6 mb-4'>";
          echo "<div class='card shadow-sm h-100'>";
          echo "<img src='".$row['image']."' class='card-img-top' style='height:200px; object-fit:cover;' alt='School Image'>";
          echo "<div class='card-body'>";
          echo "<h5 class='card-title'>".$row['name']."</h5>";
          echo "<p class='card-text'><b>City:</b> ".$row['city']."</p>";
          echo "<p class='card-text'>".$row['address']."</p>";
          echo "</div></div></div>";
        }
      } else {
        echo "<p class='text-center'>No schools found.</p>";
      }
      $conn->close();
      ?>
    </div>
  </div>
</body>
</html>

