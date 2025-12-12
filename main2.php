<?php
class Employee {
    private $name;
    private $age;
    private $position;

    public function __construct($name, $age, $position) {
        $this->name = $name;
        $this->age = $age;
        $this->position = $position;
    }

    public function displayInfo() {
        echo "Name: " . $this->name . "<br>";
        echo "Age: " . $this->age . "<br>";
        echo "Position: " . $this->position . "<br>";
    }
}
?>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
        <h2>
            <?php
                $employee = new Employee("Alice", 30, "Manager");
                $employee->displayInfo();
             ?>
        </h2>
    </body> 
</html>
