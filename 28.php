<?php
/**
 * Number spiral diagonals
Problem 28

Starting with the number 1 and moving to the right in a clockwise direction a 5 by 5 spiral is formed as follows:

21 22 23 24 25
20  7  8  9 10
19  6  1  2 11
18  5  4  3 12
17 16 15 14 13

It can be verified that the sum of the numbers on the diagonals is 101.

What is the sum of the numbers on the diagonals in a 1001 by 1001 spiral formed in the same way?

 */


function generate_grid($size)
{
	$grid = array(array(1));
	$curr = 2;
	$x = $y = 0;
	
	if(!is_int($size) || $size%2==0 || $size<1){
		echo "ERROR: invalid grid size $size\n";
		return false;
	}
	
	for($i=1; $i<=$size; $i+=2){
		$i2 = round($i/2, 0, PHP_ROUND_HALF_DOWN);
		//echo "i=$i, i2=$i2\n";
		$x = $i2;
		$y = 1-$i2;
		
		for($j=0; $j<$i-1; $j++, $y++, ++$curr){	//down on right
			//echo "DR ($x, $y) = $curr\n";
			$grid[$y][$x] = $curr;
		}
		$y--;
		$x--;
		
		for($j=0; $j<$i-1; $j++, $x--, ++$curr){	//left on bottom
			//echo "LB ($x, $y) = $curr\n";
			$grid[$y][$x] = $curr;
		}
		$x++;
		$y--;
		
		for($j=0; $j<$i-1; $j++, $y--, ++$curr){	//up on left
			//echo "UL ($x, $y) = $curr\n";
			$grid[$y][$x] = $curr;
		}
		$y++;
		$x++;
		
		for($j=0; $j<$i-1; $j++, $x++, ++$curr){	//right on top
			//echo "RT ($x, $y) = $curr\n";
			$grid[$y][$x] = $curr;
		}
	}
	
	sort_grid($grid);
	
	return $grid;
}

function sort_grid(&$grid)
{
	foreach($grid as &$row){
		ksort($row);
	}
	ksort($grid);
}

function add_diagonals($grid)
{
	$size = count($grid);
	$max = round($size/2, 0, PHP_ROUND_HALF_DOWN);
	$min = 0-$max;
	$count = 0;
	
	for($i=$min, $_i=$max; $i<=$max; $i++, $_i--){
		$count += $grid[$i][$i] + ($i!=$_i ? $grid[$_i][$i] : 0);
	}
	
	return $count;
}

$grid = generate_grid(1001);
$diag = add_diagonals($grid);

echo "diagonal sum = $diag\n";
