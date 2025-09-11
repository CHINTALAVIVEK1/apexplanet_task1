<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Basic PHP Demo

// 1. Variables
$name = "Vivek";
$age = 21;

// 2. Conditional
if ($age >= 18) {
    $status = "You are an adult.";
} else {
    $status = "You are a minor.";
}

// 3. Array & Loop
$fruits = ["Apple", "Banana", "Mango"];

// 4. Function
function greet($person) {
    return "Hello, " . $person . "!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP Demo</title>
</head>
<body>
    <h1>PHP Demo Page</h1>

    <h2>Variables & Condition</h2>
    <p>Name: <?php echo $name; ?></p>
    <p>Age: <?php echo $age; ?></p>
    <p>Status: <?php echo $status; ?></p>

    <h2>Loop Example (Fruits)</h2>
    <ul>
        <?php foreach ($fruits as $fruit) { ?>
            <li><?php echo $fruit; ?></li>
        <?php } ?>
    </ul>

    <h2>Function Example</h2>
    <p><?php echo greet($name); ?></p>

    <h2>Form Example</h2>
    <form method="post">
        <label>Enter something: </label>
        <input type="text" name="inputText">
        <button type="submit">Submit</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $input = htmlspecialchars($_POST["inputText"]);
        echo "<p>You entered: $input</p>";
    }
    ?>
</body>
</html>
