<?php
    class Students{
        public function studentDetails($name, $age, $course){
            echo "Name : $name <br>";
            echo "Age : $age <br>";
            echo "Course : $course <br>";
        }
    }

    $dispplay = new Students();
    $dispplay->studentDetails("George","34","BSIT");
?>