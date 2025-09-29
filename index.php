// C:\xampp\htdocs\bryce\index.php

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Biodata Form</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input[type="text"], input[type="email"], textarea { width: 300px; padding: 8px; margin-top: 5px; border: 1px solid #ccc; }
        button { padding: 10px 15px; background-color: #007bff; color: white; border: none; cursor: pointer; margin-top: 15px; }
    </style>
</head>
<body>
    <h1>Personal Biodata Entry</h1>
    
    <form action="submit.php" method="post">
        
        <label for="name">Full Name:</label>
        <input type="text" id="name" name="full_name" required> 
        <label for="email">Email Address:</label>
        <input type="email" id="email" name="email_address" required>

        <label for="address">Address:</label>
        <textarea id="address" name="address" rows="4"></textarea>

        <br>
        <button type="submit">Submit Biodata</button>
    </form>
</body>
</html>