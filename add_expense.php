<?php
include 'db.php';

if (isset($_POST['expense_date'], $_POST['category'], $_POST['amount'])) {
    $date = $_POST['expense_date'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $amount = $_POST['amount'];

    $sql = "INSERT INTO expenses (expense_date, category, description, amount)
            VALUES ('$date', '$category', '$description', '$amount')";
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "Invalid input!";
}

$conn->close();
?>
