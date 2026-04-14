<?php
$a=2;
$b=4;
$c=8;
$hany1=$b/$a;
$hany2=$c/$b;
if($hany1==$hany2)
{
	echo "a (".$a.",".$b.",".$c.") számok mértani sorozatot alkotnak";
}
else
{
	echo "a (".$a.",".$b.",".$c.") számok NEM alkotnak mértani sorozatot";
}
?>