<?php
session_start();
require_once '../database/conn.php';
require_once '../sessions/session.php';

// Set response header
header('Content-Type: application/json');

// Check if user is admin
if (!isLoggedIn() || !isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Check if user_limits table exists
$check_table = "SHOW TABLES LIKE 'user_limits'";
$table_result = mysqli_query($conn, $check_table);

if (!$table_result || mysqli_num_rows($table_result) == 0) {
    // Table doesn't exist, return default values
    echo json_encode([
        'success' => true,
        'limits' => [
            'student' => [
                'max_sets' => 30,
                'max_folders' => 10
            ],
            'admin' => [
                'max_sets' => 100,
                'max_folders' => 50
            ]
        ]
    ]);
    exit();
}

// Fetch limits from database
$sql = "SELECT * FROM user_limits";
$result = mysqli_query($conn, $sql);

$limits = [
    'student' => [
        'max_sets' => 30,
        'max_folders' => 10
    ],
    'admin' => [
        'max_sets' => 100,
        'max_folders' => 50
    ]
];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $role = $row['role'];
        $limits[$role] = [
            'max_sets' => intval($row['max_sets']),
            'max_folders' => intval($row['max_folders'])
        ];
    }
}

echo json_encode([
    'success' => true,
    'limits' => $limits
]);

mysqli_close($conn);
?>

