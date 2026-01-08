<?php 
/*
Largest prime factor
Problem 3

The prime factors of 13195 are 5, 7, 13 and 29.

What is the largest prime factor of the number 600851475143 ?
*/

$target = 600851475143;
//$target = 13195;
//$target = 100;

//return an array of all factors of an integer
function factor($n)
{
	$factors = array();
	
	//there's probably a better way to calculate factors, but this is the easiest for now
	for($i=2; $i<=$n; $i++)
	{
		if($n%$i==0)
		{
			$div = $n/$i;
			$factors[] = $i;
			$n = $div;
			$i--;
		}
	}
	
	return $factors;
}

$factors = factor($target);
print_r($factors);

echo "Max factor of $target is ".max($factors)."\n";
?>
