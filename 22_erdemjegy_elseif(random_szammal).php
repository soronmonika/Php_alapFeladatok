<?php
$jegy=Rand(1,5);
if($jegy==1)
{
	echo $jegy." szöveges értékelése: Elégtelen";
}
else if($jegy==2)
{
	echo $jegy." szöveges értékelése: Elégséges";
}
else if($jegy==3)
{
	echo $jegy." szöveges értékelése: Közepes";
}
else if($jegy==4)
{
	echo $jegy." szöveges értékelése: Jó";
}
else
{
	echo $jegy." szöveges értékelése: Jeles";
}
?>