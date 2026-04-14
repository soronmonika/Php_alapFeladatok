<?php
$a="2";
$b=2;

echo "Az első érték:".$a."<br />";
echo "A második érték:".$b."<br />";

if($a===$b)
{
	echo "A két érték azonos, típusuk és értékük megegyezik!";
}
else if($a==$b)
{
	echo "A két érték egyforma, típusuk különböző!";
}
else
{
	echo "A két érték különböző";
}
?>