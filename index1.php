<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Sample 1</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                margin: 20px;
                display: flex;
                justify-content: center;
                margin-top: 100px;
               
            }
            label {
                font-weight: bold;
            }
            input, select {
                margin-bottom: 10px;
                padding: 5px;
                width: 200px;
                border-radius: 8px;
                border: color(srgb red green blue);
            }
        </style>
    </head>
    <body>
        <form action="index1.php" method="post">
            <label for="name">Name</label><br>
            <input type="text" name="name"> <br>
            <label for="age">Age</label><br>
            <input type="number" name="age" maxlength="100"><br>
            <label for="birthday">Birthday</label><br>
            <input type="date" name="birthday"><br>
            <label for="gender">Sex</label><br>
            <select name="gender" id="gender"><br>
                <option value="male">Male</option>
                <option value="female">Female</option>  
            </select><br><br>
            <input type="submit" name="submit" value="Submit">
        </form>
         <?php displayData(); ?>
         <?php favorriteFoods(); ?>

    </body>
</html>
<?php
    function displayData(){
        if(isset($_POST["submit"])){
            $name = $_POST['name'];
            $age = $_POST['age'];
            $birthday = $_POST['birthday'];
            $gender = $_POST['gender'];

            echo "Name: " . $name . "<br>";
            echo "Age: ". $age ."<br>";
            echo "Birthday: ". $birthday ."<br>";
            echo "Sex: ". $gender ."<br>";

            if($age == 18){
                echo "You are just an adult!<br>";
            } elseif($age < 18){
                echo "You are still a minor!<br>";
            } else{
                echo "You are an adult!<br>";
            }
            
        }
    }

    function favorriteFoods(){
        $foods = array("Pizza", "Burger", "Pasta", "Sushi", "Salad");
        echo "My favorite foods are: <br>";
        foreach($foods as $food){
            echo "- " . $food . "<br>";
        }
    }
?>
