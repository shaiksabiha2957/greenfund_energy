<?php

function getCartCount($db, $user_id = null) {
    try {
        if ($user_id) {
            $query = "SELECT SUM(quantity) as total FROM cart WHERE user_id = :user_id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':user_id', $user_id);
        } else {
            $session_id = session_id();
            $query = "SELECT SUM(quantity) as total FROM cart WHERE session_id = :session_id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':session_id', $session_id);
        }

        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'] ?? 0;
    } catch (Exception $e) {
        return 0;
    }
}function getFeaturedProducts($db) {
    try {
        $query = "SELECT * FROM products ORDER BY id DESC LIMIT 6";
        $stmt = $db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        return [];
    }
}
function getSolutions($db) {
    try {
        $query = "SELECT * FROM solutions ORDER BY id DESC";
        $stmt = $db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        return [];
    }
}
function getLoanProducts($db) {
    try {
        $query = "SELECT * FROM loan_products ORDER BY id DESC";
        $stmt = $db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        return [];
    }
}