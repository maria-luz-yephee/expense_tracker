<?php
require_once 'config.php';
session_start();

if (isset($_GET['id'])) {
    $expense_id = $_GET['id'];
    
    try {
        $sql = "DELETE FROM tracker.expenses WHERE expense_id = :expense_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':expense_id' => $expense_id]);
        
        $_SESSION['message'] = "Expense deleted successfully!";
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error deleting expense: " . $e->getMessage();
    }
}

header("Location: index.php");
exit();
?>