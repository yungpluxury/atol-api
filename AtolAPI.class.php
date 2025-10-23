<?php

class AtolAPI
{
    private $apiUrl;
    private $login;
    private $pass;
    private $groupCode;
    private $token;

    public function __construct($isTestMode = true)
    {
        if ($isTestMode) {
            $this->apiUrl = 'https://testonline.atol.ru/possystem/v4/';
            $this->login = 'v4-online-atol-ru';
            $this->pass = 'iGFFuihss';
            $this->groupCode = 'v4-online-atol-ru_4179';
        } else {
            $this->apiUrl = 'https://online.atol.ru/possystem/v4/';
            $this->login = '';
            $this->pass = '';
            $this->groupCode = '';
        }
    }

    private function getToken()
    {
        $url = $this->apiUrl . 'getToken';
        $data = json_encode(['login' => $this->login, 'pass' => $this->pass]);



        $response = $this->makeRequest($url, $data);
        if (isset($response['token'])) {
            $this->token = $response['token'];
            return true;
        }
        return false;
    }

    public function createReceipt($receiptData, $paymentType)
    {
        if (!$this->token && !$this->getToken()) {
            return ['error' => 'Не удалось получить токен'];
        }

        $url = $this->apiUrl . $this->groupCode . '/sell';
        $receiptData['timestamp'] = date('d.m.Y H:i:s');
        $receiptData['payment_type'] = $paymentType;

        $response = $this->makeRequest($url, json_encode($receiptData), [
            'Token: ' . $this->token
        ]);

        return $response;
    }

    public function getDocumentResult($uuid)
    {
        if (!$this->token && !$this->getToken()) {
            return ['error' => 'Не удалось получить токен'];
        }

        $url = $this->apiUrl . $this->groupCode . '/report/' . $uuid;

        $response = $this->makeRequest($url, null, [
            'Token: ' . $this->token
        ], 'GET');

        return $response;
    }

    private function makeRequest($url, $data, $headers = [], $method = 'POST')
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array_merge(['Content-Type: application/json'], $headers));
        if ($method === 'GET') {
            curl_setopt($ch, CURLOPT_HTTPGET, true);

        } else {
            curl_setopt($ch, CURLOPT_POST, true);

        }
        if ($data) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        }

        $response = curl_exec($ch);
        if (curl_errno($ch)) {
            return ['error' => curl_error($ch)];
        }
        curl_close($ch);

        return json_decode($response, true);
    }
}
