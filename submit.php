// C:\xampp\htdocs\bryce\submit.php

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Biodata Submitted</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background-color: #f4f4f4; }
        .result-box { background-color: white; padding: 20px; border: 1px solid #ccc; max-width: 500px; margin: 20px auto; }
        .label { font-weight: bold; display: inline-block; width: 150px; }
    </style>
</head>
<body>
    <div class="result-box">
        <?php
        // Check if the form was actually submitted
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            
            // Collect the data using the $_POST superglobal array
            // Keys MUST match the 'name' attributes in index.php!
            $name = htmlspecialchars($_POST['full_name']);
            $email = htmlspecialchars($_POST['email_address']);
            $address = htmlspecialchars($_POST['address']);
            
            // Display the results
            echo "<h1>Biodata Successfully Submitted!</h1>";
            echo "<p><span class='label'>Full Name:</span> $name</p>";
            echo "<p><span class='label'>Email:</span> $email</p>";
            echo "<p><span class='label'>Address:</span> $address</p>";

        } else {
            // Error handling for direct access
            echo "<h1>Error!</h1>";
            echo "<p>Please submit the form from the <a href='index.php'>Biodata Form</a> page.</p>";
        }
        ?>
    </div>
</body>
</html>