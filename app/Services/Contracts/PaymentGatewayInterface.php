<?php

namespace App\Services\Contracts;

interface PaymentGatewayInterface
{
    public function initialize(array $data);

    public function pay();

    public function verify();

    public function record_transaction();

    public function get_transaction();

    public function getIcon();

    public function getGateway();
    
}
