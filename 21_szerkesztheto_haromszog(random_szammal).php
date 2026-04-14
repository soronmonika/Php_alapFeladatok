<?php
$a=Rand(1,10);
$b=Rand(1,10);
$c=Rand(1,10);
if($a+$b>$c && $a+$c>$b && $b+$c>$a)
{
	echo "A (".$a.",".$b.",".$c.")egységoldalú háromszög szerkeszthető";
}
else
{
	echo "A (".$a.",".$b.",".$c.")egységoldalú háromszög NEM szerkeszthető";
}
?>