<?php
    function format_name($name){
        return ucwords(trim($name)); //ucwords to convert every first letter of the word to uppercase and trim to trim out blank spaces at the starting and end o the name
    }

    function validate_email($email){
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    function clean_skills($string) {
        $skills = explode(",", $string);   // convert string → array
        return array_map('trim', $skills); // clean each value
    }

    function save_student($name, $email, $skills_array){
        $line = $name . "|" . $email . "|" . implode(",", $skills_array) . PHP_EOL;
        file_put_contents("students.txt", $line, FILE_APPEND);
    }

    function upload_portfolio_file($file) {
    $allowedTypes = ['application/pdf', 'image/jpeg', 'image/png'];
    $maxSize = 2 * 1024 * 1024;

    if ($file['size'] > $maxSize) {
        throw new Exception("File too large (Max 2MB)");
    }

    if (!in_array($file['type'], $allowedTypes)) {
        throw new Exception("Invalid file type");
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $newName = "portfolio_" . time() . "." . $ext;

    if (!is_dir("uploads")) {
        throw new Exception("Upload directory not found");
    }

    move_uploaded_file($file['tmp_name'], "uploads/" . $newName);
}
?>