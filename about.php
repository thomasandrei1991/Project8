<?php
    include("header.php");
?>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>About</title>
    </head>
    <body>
        <h1>About Page</h1>
        <form action="about.php" method="post">
            <input type="submit" name="back" value="back">
        </form>
    </body>
</html>
<?php
    if(isset($_POST['back'])){
        header("Location: header.php");
        exit();
    }
?>