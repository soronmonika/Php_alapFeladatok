<?php
function Hw()
{
    echo "Hello World";
}
function AlapKiiro($mit)
{
    echo "<br>Ezt szerettem volna kiírni:".$mit;
}
function Kiiro($szoveg, $mit)
{
    echo "<br>".$szoveg.$mit;
}
function Osszeado($a,$b)
{
    $osszeg=$a+$b;
    echo "<br>A két szám (".$a.",".$b.") összege:".$osszeg;
}
Hw();
AlapKiiro("Alma");
Kiiro("Az alap szöveg:","alap");
Osszeado(4,5);
Osszeado(Rand(1,100),Rand(1,100));
?>