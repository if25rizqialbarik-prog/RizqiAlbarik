<?php

namespace Rizqi_Albarik\marketplace;

require_once ('./propertyconstan.php');
require_once ('./payment.php');

use Rizqi_Albarik\marketplace\produk;
use Rizqi_Albarik\marketplace\payment;

class jasa {

    use produk;
    public function payment(payment $payment){
        return $payment->pay();
    }
}