# Atol API

Простая PHP библиотека для работы с API АТОЛ (фискальные регистраторы).

## Установка

Просто подключите файл `AtolAPI.class.php` в ваш проект:

```php
require_once 'AtolAPI.class.php';
```

## Использование

### Инициализация

```php
$atol = new AtolAPI('your_login', 'your_password', 'your_group_code');
```

### Получение токена

```php
$token = $atol->getToken();
```

### Создание документа

```php
$document = [
    'receipt' => [
        'client' => [
            'email' => 'client@example.com'
        ],
        'company' => [
            'email' => 'company@example.com',
            'sno' => 'osn',
            'inn' => '1234567890',
            'paymentAddress' => 'https://example.com'
        ],
        'items' => [
            [
                'name' => 'Товар',
                'price' => 100.00,
                'quantity' => 1,
                'sum' => 100.00,
                'vat' => [
                    'type' => 'none'
                ]
            ]
        ],
        'payments' => [
            [
                'type' => 1,
                'sum' => 100.00
            ]
        ],
        'total' => 100.00
    ]
];

$result = $atol->createDocument($document);
```

### Получение статуса документа

```php
$status = $atol->getDocumentStatus('document_uuid');
```

## Методы

- `getToken()` - получение токена авторизации
- `createDocument($document)` - создание документа
- `getDocumentStatus($uuid)` - получение статуса документа

## Требования

- PHP 7.0+
- cURL расширение
