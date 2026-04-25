<?php
require_once 'config.php';
session_start();

// Check if ID is provided
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$expense_id = $_GET['id'];

// Handle form submission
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
            $sql = "UPDATE tracker.expenses 
                    SET expense_name = :expense_name, 
                        category_id = :category_id, 
                        amount = :amount, 
                        expense_date = :expense_date, 
                        description = :description,
                        updated_at = CURRENT_TIMESTAMP
                    WHERE expense_id = :expense_id";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':expense_name' => $expense_name,
                ':category_id' => $category_id,
                ':amount' => $amount,
                ':expense_date' => $expense_date,
                ':description' => $description,
                ':expense_id' => $expense_id
            ]);
            
            $_SESSION['message'] = "Expense updated successfully!";
            header("Location: index.php");
            exit();
        } catch (PDOException $e) {
            $error = "Error updating expense: " . $e->getMessage();
        }
    }
}

// Fetch expense details
try {
    $stmt = $pdo->prepare("SELECT * FROM tracker.expenses WHERE expense_id = :expense_id");
    $stmt->execute([':expense_id' => $expense_id]);
    $expense = $stmt->fetch();
    
    if (!$expense) {
        $_SESSION['error'] = "Expense not found";
        header("Location: index.php");
        exit();
    }
} catch (PDOException $e) {
    $_SESSION['error'] = "Error fetching expense: " . $e->getMessage();
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Expense - Expense Tracker</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Edit Expense</h1>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form action="edit_expense.php?id=<?php echo $expense_id; ?>" method="POST" class="edit-form">
            <div class="form-group">
                <label for="expense_name">Expense Name:</label>
                <input type="text" id="expense_name" name="expense_name" value="<?php echo htmlspecialchars($expense['expense_name']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="category">Category:</label>
                <select id="category" name="category_id" required>
                    <option value="">Select Category</option>
                    <?php
                    $stmt = $pdo->query("SELECT * FROM tracker.categories ORDER BY category_name");
                    while ($row = $stmt->fetch()) {
                        $selected = ($row['category_id'] == $expense['category_id']) ? 'selected' : '';
                        echo "<option value='" . $row['category_id'] . "' $selected>" . htmlspecialchars($row['category_name']) . "</option>";
                    }
                    ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="amount">Amount ($):</label>
                <input type="number" id="amount" name="amount" step="0.01" min="0.01" value="<?php echo $expense['amount']; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="expense_date">Date:</label>
                <input type="date" id="expense_date" name="expense_date" value="<?php echo $expense['expense_date']; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="description">Description (Optional):</label>
                <textarea id="description" name="description" rows="3"><?php echo htmlspecialchars($expense['description'] ?? ''); ?></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Expense</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>