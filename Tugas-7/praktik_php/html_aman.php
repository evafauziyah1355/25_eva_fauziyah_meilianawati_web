<!DOCTYPE html>
<html>
<head>
    <title>HTML Injection Aman</title>
</head>
<body>
    <h2>HTML Injection Aman</h2>

    <form method="post" action="">
        <label>Input:</label>
        <input type="text" name="input" required>
        <br><br>

        <label>Email:</label>
<input type="text" name="email" required>
        <br><br>

        <input type="submit" value="Submit">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $input = $_POST['input'];
        $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');

        echo "Hasil input: " . $input . "<br>";

        // Memeriksa apakah input adalah email yang valid
       $email = $_POST['email'];
if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Email valid: " . htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
} else {
    echo "Email tidak valid.";
}
    }
    ?>

</body>
</html>
