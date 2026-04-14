<?php
$a=Rand(-100,200);
if($a<0)
{
	echo $a." Celsius fokon, jégként szilárd halmazállapotú";
}
else if($a>=0 && $a<100)
{
	echo $a." Celsius fokon vízként folyékony halmazállapotú";
}
else
{
	echo $a." Celsius fokon gőzként légnemű halmazállapotú";
}
	

?>