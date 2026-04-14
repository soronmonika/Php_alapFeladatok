<?php
$a=Rand(1,3);
$b=Rand($a+2,$a+3);
$c=Rand($b+2,$b+3);
$kul1=$b-$a;
$kul2=$c-$b;
if($kul1==$kul2)
{
	echo "a (".$a.",".$b.",".$c.") számok számtani sorozatot alkotnak";
}
else
{
	echo "a (".$a.",".$b.",".$c.") számok NEM alkotnak számtani sorozatot";
}
?>