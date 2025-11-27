<?php
include 'db.php';

// Get all expenses from DB
$result = $conn->query("SELECT * FROM expenses ORDER BY expense_date DESC, id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>💰 Expense Tracker</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
    h2 { text-align: center; }
    .container { max-width: 800px; margin: 0 auto; }
    form, table { background: #fff; padding: 15px; border-radius: 8px; box-shadow: 0 0 5px rgba(0,0,0,0.1); }
    form div { margin-bottom: 10px; }
    input, select { padding: 8px; width: 100%; box-sizing: border-box; }
    button { padding: 8px 12px; cursor: pointer; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
    th { background: #333; color: #fff; }
    tr:nth-child(even) { background: #f9f9f9; }
    #totalAmount { font-weight: bold; margin-top: 10px; }
  </style>
  <script>
    // Calculate total from table
    function calculateTotal() {
      let total = 0;
      const rows = document.querySelectorAll("#expenseTable tbody tr");
      rows.forEach(row => {
        if (row.style.display !== "none") {
          const amount = parseFloat(row.querySelector("td.amount").textContent);
          total += amount;
        }
      });
      document.getElementById("totalAmount").textContent = "Total Expense: ₹" + total.toFixed(2);
    }

    // Simple search by category
    function filterByCategory() {
      const filter = document.getElementById("searchInput").value.toLowerCase();
      const rows = document.querySelectorAll("#expenseTable tbody tr");
      rows.forEach(row => {
        const cat = row.querySelector("td.category").textContent.toLowerCase();
        row.style.display = cat.includes(filter) ? "" : "none";
      });
      calculateTotal();
    }

    window.onload = calculateTotal;
  </script>
</head>
<body>
<div class="container">
  <h2>💰 Expense Tracker</h2>

  <!-- Add Expense Form -->
  <form action="add_expense.php" method="post">
    <div>
      <label>Date:</label>
      <input type="date" name="expense_date" required>
    </div>
    <div>
      <label>Category:</label>
      <select name="category" required>
        <option value="">Select</option>
        <option>Food</option>
        <option>Travel</option>
        <option>Shopping</option>
        <option>Bills</option>
        <option>Others</option>
      </select>
    </div>
    <div>
      <label>Description:</label>
      <input type="text" name="description" placeholder="Optional">
    </div>
    <div>
      <label>Amount (₹):</label>
      <input type="number" step="0.01" name="amount" required>
    </div>
    <button type="submit">Add Expense</button>
  </form>

  <!-- Search -->
  <div style="margin-top:15px;">
    <input type="text" id="searchInput" onkeyup="filterByCategory()" placeholder="Search by category...">
  </div>

  <!-- Expense Table -->
  <table id="expenseTable">
    <thead>
      <tr>
        <th>ID</th>
        <th>Date</th>
        <th class="category">Category</th>
        <th>Description</th>
        <th>Amount (₹)</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['expense_date']; ?></td>
            <td class="category"><?= $row['category']; ?></td>
            <td><?= $row['description']; ?></td>
            <td class="amount"><?= $row['amount']; ?></td>
            <td><a href="delete_expense.php?id=<?= $row['id']; ?>" onclick="return confirm('Delete this expense?');">Delete</a></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="6">No expenses yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <p id="totalAmount"></p>
</div>
</body>
</html>
<?php $conn->close(); ?>
