<?php
require 'header.php';
require 'functions.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['portfolio'])) {
    try {
        $savedName = uploadPortfolioFile($_FILES['portfolio']);
        $message = 'File uploaded successfully: ' . htmlspecialchars($savedName);
    } catch (Exception $e) {
        $message = 'Error: ' . $e->getMessage();
    }
}
?>

<h1>Upload Portfolio File</h1>
<p style="color: <?= strpos($message ?? '', 'Error') === 0 ? 'red' : 'green' ?>"><?= htmlspecialchars($message ?? '') ?></p>

<form method="post" enctype="multipart/form-data">
    <label>Select file (PDF, JPG, PNG - max 2MB): <input type="file" name="portfolio" required accept=".pdf,.jpg,.jpeg,.png"></label><br><br>
    <button type="submit">Upload</button>
</form>

<a href="index.php">Back to Home</a>

<?php require 'footer.php'; ?>