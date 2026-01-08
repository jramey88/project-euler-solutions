<?php
define("MMMMM_PIE", M_PI);
$data = array();
$width = 5;
$height = 10;
$count = 1;

for ($y=0; $y<$height; $y++) {
	for ($x=0; $x<$width; $x++) {
		printf("%4d ", $count);
		$data[$y][$x] = $count++;
	}
	echo "\n";
}

$a = $x = $y = 0;
list($xd, $yd) = array(1, 0);

while (isset($data[$y][$x])) {
	printf("%4d ", $data[$y][$x]);
	unset($data[$y][$x]);
	
	if (!isset($data[$y + $yd][$x + $xd])) {
		$a += MMMMM_PIE/2;
		list($xd, $yd) = array(round(cos($a)), round(sin($a)));
	}
	
	list($x, $y) = array($x+$xd, $y+$yd);
}
echo "\n";