<?php 
$nap=Rand(1,10);
if($nap==1)
{
	echo "A hét ".$nap.". napja Hétfő";
}
else if($nap==2)
{
	echo "A hét ".$nap.". napja Kedd";
}
else if($nap==3)
{
	echo "A hét ".$nap.". napja Szerda";
}
else if($nap==4)
{
	echo "A hét ".$nap.". napja Csürtörtök";
}
else if($nap==5)
{
	echo "A hét ".$nap.". napja Péntek";
}
else if($nap==6)
{
	echo "A hét ".$nap.". napja Szombat";
}
else if($nap==7)
{
	echo "A hét ".$nap.". napja Vasárnap";
}
else
{
	echo "Nincs ".$nap.". sorszámú nap a héten!";
}

?>