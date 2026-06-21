<?php

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

?>

<!DOCTYPE html>
<html>
<head>
<title>Message Received</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">



</head>

<body>

<div class="box">

<h2>Thank You, <?php echo $name; ?> 💖</h2>

<p>Your message has been submitted successfully.</p>

<a href="../index.html" class="btn btn-primary">
Go Back Home
</a>

</div>

</body>
</html>