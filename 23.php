<?php
/**
Non-abundant sums
Problem 23

A perfect number is a number for which the sum of its proper divisors is exactly equal to the number. For example, the sum of the proper divisors of 28 would be 1 + 2 + 4 + 7 + 14 = 28, which means that 28 is a perfect number.

A number n is called deficient if the sum of its proper divisors is less than n and it is called abundant if this sum exceeds n.

As 12 is the smallest abundant number, 1 + 2 + 3 + 4 + 6 = 16, the smallest number that can be written as the sum of two abundant numbers is 24. By mathematical analysis, it can be shown that all integers greater than 28123 can be written as the sum of two abundant numbers. However, this upper limit cannot be reduced any further by analysis even though it is known that the greatest number that cannot be expressed as the sum of two abundant numbers is less than this limit.

Find the sum of all the positive integers which cannot be written as the sum of two abundant numbers.
*/


function get_divisors($num)
{
	$divs = array(1);
	
	for($i=2, $max=$num/2; $i<=$max; $i++){
		if($num%$i==0){
			$divs[] = $i;
		}
	}
	
	return $divs;
}

function sum_non_abundants($abundants, $max){
	$sum = 0;
	$length = count($abundants);
	$nums = range(1, $max);
	
	for($i=0; $i<$length; $i++){
		$a = $abundants[$i];
		for($j=0; $j<$length; $j++){
			$b = $abundants[$j];
			unset($nums[$a+$b-1]);
		}
	}
	
	return array_sum($nums);
}

$max = 28123;
$abundant_numbers = array();

for($i=1; $i<=$max; $i++){
	if(array_sum(get_divisors($i))>$i){
		$abundant_numbers[] = $i;
	}
}
echo "generated abundant number pool\n";
$sum = sum_non_abundants($abundant_numbers, $max);
echo "sum: $sum\n";
