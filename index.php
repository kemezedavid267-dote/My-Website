<!DOCTYPE html>
<html>
<head>
    <title>Random Site</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Welcome to Random Site!</h1>
    <p>This is a random page</p>
    <img src="dave.png">
    <h2>Random Quote:</h2>
    <p><?php echo getRandomQuote(); ?></p>

    <h2>Contact Me</h2>
    <form method="post">
        <label>Nme:</label><br>
        <input type="text" name="name" required><br>
        <p style="color:red"><?=$errors['name'] ?? '' ?></p>
        <label>Email:</label><br>
        <input type="email" nane="email" required><br>
        <p style="color:red"><?= $errors['email'] ?? '' ?></p>
        <label>Message:</label><br>
        <textarea name="message" required></textarea><br>
        <p style="color:red"><?=$errors['message'] ?? '' ?></p>
        <label>CAPTCHA: <?= $_SESSION['captcha'] ?></label><br>
        <img scr="captcha.php" alt="CAPTCHA"><br>
        <input type="text" name="captcha" required><br>
        <p style="color:red"><?=$errors['captcha'] ?? '' ?></p>
        <button type="submit" value="send">
    </form>
    <p style="color:green"><?= $success ?></p>
     <?php
    session_start();
    //generate CAPTCHA
    if (!isset($_SESSION['captcha'])) {
        $_SESSION['captcha'] = rand(1000, 9999);
    }
    $errors = [];
    $success = "";
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name= trim($_POST['name'] ?? '');
        $email= trim($_POST['email'] ?? '');
        $message= trim($_POST['message'] ?? '');
        $captcha= trim($_POST['captcha'] ?? '');
        //validation
        if (empty($name)) {
            $errors['namr'] = "Name is required";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "invalid email address";
        }
        if (empty($message)) {
            $errors['message'] ="Message is required";
        }
        if ($captcha !== $_SESSION['captcha']) {
            $errors['captcha'] = "Incorect CAPTCHA";
        }
        //send email if no errors
        if (empty($errors)) {
            $to = "youremail@example.com";
            $subject = "New Contact Message";
            $body = "Name: $name\nEmail: $email\n\nMessage";
            $headers = "Frok: $email\r\nReply-To:$email";
            if (mail($to, $subject, $body, $headers)) {
                $success = "Your message has been sent successfully!";
                unset($_SESSION['captcha']);
            } else {
                $errors['general'] = "Message failed to send.";
            }
        }
    }
    ?>
</body>
</html>
<?php
function getRandomQuote() {
    $quotes = [
        "The best is yet to come.",
        "Life is what happens when you're busy making other plans.",
        "Hakuna Matata!!",
        "Keep calm and carry on."
    ];
    return $quotes[array_rand($quotes)];
}
?>