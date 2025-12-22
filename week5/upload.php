<?php
include "header.php";
include "functions.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        upload_portfolio_file($_FILES['portfolio']);
        echo "<p>File uploaded successfully!</p>";
    } catch (Exception $e) {
        echo "<p>Error: " . $e->getMessage() . "</p>";
    }
}
?>

<h3>Upload Portfolio</h3>
<form method="post" enctype="multipart/form-data">
    <input type="file" name="portfolio" required>
    <button type="submit">Upload</button>
</form>

<?php include "footer.php"; ?>