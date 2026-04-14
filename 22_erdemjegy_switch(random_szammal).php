<?php
$jegy=Rand(1,5);
switch($jegy)
{
	case 1:
	{
		echo $jegy." szöveges értékelése: Elégtelen";
		break;
	}
	case 2:
	{
		echo $jegy." szöveges értékelése: Elégséges";
		break;
	}
	case 3:
	{
		echo $jegy." szöveges értékelése: Közepes";
		break;
	}
	case 4:
	{
		echo $jegy." szöveges értékelése: Jó";
		break;
	}
	case 5:
	{
		echo $jegy." szöveges értékelése: Jeles";
		break;
	}
}
?>