<?php
date_default_timezone_set('UTC');
$time = date('Y-m-d H:i:s');

$studentName = "Thi Minh Ha Nguyen";
$studentId = "104348212";
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>PHP App on Azure</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #0078d7; }
        p { font-size: 1.1em; }
        .time { color: green; }
    </style>
</head>
<body>
    <h1>Hello from PHP on Azure!</h1>
    <p>Student: <strong><?php echo $studentName; ?></strong> — ID: <strong><?php echo $studentId; ?></strong></p>
    <p>Current UTC time: <span class="time"><?php echo $time; ?></span></p>

    <h2>Quick Calculator</h2>
    <form method="post">
        <label>Enter a number: <input type="number" name="num"></label>
        <input type="submit" value="Square it!">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["num"])) {
        $num = (int) $_POST["num"];
        echo "<p>The square of $num is " . ($num * $num) . "</p>";
    }
    ?>
</body>
</html>

