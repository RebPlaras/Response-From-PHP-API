<?php
header('Content-Type: application/json');

$response = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['cash']) && isset($_POST['quantity']) && isset($_POST['price'])) {
        $cash = floatval($_POST['cash']);
        $quantity = intval($_POST['quantity']);
        $price = floatval($_POST['price']);

        if (empty($cash) || empty($quantity)) {
            $response = ['success' => false, 'message' => 'Please fill in all fields.'];
        } else {
            $totalCost = $quantity * $price;

            if ($cash >= $totalCost) {
                $change = $cash - $totalCost;
                $response = ['success' => true, 'change' => $change];
            } else {
                $response = ['success' => false, 'message' => 'Insufficient cash.'];
            }
        }
    } else {
        $response = ['success' => false, 'message' => 'Invalid request.'];
    }
} else {
    $response = ['success' => false, 'message' => 'Invalid request method.'];
}

echo json_encode($response);
?>