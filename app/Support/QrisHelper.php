<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Crypt;

class QrisHelper
{
    public static function encryptQris($data, $key = null)
    {
        $key = $key ?? env('QRIS_ENCRYPT_KEY', '16characterskey!'); // Gunakan default jika null
        $iv = random_bytes(openssl_cipher_iv_length('aes-256-cbc'));

        $encryptedData = openssl_encrypt($data, 'aes-256-cbc', $key, 0, $iv);
        return base64_encode($iv . $encryptedData);
    }

    public static function decryptQris($encryptedPayload, $key = null)
    {
        $key = $key ?? env('QRIS_ENCRYPT_KEY', '16characterskey!'); // Gunakan default jika null
        $payload = base64_decode($encryptedPayload);

        $ivLength = openssl_cipher_iv_length('aes-256-cbc');
        $iv = substr($payload, 0, $ivLength);
        $encryptedData = substr($payload, $ivLength);

        return openssl_decrypt($encryptedData, 'aes-256-cbc', $key, 0, $iv);
    }
}
