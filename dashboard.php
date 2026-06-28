<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?error=Please login first, Boss!");
    exit();
}

require_once 'db.php';
$current_user_id = $_SESSION['user_id'];

// 1. Initial User Budget Parameter Handler (Post trigger logic)
if (isset($_POST['set_income'])) {
    $_SESSION['custom_income'] = floatval($_POST['user_income']);
}

// Default boundary condition check (If not set, initialize with 0)
$total_income = isset($_SESSION['custom_income']) ? $_SESSION['custom_income'] : 0;

// 2. DIRECT Expense Insertion Logic (Integrated from datastorage directly into dashboard)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_expense_btn'])) {
    $amount = $_POST['amount'];
    $category = $_POST['category'];
    $date = $_POST['date'];
    
    // Capturing the current session's base amount to store in the row directly
    $total_amount_val = $total_income;

    $insert_sql = "INSERT INTO expenses (user_id, total_amount, amount, category, date) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $insert_sql);
    mysqli_stmt_bind_param($stmt, "iddss", $current_user_id, $total_amount_val, $amount, $category, $date);
    
    if (mysqli_stmt_execute($stmt)) {
        // Self-redirection to clear form state parameters securely
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Error saving data directly, Boss!: " . mysqli_error($conn);
    }
    mysqli_stmt_close($stmt);
}

// 3. Dynamic Calculation Center: SQL Query to aggregate total expenses for current user
$expense_query = "SELECT SUM(amount) AS total_expense FROM expenses WHERE user_id = $current_user_id";
$expense_result = mysqli_query($conn, $expense_query);
$expense_row = mysqli_fetch_assoc($expense_result);
$total_expenses = $expense_row['total_expense'] ? $expense_row['total_expense'] : 0;

// 4. Perfect Minus (-) Logic Mathematical Framework
$remaining_balance = $total_income - $total_expenses;

// 5. Fetch recent logs from database table using SQL INNER JOIN logic for Username matching
$log_query = "SELECT e.id, e.total_amount, e.amount, e.category, e.date, u.username 
              FROM expenses e 
              INNER JOIN users u ON e.user_id = u.id 
              WHERE e.user_id = $current_user_id 
              ORDER BY e.date DESC";
$log_result = mysqli_query($conn, $log_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Expense Tracker - Dashboard</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; background-color: #343a40; color: white; padding: 15px 30px; border-radius: 8px; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 24px; }
        .btn-logout { background-color: #dc3545; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; font-weight: bold; }
        
        /* New Budget Config Banner Setup */
        .budget-config-banner { background-color: #fff; padding: 15px 25px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; gap: 15px; }
        .budget-config-banner form { display: flex; gap: 10px; align-items: center; width: 100%; }
        .budget-config-banner input { padding: 8px; border: 1px solid #ccc; border-radius: 4px; width: 200px; }
        .btn-set { padding: 8px 15px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }

        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background-color: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); text-align: center; }
        .stat-card h3 { margin: 0; color: #666; font-size: 16px; }
        .stat-card p { margin: 10px 0 0 0; font-size: 28px; font-weight: bold; }
        .income { color: #28a745; } .expense { color: #dc3545; } .balance { color: #007bff; }
        .main-content { display: grid; grid-template-columns: 1fr 2fr; gap: 20px; }
        .card { background-color: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .card h2 { margin-top: 0; color: #333; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; color: #555; }
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-submit { width: 100%; padding: 10px; background-color: #007bff; border: none; color: white; font-size: 16px; border-radius: 4px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table th, table td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        table th { background-color: #f8f9fa; color: #555; }
        .btn-delete { color: #dc3545; text-decoration: none; font-weight: bold; font-size: 14px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>

    <div class="budget-config-banner">
        <form action="dashboard.php" method="POST">
            <label style="font-weight: bold; color: #444;">Set Your Total Initial Amount (₹):</label>
            <input type="number" name="user_income" required placeholder="e.g. 100000" value="<?php echo $total_income > 0 ? $total_income : ''; ?>">
            <button type="submit" name="set_income" class="btn-set">Update Base Amount</button>
        </form>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h3>Your Base Amount (Income)</h3>
            <p class="income">₹<?php echo number_format($total_income, 2); ?></p>
        </div>
        <div class="stat-card">
            <h3>Total Spent Expenses</h3>
            <p class="expense">₹<?php echo number_format($total_expenses, 2); ?></p>
        </div>
        <div class="stat-card">
            <h3>Remaining Balance Left</h3>
            <p class="balance">₹<?php echo number_format($remaining_balance, 2); ?></p>
        </div>
    </div>

    <div class="main-content">
        <div class="card">
            <h2>Add New Expense</h2>
            <form action="dashboard.php" method="POST">
                <div class="form-group">
                    <label>Amount (₹)</label>
                    <input type="number" name="amount" required placeholder="e.g. 250">
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <select name="category" required>
                        <option value="Food">Food & Drinks</option>
                        <option value="Travel">Travel/Transport</option>
                        <option value="Entertainment">Entertainment</option>
                        <option value="Bills">Medical & Bills</option>
                        <option value="Others">Others</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Date</label>
                    <input type="date" name="date" required>
                </div>
                <button type="submit" name="add_expense_btn" class="btn-submit">Add Record</button>
            </form>
        </div>

        <div class="card">
            <h2>Recent Expenses Log</h2>
            <table>
                <thead>
                    <tr>
                        <th>User Name</th>
                        <th>Base Amount</th>
                        <th>Month</th>
                        <th>Date</th>
                        <th>Category</th>
                        <th>Amount</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($log_result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($log_result)): 
                            // Standard numeric format date dynamic string to Month translation structure
                            $month_name = date("F", strtotime($row['date'])); 
                        ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['username']); ?></td>
                                <td style="color: #28a745; font-weight: bold;">₹<?php echo number_format($row['total_amount'], 2); ?></td>
                                <td style="font-weight: bold; color: #555;"><?php echo $month_name; ?></td>
                                <td><?php echo htmlspecialchars($row['date']); ?></td>
                                <td><?php echo htmlspecialchars($row['category']); ?></td>
                                <td class="expense">₹<?php echo number_format($row['amount'], 2); ?></td>
                                <td><a href="delete_expense.php?id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Intha expense-ah delete பண்ணிடலாமா Boss?');">❌ Delete</a></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center; color: #999;">No records found yet, Boss!</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>