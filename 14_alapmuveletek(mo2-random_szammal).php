<?php
$a=Rand(1,10);
$b=Rand(1,10);
echo "Az első szám:".$a."<br />";
echo "A második szám:".$b."<br />";
$osszeg=$a+$b;
$kulonbseg=$a-$b;
$szorzat=$a*$b;
$hanyados=$a/$b;
$maradek=$a%$b;
echo "A két szám összege:".$osszeg."<br />";
echo "A két szám különbsége:".$kulonbseg."<br />";
echo "A két szám szorzata:".$szorzat."<br />";
echo "A két szám hányadosa:".$hanyados."<br />";
echo "A két szám osztási maradéka:".$maradek;
?>