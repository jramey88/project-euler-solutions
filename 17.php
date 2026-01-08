<?php
/*

If the numbers 1 to 5 are written out in words: one, two, three, four, five, then there are 3 + 3 + 5 + 4 + 4 = 19 
letters used in total.

If all the numbers from 1 to 1000 (one thousand) inclusive were written out in words, how many letters would be used?

NOTE: Do not count spaces or hyphens. For example, 342 (three hundred and forty-two) contains 23 letters and 115
(one hundred and fifteen) contains 20 letters. The use of "and" when writing out numbers is in compliance with British usage.
*/

//wordify a segment of 3 digits
function wordify_segment($val)
{
	$string = "";
	$hundreds = intval($val/100);
	$tens = ($val%100 - $val%10)/10;
	$ones = $val%10;
	
	$ones_list = array("zero", "one", "two", "three", "four", "five", "six", "seven", "eight", "nine");
	$tens_list = array("", "ten", "twenty", "thirty", "forty", "fifty", "sixty", "seventy", "eighty", "ninety");
	$teens_list = array("ten", "eleven", "twelve", "thirteen", "forteen", "fifteen", "sixteen", "seventeen", "eightteen", "nineteen");
	
	if($hundreds>0)
	{
		$string .= $ones_list[$hundreds] ." hundred";
		if($tens>0 || $ones>0)
			$string .= " and ";
	}
	if($tens>1)
	{
		$string .= $tens_list[$tens];
		if($ones>0)
			$string .= "-".$ones_list[$ones];
	}
	else if($tens==1)
	{
		$string .= $teens_list[$ones];
	}
	else if($ones>0)
	{
		$string .= $ones_list[$ones];
	}
	
	return $string;
}

//wordify the whole number
function wordify($val)
{
	$val = abs(intval($val));
	$string = "";
	$powers = array("", "thousand", "million", "billion", "trillion", "quadrillion");
	$power = 0;
	
	while($val!=0)
	{
		$sub = $val%1000;
		$val = intval($val/1000);
		
		$words = wordify_segment($sub) ." ".$powers[$power];
		$power += 1;
		
		$string = $words ." ". $string;
	}
	
	return $string;
}

$min = 1;
$max = 1000;
$length = 0;

for($i=$min; $i<=$max; $i++)
{
	$words = wordify($i);
	//echo "$i = $words\n";
	$stripped = preg_replace("/[^a-z]/", "", $words);
	$length += strlen($stripped);
}

echo "$length\n";

?>