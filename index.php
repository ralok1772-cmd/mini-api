<?php
$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $name = $_POST["name"];

        $url = "http://localhost/mini-api/api/greet.php?name=" . urlencode($name);

        $response = file_get_contents($url);

        if ($response === false) {
            throw new Exception("API Call Failed");
        }

        $data = json_decode($response, true);

        $result = htmlspecialchars($data["message"]);

    } catch (Exception $e) {
        $result = "Kuch galti ho gayi!";
    }
}
?>

<!-- ralok1772@gmail.com -->

<!DOCTYPE html>
<html>
<head>
    <title>Mini API Project</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="box">

<h1>Mini API Project</h1>

<form method="POST">

<input type="text" name="name" placeholder="Apna Naam Likho" required>

<br><br>

<button type="submit">Greeting Lo</button>

</form>

<h2><?php echo $result; ?></h2>

</div>

</body>
</html>