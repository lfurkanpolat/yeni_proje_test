<?php
header('Set-Cookie: ' . session_name() . '=' . session_id() . '; SameSite=None; Secure', false);

require_once('IyzipayBootstrap.php');

IyzipayBootstrap::init();

class Config
{
    public static function options()
    {
		include("baglanti.php");
		include("js/secenekler.php");
        $options = new \Iyzipay\Options();
        $options->setApiKey("$iyzico_api_1");
        $options->setSecretKey("$iyzico_api_2");
        $options->setBaseUrl("https://api.iyzipay.com");
        return $options;
    }
}

