<?php 
/*
Smallest multiple
Problem 5

2520 is the smallest number that can be divided by each of the numbers from 1 to 10 without any remainder.

What is the smallest positive number that is evenly divisible by all of the numbers from 1 to 20?
*/

//Euclidean algorithm for GCD
function gcd($a, $b)
{
	while($b!=0)
	{
		$c = $b;
		$b = $a%$c;
		$a = $c;
	}
	return $a;
}

function lcm($a, $b)
{
	return ($a*$b)/gcd($a, $b);
}

$max = 20;
$lcm = 1;

for($i=1; $i<=$max; $i++)
{
	$lcm = lcm($i, $lcm);
}

echo "lcm=$lcm\n";
?>