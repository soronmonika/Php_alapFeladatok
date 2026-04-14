<?php
$a=Rand(1,100);
$b=Rand(1,100);
echo "Az (a) értéke:".$a."<br />";
echo "A (b) értéke:".$b."<br />";
if($a>$b)
{
	echo "A (a) értéke nagyobb!";
}
else if($a==$b)
{
	echo "Az (a) és (b) értéke egyenlő!";
}
else
{
	echo " A (b) értéke nagyobb!";
}
?>