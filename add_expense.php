<?php
require_once 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $expense_name = trim($_POST['expense_name']);
    $category_id = $_POST['category_id'];
    $amount = $_POST['amount'];
    $expense_date = $_POST['expense_date'];
    $description = trim($_POST['description'] ?? '');
    
    // Validate inputs
    $errors = [];
    
    if (empty($expense_name)) {
        $errors[] = "Expense name is required";
    }
    
    if (empty($category_id)) {
        $errors[] = "Category is required";
    }
    
    if (!is_numeric($amount) || $amount <= 0) {
        $errors[] = "Valid amount is required";
    }
    
    if (empty($expense_date)) {
        $errors[] = "Date is required";
    }
    
    if (empty($errors)) {
        try {
            $sql = "INSERT INTO tracker.expenses (expense_name, category_id, amount, expense_date, description) 
                    VALUES (:expense_name, :category_id, :amount, :expense_date, :description)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':expense_name' => $expense_name,
                ':category_id' => $category_id,
                ':amount' => $amount,
                ':expense_date' => $expense_date,
                ':description' => $description
            ]);
            
            $_SESSION['message'] = "Expense added successfully!";
            header("Location: index.php");
            exit();
        } catch (PDOException $e) {
            $_SESSION['error'] = "Error adding expense: " . $e->getMessage();
            header("Location: index.php");
            exit();
        }
    } else {
        $_SESSION['error'] = implode("<br>", $errors);
        header("Location: index.php");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>