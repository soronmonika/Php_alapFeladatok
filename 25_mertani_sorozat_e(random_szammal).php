<?php
$a=Rand(1,3);
$b=Rand($a*2,($a*2)+1);
$c=Rand($b*2,($b*2)+1);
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