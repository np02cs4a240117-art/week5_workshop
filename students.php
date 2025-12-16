<?php


require 'header.php';

$students = [];

if (file_exists('students.txt')) {
    $lines = file('students.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $parts = explode('|', $line, 3);
        if (count($parts) === 3) {
            $skills = explode(',', $parts[2]);
            $students[] = [
                'name' => trim($parts[0]),
                'email' => trim($parts[1]),
                'skills' => array_map('trim', $skills)
            ];
        }
    }
}
?>

<h1>View Students</h1>

<?php if (empty($students)): ?>
    <p>No students found.</p>
<?php else: ?>
    <?php foreach ($students as $student): ?>
        <h2><?= htmlspecialchars($student['name']) ?></h2>
        <p>Email: <?= htmlspecialchars($student['email']) ?></p>
        <p>Skills:
            <ul>
                <?php foreach ($student['skills'] as $skill): ?>
                    <li><?= htmlspecialchars($skill) ?></li>
                <?php endforeach; ?>
            </ul>
        </p>
        <hr>
    <?php endforeach; ?>
<?php endif; ?>

<a href="index.php">Back to Home</a>

<?php require 'footer.php'; ?>