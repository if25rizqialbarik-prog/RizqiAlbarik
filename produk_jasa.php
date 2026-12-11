<?php

//panggil file propertyconstan.php
require_once("./jasa.php");
require_once("./virtualaccount.php");
require_once("./qris.php");

use Rizqi_Albarik\marketplace\jasa;
use Rizqi_Albarik\marketplace\virtualaccount;
use Rizqi_Albarik\marketplace\qris;
//object
$produk = new jasa();
//$produk->kode="PRD001";
//$produk->nama="laptop";
//$produk->harga=10000000;
//$produk->stok=5;
$produk->setkode('PRD001')->setnama('laptop')->setharga(10000000)->setstok(5);
echo "nama produk : ".$produk->getnama();
echo "<br/>";
echo "harga :".$produk->getharga();
echo "<br/>";
echo "stok:". $produk->getstok();
echo "<br/>";
echo "pajak:". $produk->pajak() . "%";
echo "<br/>";
echo"<br/>";
echo "total harga setelah pajak: Rp. ".$produk->total();

echo "<br/>";
//echo "metode pembayaran:". $produk->payment(new virtualaccount());
//echo "<br/>";
echo "metode pembayaran:". $produk->payment(new qris());