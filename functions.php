<?php

// Redirect based on role
function redirect_by_role($role) {
    $clean_role = strtolower(trim($role));
    if ($clean_role === 'admin') {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: user_dashboard.php");
    }
    exit();
}

// Function to get user by ID
function getUserById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Update user information (admin)
function updateUserInfoad($pdo, $id, $fname, $lname, $email, $gender, $role, $address) {
    $sql = "UPDATE users SET 
                first_name = ?, 
                last_name  = ?, 
                email      = ?, 
                gender     = ?, 
                role       = ?, 
                address    = ?
            WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$fname, $lname, $email, $gender, $role, $address, $id]);
}

// Update user information (user)
function updateUserInfous($pdo, $id, $fname, $lname, $email, $gender, $address) {
    $sql = "UPDATE users SET 
                first_name = ?, 
                last_name  = ?, 
                email      = ?, 
                gender     = ?, 
                address    = ?
            WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$fname, $lname, $email, $gender, $address, $id]);
}

// Update password
function updatePassword($pdo, $id, $new_password) {
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    $sql = "UPDATE users SET password = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$hashed_password, $id]);
}

// Toggle user status
function toggleUserStatus($pdo, $id) {
    $sql = "UPDATE users 
            SET status = CASE 
                WHEN status = 'active' THEN 'inactive' 
                ELSE 'active' 
            END
            WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$id]);
}

// Delete user
function deleteUser($pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    return $stmt->execute([$id]);
}
?>