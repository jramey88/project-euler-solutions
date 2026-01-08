<?php
/*
10001st prime
Problem 7

By listing the first six prime numbers: 2, 3, 5, 7, 11, and 13, we can see that the 6th prime is 13.

What is the 10 001st prime number?
*/

function is_prime($n)
{
	for($i=2; $i<=sqrt($n); $i++)
	{
		if($n%$i==0)
			return false;
	}
	return true;
}

$n = 0;
$n_max = 10001;
$i = 1;

while($n<$n_max)
{
	$i++;
	
	if(is_prime($i))
	{
		$n++;
	}
}

echo "prime #$n_max is $i\n";
?>