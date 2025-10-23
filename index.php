<?php

require_once 'AtolAPI.class.php';

$atol = new AtolAPI(true);

$receiptData = [
    'external_id' => uniqid(),
    'receipt' => [
        'client' => [
            'email' => 'client@example.com',
        ],
        'company' => [
            'inn' => '5544332219',
            'payment_address' => 'https://v4.online.atol.ru',
        ],
        'items' => [
            [
                'name' => 'Товар 1',
                'price' => 100.00,
                'quantity' => 1,
                'sum' => 100.00,
                'payment_method' => 'full_prepayment',
                'payment_object' => 'commodity',
                'vat' => [
                    'type' => 'vat20',
                ],
            ],
        ],
        'payments' => [
            [
                'type' => 1,
                'sum' => 100.00,
            ],
        ],
        'total' => 100.00,
    ],
];

$type = 'full_prepayment';
$response = $atol->createReceipt($receiptData, $type);
$uuid = $response['uuid'];
sleep(2);
$data = $atol->getDocumentResult($uuid);

print_r($data);
