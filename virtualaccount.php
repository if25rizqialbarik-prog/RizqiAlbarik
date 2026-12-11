<?php

namespace Rizqi_Albarik\marketplace;

require_once ('./payment.php');

use Rizqi_Albarik\marketplace\payment;

class virtualaccount extends payment{

    public function pay(){
        return "bayar via VA";
    }
}