<?php
/*
Names scores
Problem 22

Using names.txt (https://projecteuler.net/project/resources/p022_names.txt), a 46K text file containing over five-thousand first names, begin by sorting it into alphabetical order. Then working out the alphabetical value for each name, multiply this value by its alphabetical position in the list to obtain a name score.

For example, when the list is sorted into alphabetical order, COLIN, which is worth 3 + 15 + 12 + 9 + 14 = 53, is the 938th name in the list. So, COLIN would obtain a score of 938 × 53 = 49714.

What is the total of all the name scores in the file?

 */

function name_score($name)
{
	$score = 0;
	$l = strlen($name);
	$A = ord("A")-1;
	
	for($i=0; $i<$l; $i++){
		$score += ord($name[$i])-$A;
	}
	
	return $score;
}

$fname = "p022_names.txt";
$names = array();
$total = 0;

if($fptr = fopen($fname, "r")){
	while($row = fgetcsv($fptr)){
		$names += $row;
	}
	
	sort($names);
	$i=1;
	
	foreach($names as $name){
		$total += name_score($name) * $i++;
	}
	
	fclose($fptr);
}

echo "total name score: $total\n";
