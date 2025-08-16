<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body class="p-5">
    

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = mysqli_connect("localhost", "root", "", "jahirul islam");
    if (mysqli_connect_error()) {
        echo '<div class="alert alert-danger">Database connection failed: ' . mysqli_connect_error() . '</div>';
        exit();
    }

    if (!isset($_POST['name'], $_POST['email'], $_POST['Textarea'])) {
        echo '<div class="alert alert-warning">All fields are required!</div>';
    } else {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $Textarea = $_POST['Textarea'];


        $sql = "INSERT INTO sakib (name, email, Textarea) VALUES ('$name', '$email', '$Textarea')";
        $result = mysqli_query($conn, $sql);

        if (!$result) {
            echo '<div class="alert alert-danger">Error: ' . mysqli_error($conn) . '</div>';
        } else {
            echo '<div class="alert alert-success">Registration completed!</div>';
        }

        mysqli_close($conn);
    }
}
?>



</body>
</html>






