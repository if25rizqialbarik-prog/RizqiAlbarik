<?php 

namespace Rizqi_Albarik\marketplace;
interface paymentInterface{
    public function pay();
}

class payment implements paymentInterface{
    public function pay(){
        return "metode pembayaran";
    }
}