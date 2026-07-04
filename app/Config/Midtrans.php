<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Midtrans extends BaseConfig
{
    public string $serverKey    = '';
    public string $clientKey    = '';
    public bool $isProduction   = false;
    public bool $isSanitized    = true;
    public bool $is3ds          = true;

    public function __construct()
    {
        parent::__construct();

        // Read configuration values from .env using env() helper
        $this->serverKey    = env('midtrans.serverKey', '');
        $this->clientKey    = env('midtrans.clientKey', '');
        $this->isProduction = filter_var(env('midtrans.isProduction', false), FILTER_VALIDATE_BOOLEAN);
        $this->isSanitized  = filter_var(env('midtrans.isSanitized', true), FILTER_VALIDATE_BOOLEAN);
        $this->is3ds        = filter_var(env('midtrans.is3ds', true), FILTER_VALIDATE_BOOLEAN);
    }
}
