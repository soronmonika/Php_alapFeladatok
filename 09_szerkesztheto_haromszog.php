<?php
$a=4;
$b=3;
$c=5;
if($a+$b>$c && $a+$c>$b && $b+$c>$a)
{
	echo "A (".$a.",".$b.",".$c.")egységoldalú háromszög szerkeszthető";
}
else
{
	echo "A (".$a.",".$b.",".$c.")egységoldalú háromszög NEM szerkeszthető";
}
?>