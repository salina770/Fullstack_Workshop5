<?php
require 'header.php';


if (!file_exists('students.txt')) {
echo '<p>No students found.</p>';
} else {
$lines = file('students.txt', FILE_IGNORE_NEW_LINES);


echo '<h2>Student List</h2>';
echo '<ul>';


foreach ($lines as $line) {
list($name, $email, $skills) = explode('|', $line);
$skillsArray = explode(',', $skills);


echo '<li>';
echo '<strong>Name:</strong> ' . $name . '<br>';
echo '<strong>Email:</strong> ' . $email . '<br>';
echo '<strong>Skills:</strong> ' . implode(', ', $skillsArray);
echo '</li><br>';
}


echo '</ul>';
}


require 'footer.php';
?>