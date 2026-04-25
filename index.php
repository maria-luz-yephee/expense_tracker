<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Tracker</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Expense Tracker</h1>
        
        <?php
        require_once 'config.php';
        
        // Handle success/error messages
        session_start();
        if (isset($_SESSION['message'])) {
            echo "<div class='alert alert-success'>" . $_SESSION['message'] . "</div>";
            unset($_SESSION['message']);
        }
        if (isset($_SESSION['error'])) {
            echo "<div class='alert alert-error'>" . $_SESSION['error'] . "</div>";
            unset($_SESSION['error']);
        }
        ?>
        
        <!-- Add Expense Form -->
        <div class="add-expense-section">
            <h2>Add New Expense</h2>
            <form action="add_expense.php" method="POST" id="expenseForm">
                <div class="form-group">
                    <label for="expense_name">Expense Name:</label>
                    <input type="text" id="expense_name" name="expense_name" required>
                </div>
                
                <div class="form-group">
                    <label for="category">Category:</label>
                    <select id="category" name="category_id" required>
                        <option value="">Select Category</option>
                        <?php
                        $stmt = $pdo->query("SELECT * FROM tracker.categories ORDER BY category_name");
                        while ($row = $stmt->fetch()) {
                            echo "<option value='" . $row['category_id'] . "'>" . htmlspecialchars($row['category_name']) . "</option>";
                        }
                        ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="amount">Amount ($):</label>
                    <input type="number" id="amount" name="amount" step="0.01" min="0.01" required>
                </div>
                
                <div class="form-group">
                    <label for="expense_date">Date:</label>
                    <input type="date" id="expense_date" name="expense_date" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Description (Optional):</label>
                    <textarea id="description" name="description" rows="3"></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">Add Expense</button>
            </form>
        </div>
        
        <!-- Expense Summary -->
        <div class="summary-section">
            <h2>Expense Summary</h2>
            <div class="summary-cards">
                <?php
                // Total expenses
                $stmt = $pdo->query("SELECT COALESCE(SUM(amount), 0) as total FROM tracker.expenses");
                $total = $stmt->fetch()['total'];
                echo "<div class='card'><h3>Total Expenses</h3><p class='amount'>$" . number_format($total, 2) . "</p></div>";
                
                // Expenses by category
                $stmt = $pdo->query("
                    SELECT c.category_name, COALESCE(SUM(e.amount), 0) as total 
                    FROM tracker.categories c 
                    LEFT JOIN tracker.expenses e ON c.category_id = e.category_id 
                    GROUP BY c.category_id, c.category_name 
                    ORDER BY total DESC
                ");
                
                echo "<div class='card'><h3>Top Category</h3>";
                $top = $stmt->fetch();
                if ($top && $top['total'] > 0) {
                    echo "<p>" . htmlspecialchars($top['category_name']) . "<br><span class='amount'>$" . number_format($top['total'], 2) . "</span></p>";
                } else {
                    echo "<p>No expenses yet</p>";
                }
                echo "</div>";
                ?>
            </div>
        </div>
        
        <!-- Expenses Table -->
        <div class="expenses-section">
            <h2>Your Expenses</h2>
            <table class="expenses-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("
                        SELECT e.*, c.category_name 
                        FROM tracker.expenses e
                        JOIN tracker.categories c ON e.category_id = c.category_id
                        ORDER BY e.expense_date DESC, e.created_at DESC
                    ");
                    
                    while ($row = $stmt->fetch()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['expense_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['category_name']) . "</td>";
                        echo "<td>$" . number_format($row['amount'], 2) . "</td>";
                        echo "<td>" . date('Y-m-d', strtotime($row['expense_date'])) . "</td>";
                        echo "<td>" . htmlspecialchars($row['description'] ?? '') . "</td>";
                        echo "<td class='actions'>";
                        echo "<a href='edit_expense.php?id=" . $row['expense_id'] . "' class='btn-edit'>Edit</a>";
                        echo "<a href='delete_expense.php?id=" . $row['expense_id'] . "' class='btn-delete' onclick='return confirm(\"Are you sure you want to delete this expense?\")'>Delete</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                    
                    if ($stmt->rowCount() == 0) {
                        echo "<tr><td colspan='6' class='no-data'>No expenses found. Add your first expense above!</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <script src="script.js"></script>
</body>
</html>