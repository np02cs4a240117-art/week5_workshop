<?php
require 'header.php';
require 'functions.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $skillsStr = $_POST['skills'] ?? '';

        if (empty($name) || empty($email) || empty($skillsStr)) {
            throw new Exception('All fields are required.');
        }

        $formattedName = formatName($name);

        if (!validateEmail($email)) {
            throw new Exception('Invalid email address.');
        }

        $skillsArray = cleanSkills($skillsStr);

        if (empty($skillsArray)) {
            throw new Exception('At least one skill is required.');
        }

        if (saveStudent($formattedName, $email, $skillsArray) === false) {
            throw new Exception('Failed to save student data.');
        }

        $message = 'Student added successfully!';
    } catch (Exception $e) {
        $message = 'Error: ' . $e->getMessage();
    }
}
?>

<h1>Add Student Info</h1>
<p style="color: <?= strpos($message, 'Error') === 0 ? 'red' : 'green' ?>"><?= htmlspecialchars($message) ?></p>

<form method="post">
    <label>Name: <input type="text" name="name" required></label><br><br>
    <label>Email: <input type="email" name="email" required></label><br><br>
    <label>Skills (comma-separated): <input type="text" name="skills" required></label><br><br>
    <button type="submit">Add Student</button>
</form>

<a href="index.php">Back to Home</a>

<?php require 'footer.php'; ?>