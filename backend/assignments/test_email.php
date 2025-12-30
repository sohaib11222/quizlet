<?php
// Test email sending
require_once '../database/conn.php';
require_once '../sessions/session.php';
require_once '../helpers/mail_helper.php';

session_start();

if (!isLoggedIn()) {
    die('Please login first');
}

// Test sending email to current user
$user_id = getUserId();
$user_query = "SELECT email, username FROM users WHERE id = $user_id";
$user_result = mysqli_query($conn, $user_query);
$user = mysqli_fetch_assoc($user_result);

if (!$user || empty($user['email'])) {
    die('No email address found for your account');
}

echo "<h2>Testing Email Sending</h2>";
echo "<p>Sending test email to: " . htmlspecialchars($user['email']) . "</p>";

$result = sendEmail(
    $user['email'],
    'Test Email from Quizyall',
    '<h1>Test Email</h1><p>If you receive this email, the email system is working correctly!</p>',
    true
);

echo "<pre>";
if ($result['success']) {
    echo "SUCCESS: " . $result['message'] . "\n";
} else {
    echo "FAILED: " . $result['message'] . "\n";
}
echo "</pre>";

// Test getting all students
echo "<h3>Students in database:</h3>";
$students_query = "SELECT id, username, email FROM users WHERE role = 'student' AND email IS NOT NULL AND email != ''";
$students_result = mysqli_query($conn, $students_query);

echo "<table border='1' cellpadding='5'>";
echo "<tr><th>ID</th><th>Username</th><th>Email</th></tr>";
$count = 0;
while ($student = mysqli_fetch_assoc($students_result)) {
    echo "<tr>";
    echo "<td>" . $student['id'] . "</td>";
    echo "<td>" . htmlspecialchars($student['username']) . "</td>";
    echo "<td>" . htmlspecialchars($student['email']) . "</td>";
    echo "</tr>";
    $count++;
}
echo "</table>";
echo "<p>Total students with emails: $count</p>";

mysqli_close($conn);
?>

