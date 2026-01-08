#include <stdio.h>

int collatz(long n, int output)
{
	int length = 1;
	
	if(output==1)
		printf("%li", n);

	while(n!=1)
	{
		if(n%2==0)
		{
			n = n/2;	
		}
		else
		{
			n = 3*n + 1;
		}
		length++;
		
		if(output==1)
			printf("\t%li", n);
	}
	
	if(output==1)
		printf("\tlength: %d\n", length);
	return length;
}

int main()
{
	long max_length = 0;
	long max_i = 1;
	int end = 1000000;
	int length;
	long i;
	//end = 10;
	for(i=1; i<=end; i++)
	{
		length = collatz(i, 0);
		
		if(length>max_length)
		{
			printf("%li is longer than %li\n", i, max_length);
			max_i = i;
			max_length = length;
		}

		if(i%10000==0)
			printf("processing %li\n", i);
	}


	printf("max Collatz sequence under %d starts with %li\n", end, max_i);
	collatz(max_i, 1);
	//collatz(837799, 1);
	return 0;
}
