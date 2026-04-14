<?php
$szam=Rand(1,100);
echo "A vizsgált szám:".$szam."<br />";
if($szam%2==0)
{
	echo "A szám páros";
}
else
{
	echo "A szám páratlan";
}
?>