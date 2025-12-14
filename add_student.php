<?php
require 'header.php';
require 'functions.php';


$message = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
try {
$name = formatName($_POST['name']);
$email = $_POST['email'];
$skills = cleanSkills($_POST['skills']);


if (!$name || !$email || empty($skills)) {
throw new Exception('All fields are required');
}


if (!validateEmail($email)) {
throw new Exception('Invalid email format');
}


saveStudent($name, $email, $skills);
$message = 'Student added successfully';


} catch (Exception $e) {
$message = 'Error: ' . $e->getMessage();
}
}
?>


<h2>Add Student</h2>
<p><?php echo $message; ?></p>


<form method="post">
Name: <input type="text" name="name" required><br><br>
Email: <input type="email" name="email" required><br><br>
Skills (comma-separated):<br>
<input type="text" name="skills" required><br><br>
<button type="submit">Save</button>
</form>


<?php require 'footer.php'; ?>