<?php
/* 
Largest palindrome product
Problem 4

A palindromic number reads the same both ways. The largest palindrome made from the product of two 2-digit numbers is 9009 = 91 × 99.

Find the largest palindrome made from the product of two 3-digit numbers.
*/

function is_palindrome($str)
{
	return $str==strrev($str);
}

$largest = 0;
$min = 100;
$max = 999;

for($x=$min; $x<=$max; $x++)
{
	for($y=$min; $y<=$max; $y++)
	{
		if(is_palindrome($x*$y))
		{
			if($x*$y > $largest)
			{
				$largest = $x*$y;
			}
		}
	}
}

echo "Largest palindrome is $largest\n";
?>