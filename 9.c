/*
Special Pythagorean triplet
Problem 9

A Pythagorean triplet is a set of three natural numbers, a < b < c, for which,
a^2 + b^2 = c^2

For example, 3^2 + 4^2 = 9 + 16 = 25 = 5^2.

There exists exactly one Pythagorean triplet for which a + b + c = 1000.
Find the product abc.
*/

#include <stdio.h>

//this loops a, b, and c until the above conditions are met
void triplets(int *a, int *b, int *c, int max)
{
	printf("a=%d	b=%d	c=%d\n", *a, *b, *c);
	for(*a=0; *a<max; *a=*a+1)
	{
		for(*b=*a+1; *b<max; *b=*b+1)
		{
			for(*c=*b+1; *c<max; *c=*c+1)
			{
				if((*a**a + *b**b == *c**c) && (*a+*b+*c == max))
					return;
			}
		}
	}
}

int main(int argc, char *argv[])
{
	int a=0;
	int b=0;
	int c=0;
	int max=1000;

	triplets(&a, &b, &c, max);

	printf("a=%d	b=%d	c=%d	abc=%d\n", a, b, c, a*b*c);

	return 0;
}
