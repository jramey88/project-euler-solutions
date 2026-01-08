#include <stdio.h>

int num_divisors(long n)
{
	int count = 1;
	int i = 0;

	//printf("%ld: 1", n);
	
	for(i=2; i<=n; i++)
	{
		if(n%i == 0)
		{
			//printf(", %d", i);
			count++;
		}
	}
	
	//printf("\n");
	
	return count;
}

int sum(int n)
{
	return n*(n+1)/2;
}

int main()
{
	int max = 500;
	int periodic = 1000;
	long num = 0;
	int i = 0;
	int count;

	do
	{
		i++;
		num += i;
		count = num_divisors(num);

		if(i%periodic == 0)
			printf("processed up to %ld, has %d divisors\n", num, count);
	}while(count<=max);

	printf("\n%ld has %d divisors\n", num, count);

	return 0;
}
