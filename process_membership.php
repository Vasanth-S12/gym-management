<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate inputs
    $full_name = htmlspecialchars(trim($_POST['full_name']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $phone = htmlspecialchars(trim($_POST['phone']));
    $plan_type = htmlspecialchars(trim($_POST['plan_type']));

    if (!empty($full_name) && filter_var($email, FILTER_VALIDATE_EMAIL) && !empty($phone) && !empty($plan_type)) {
        
        try {
            // Check if email already exists
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM members WHERE email = ?");
            $stmt->execute([$email]);
            $count = $stmt->fetchColumn();

            if ($count > 0) {
                // Email exists
                header("Location: membership.php?status=error");
                exit();
            } else {
                // Insert new member
                $insertStmt = $pdo->prepare("INSERT INTO members (full_name, email, phone, plan_type) VALUES (?, ?, ?, ?)");
                $insertStmt->execute([$full_name, $email, $phone, $plan_type]);
                
                header("Location: membership.php?status=success");
                exit();
            }
            
        } catch(PDOException $e) {
            // DB Error
            header("Location: membership.php?status=error");
            exit();
        }

    } else {
        // Invalid Form input
        header("Location: membership.php?status=error");
        exit();
    }
} else {
    // Not a POST request
    header("Location: membership.php");
    exit();
}
?>
