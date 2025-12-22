<?php
include "header.php";
include "functions.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $name = format_name($_POST['name']);
        $email = $_POST['email'];
        $skills = clean_skills($_POST['skills']);

        if (!$name || !validate_email($email) || empty($skills)) {
            throw new Exception("Invalid input");
        }

        save_student($name, $email, $skills);
        echo "<p>Student saved successfully!</p>";

    } catch (Exception $e) {
        echo "<p>Error: " . $e->getMessage() . "</p>";
    }
}
?>

<h3>Add Student</h3>
<form method="post">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Skills (comma-separated): <input type="text" name="skills" required><br><br>
    <button type="submit">Save</button>
</form>

<?php include "footer.php"; ?>