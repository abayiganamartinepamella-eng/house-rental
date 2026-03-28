<?php 
include("../config/db.php");

$id = $_GET['id'] ?? 0;

// Fetch booking details
$booking = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM bookings WHERE id = $id"));

if(!$booking){
    die("Booking not found.");
}

// Check if approved
if($booking['approval_status'] !== 'approved'){
    die("Booking must be approved by manager before payment.");
}

if($_POST){
    $method = mysqli_real_escape_string($conn, $_POST['method']);
    $amount = $booking['amount'];
    $house_id = $booking['house_id'];
    
    // Update booking
    mysqli_query($conn, "UPDATE bookings SET amount=$amount, payment_method='$method', status='paid' WHERE id=$id");
    
    // ⭐ KEY: Update house status to rented
    mysqli_query($conn, "UPDATE houses SET status = 'rented' WHERE id = $house_id");
    
    // Log activity
    mysqli_query($conn, "INSERT INTO activities(activity) VALUES('Payment received for booking $id via $method')");
    
    header("Location: ../client/receipt.php?id=$id");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body">
                    <h3 class="mb-4">Complete Payment</h3>
                    <div class="alert alert-success">
                        <small>✅ Your booking has been approved!</small>
                    </div>
                    <p>Amount: <strong><?= number_format($booking['amount']) ?> RWF</strong></p>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Select Payment Method</label>
                            <select name="method" class="form-select" required>
                                <option value="MTN">MTN Mobile Money</option>
                                <option value="Airtel">Airtel Money</option>
                                <option value="Bank">Bank Transfer</option>
                            </select>
                        </div>
                        <button class="btn btn-success w-100">Pay Now</button>
                    </form>
                    <a href="../index.php" class="btn btn-link mt-3">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>