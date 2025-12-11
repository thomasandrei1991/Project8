<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <header>
        <h1>Hello Boss</h1>
        <form action="header.php" method="post">
            <input type="submit" name="home" value="Home">
            <input type="submit" name="about" value="About">
            <input type="submit" name="contact" value="Contact">
        </form>
        <hr>
    </header>
</body>
</html>
<?php
    if(isset($_POST['home'])){
        header("Location: home.php");
    }
    else if(isset($_POST['about'])){
        header('Location: about.php');
    }
    else if(isset($_POST['contact'])){
        header('Location: contact.php');
    }
?>