<?php
//Tömb feltöltés
$tomb;
for($i=0;$i<20;$i++)
{
    $tomb[$i]=Rand(1,100);    
}
//Tömb elemeinek kiíratása
echo "A tömb elemei:";
for($i=0;$i<Count($tomb);$i++)
{
    echo $tomb[$i].',';
}
//Összegzés tétele
$osszeg=0;
for($i=0;$i<Count($tomb);$i++)
{
    $osszeg+=$tomb[$i];
}
echo "<br>A generált tömb eleminek összege:".$osszeg;
//Átlagszámítás tétele
echo "<br>A generált tömb eleminek átlaga:".$osszeg/Count($tomb);
//Minimumkeresés tétele index alapján
$minIndex=0;
for($i=0;$i<Count($tomb);$i++)
{
    if($tomb[$i]<$tomb[$minIndex])
    {
        $minIndex=$i;
    }
}
echo "<br>A generált tömb legkisebb elemének indexe:".$minIndex;
//Minimumkeresés tétele érték alapján
$minErtek=$tomb[0];
for($i=0;$i<Count($tomb);$i++)
{
    if($tomb[$i]<$minErtek)
    {
        $minErtek=$tomb[$i];
    }
}
echo "<br>A generált tömb legkisebb elemének értéke:".$minErtek;
//Maximumkeresés tétele index alapján
$maxIndex=0;
for($i=0;$i<Count($tomb);$i++)
{
    if($tomb[$i]>$tomb[$maxIndex])
    {
        $maxIndex=$i;
    }
}
echo "<br>A generált tömb legnagyobb elemének indexe:".$maxIndex;
//Maximumkeresés tétele érték alapján
$maxErtek=$tomb[0];
for($i=0;$i<Count($tomb);$i++)
{
    if($tomb[$i]>$maxErtek)
    {
        $maxErtek=$tomb[$i];
    }
}
echo "<br>A generált tömb legnagyobb elemének értéke:".$maxErtek;
//Megszámlálás tétele: Páros számok
$ParosDb=0;
for($i =0;$i<Count($tomb);$i++)
{
    if($tomb[$i]%2==0)
    {
        $ParosDb++;
    }
}
echo "<br>A generált tömbben lévő páros elemek száma:".$ParosDb;
//Kiválogatás tétele: Páros számok
echo "<br>Páros elemek a tömbben:";
for($i=0;$i<Count($tomb);$i++)
{
    if($tomb[$i]%2==0)
    {
        echo $tomb[$i].",";
    }
}
?>