/*
 * this is mixed C/C++
 * 
Summation of primes
Problem 10

The sum of the primes below 10 is 2 + 3 + 5 + 7 = 17.

Find the sum of all the primes below two million.
*/

#include <stdio.h>

bool is_prime(int n)
{
	for(int i=2; i*i<=n; i++)
	{
		if(n%i==0)
			return false;
	}
	return true;
}

int main(int argc, char *argv[])
{
	long sum = 0;
	int max = 2000000;
	
	for(int i=2; i<max; i++)
	{
		if(is_prime(i))
		{
			sum += i;
		}
	}
	
	printf("Sum of primes below %d is %ld\n", max, sum);
	
	return 0;
}