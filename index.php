<?php
$file = "userdata.txt";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];

    $data = "Name: $name | Email: $email" . PHP_EOL;

    $fp = fopen($file, "a");
    fwrite($fp, $data);
    fclose($fp);

    header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
    exit;
}

if (isset($_GET['success'])) {
    $message = "&#9989; Data saved successfully in text file!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Save Form Data to Text File</title>
    <style>
        * {
            font-family: cursive;
        }
        body {
            font-family: Arial, sans-serif;
            background: #fff5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .form-box {
            background: #c62828;
            color: white;
            padding: 20px;
            border-radius: 10px;
            width: 350px;
        }
        input {
            width: 95%;
            padding: 8px;
            margin: 8px 0;
            border-radius: 5px;
            border: none;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #19ffff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }
        .msg {
            margin-top: 10px;
            font-weight: bold;
            background: #fff;
            color: #000;
            padding: 5px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
<div class="form-box">
    <h2>&#9997; Save Data Form</h2>
    <form method="post" action="">
        <input type="text" name="name" placeholder="Enter Name" required><br>
        <input type="email" name="email" placeholder="Enter Email" required><br>
        <button type="submit">Submit</button>
    </form>

    <?php if (!empty($message)) echo "<p class='msg'>$message</p>"; ?>
</div>
</body>
</html>
