<?php
session_start();
require 'db.php';

$data = json_decode(file_get_contents('php://input'), true);
$reference = $data['reference'];
$email = $data['email'];
$plan = $data['plan'] ?? 'monthly'; // default to monthly if not set

// Verify payment with Paystack
$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => "https://api.paystack.co/transaction/verify/$reference",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        "Authorization: Bearer sk_live_4f23df43fa7b65e745b0c457df7635fbb2a9f96f", // Replace with your Paystack secret key
        "Cache-Control: no-cache",
    ],
]);

$response = curl_exec($curl);
$err = curl_error($curl);
curl_close($curl);

if ($err) {
    echo json_encode(['success' => false, 'message' => 'Payment verification failed']);
    exit;
}

$result = json_decode($response, true);
if ($result['data']['status'] === 'success') {
    // Calculate subscription expiry date
    $expiryDate = new DateTime();
    if ($plan === 'monthly') {
        $expiryDate->modify('+1 month');
    } else {
        $expiryDate->modify('+1 year');
    }

    // Update user subscription info
    $stmt = $conn->prepare("UPDATE users 
        SET has_paid = TRUE, 
            payment_reference = :reference,
            subscription_type = :plan,
            subscription_expiry = :expiry
        WHERE email = :email");

    $stmt->execute([
        'reference' => $reference,
        'plan' => $plan,
        'expiry' => $expiryDate->format('Y-m-d H:i:s'),
        'email' => $email
    ]);

    echo json_encode([
        'success' => true,
        'expiry_date' => $expiryDate->format('M j, Y')
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Payment verification failed']);
}
?>
