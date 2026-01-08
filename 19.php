<?php
/**
Euler #19

You are given the following information, but you may prefer to do some research for yourself.

    1 Jan 1900 was a Monday.
    Thirty days has September,
    April, June and November.
    All the rest have thirty-one,
    Saving February alone,
    Which has twenty-eight, rain or shine.
    And on leap years, twenty-nine.
    A leap year occurs on any year evenly divisible by 4, but not on a century unless it is divisible by 400.

How many Sundays fell on the first of the month during the twentieth century (1 Jan 1901 to 31 Dec 2000)?

 */

$month_days = array(31, 28, 31, 30, 31, 30, 31, 31, 31, 31, 30, 31);
$count = 0;

for($year=1901; $year<=2000; $year++){
	foreach(array('Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec') as $month){
		$date = strtotime("1 $month $year");
		$DoW = date('D', $date);
		
		$count += ($DoW=='Sun'?1:0);
	}
}

echo "There are $count Sundays\n";