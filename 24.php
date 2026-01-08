<?php
/**
Lexicographic permutations
Problem 24

A permutation is an ordered arrangement of objects.
For example, 3124 is one possible permutation of the digits 1, 2, 3 and 4. 
If all of the permutations are listed numerically or alphabetically, we call it lexicographic order.
The lexicographic permutations of 0, 1 and 2 are:

012   021   102   120   201   210

What is the millionth lexicographic permutation of the digits 0, 1, 2, 3, 4, 5, 6, 7, 8 and 9?

 */


//returns all permutations of a string
function perm($str)
{
	if(strlen($str)==1){
		return array($str);
	}elseif(strlen($str)==2){
		return array($str[0].$str[1],$str[1].$str[0]);
	}else{
		$permutations = array();
		$len = strlen($str);
		
		for($i=0; $i<$len; $i++){
			$head = $str[$i];
			$tail = substr($str, 0, $i).substr($str, $i+1);
			$perms = perm($tail);
			
			foreach($perms as $perm){
				$permutations[] = $head.$perm;
			}
		}
		
		return $permutations;
	}
}

$str = "0123456789";
$nth = 1000000;
$perms = perm($str);
echo "There are ".count($perms). " permutations\n";
echo "The {$nth}th permutation is ". $perms[$nth-1]."\n";