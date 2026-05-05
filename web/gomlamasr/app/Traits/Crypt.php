<?php

namespace App\Traits;

trait Crypt
{
    function encryptAES($str, $key)
    {
        $cipher = 'AES-128-CBC';
        $str = $this->pkcs5_pad($str);
        $iv = $key;
        $encrypted = openssl_encrypt($str, $cipher, $key, OPENSSL_ZERO_PADDING, $iv);
        $encrypted = base64_decode($encrypted);
        $encrypted = unpack('C*', ($encrypted));
        $encrypted = $this->byteArray2Hex($encrypted);
        $encrypted = urlencode($encrypted);
        return $encrypted;
    }

    /**
     * @param $text
     * @return string
     */
    function pkcs5_pad($text)
    {
        $blocksize = 16;
        $pad = $blocksize - (strlen($text) % $blocksize);
        return $text . str_repeat(chr($pad), $pad);
    }

    /**
     * @param $byteArray
     * @return string
     */
    function byteArray2Hex($byteArray)
    {
        $chars = array_map("chr", $byteArray);
        $bin = join($chars);
        return bin2hex($bin);
    }

    /**
     * @param $code
     * @param $key
     * @return false|string
     */
    function decryptAES($code, $key)
    {
        $cipher = 'AES-128-CBC';
        $code = $this->hex2ByteArray(trim($code));
        $code = $this->byteArray2String($code);
        $iv = $key;
        $code = base64_encode($code);
        $decrypted = openssl_decrypt($code, $cipher, $key, OPENSSL_ZERO_PADDING, $iv);

        return $this->pkcs5_unpad($decrypted);
    }

    /**
     * @param $hexString
     * @return array|false
     */
    function hex2ByteArray($hexString)
    {
        $string = hex2bin($hexString);
        return unpack('C*', $string);
    }

    /**
     * @param $byteArray
     * @return string
     */
    function byteArray2String($byteArray)
    {
        $chars = array_map("chr", $byteArray);
        return join($chars);
    }

    /**
     * @param $text
     * @return false|string
     */
    function pkcs5_unpad($text)
    {
        $pad = ord($text[strlen($text) - 1]);
        if ($pad > strlen($text)) {
            return false;
        }
        if (strspn($text, chr($pad), strlen($text) - $pad) != $pad) {
            return false;
        }

        return substr($text, 0, -1 * $pad);
    }
}
