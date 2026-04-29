<?php
require_once 'includes/db_connect.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
    $email = trim($_POST['email']);
    
    // Check if email exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $exists = $stmt->fetchColumn() > 0;

    $response = [
        'exists' => $exists,
        'suggestions' => []
    ];

    if ($exists) {
        // Generate some suggestions
        $parts = explode('@', $email);
        $prefix = $parts[0];
        $domain = $parts[1] ?? 'gmail.com';

        $possible_suffixes = [rand(10, 99), rand(100, 999), '_user', '.pro'];
        
        foreach ($possible_suffixes as $suffix) {
            $suggested = $prefix . $suffix . '@' . $domain;
            // Double check if suggestion is also taken (just in case)
            $check = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
            $check->execute([$suggested]);
            if ($check->fetchColumn() == 0) {
                $response['suggestions'][] = $suggested;
            }
            if (count($response['suggestions']) >= 3) break;
        }
    }

    echo json_encode($response);
    exit;
}
