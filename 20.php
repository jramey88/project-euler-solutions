<?php
/*
 * Factorial Digit Sum
Problem 20

n! means n × (n − 1) × ... × 3 × 2 × 1

For example, 10! = 10 × 9 × ... × 3 × 2 × 1 = 3628800,
and the sum of the digits in the number 10! is 3 + 6 + 2 + 8 + 8 + 0 + 0 = 27.

Find the sum of the digits in the number 100!

 */

function factorial($val)
{
	$product = 1;
	
	for($i=2; $i<$val; $i++){
		$product = bcmul($product, $i);
	}
	
	return $product;
}

$i = 100;
$fact = factorial($i);
$sum = array_sum(str_split($fact));
echo "Sum of $i! is $sum\n";
