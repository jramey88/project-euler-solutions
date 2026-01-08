<?php
/**
Euler #16

2^15 = 32768 and the sum of its digits is 3 + 2 + 7 + 6 + 8 = 26.

What is the sum of the digits of the number 2^1000?

 */
$result = gmp_strval(gmp_pow("2", 1000));
$sum = 0;

for($i=0; $i<strlen($result); $i++){
	$c = substr($result, $i, 1);
	$sum += $c;
}

echo "$sum\n";