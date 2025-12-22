<?php
include "header.php";

if (file_exists("students.txt")) {
    $students = file("students.txt");

    foreach ($students as $student) {
        list($name, $email, $skills) = explode("|", $student);
        $skillsArray = explode(",", $skills);

        echo "<h4>$name</h4>";
        echo "Email: $email <br>";
        echo "Skills: ";
        print_r($skillsArray);
        echo "<hr>";
    }
} else {
    echo "<p>No students found.</p>";
}

include "footer.php";
?>