/*
 * Euler problem 18 AND 67
 * run on command line with an input file as the first parameter:
 * > ./18 some_data_file.txt
 */


#include <stdio.h>
#include <stdlib.h>

//macro to get max of 2 values
#define max(a,b) (a>=b)?a:b

/**
 * Gets the number of rows in a file that would make a triangular set of numbers
 * @param char* filename
 * @return 
 */
int num_rows(char *filename) {
	FILE *fptr;
	int rows = 0;
	int num;
	int i;
	int eof = 0;

	if (fptr = fopen(filename, "r")) {
		while (1) {
			for (i = 0; i < (rows + 1); i++) {
				if (fscanf(fptr, "%d", &num) != 1)
				{
					eof = 1;
					break;
				}

				//printf("%d ", num);
			}
			if(eof==1)
				break;
			
			//printf("\n");
			rows++;
		}

		fclose(fptr);
	}
	
	return rows;
}

int main(int argc, char *argv[]) {
	int **data;
	int rows = 0;
	int row=0, slot=0, r=0, l=0;
	int num = 0;
	FILE *fptr;

	if (argc > 1) {	//make sure a file is specified
		rows = num_rows(argv[1]);
		data = (int**)malloc(rows * sizeof(int*));	//initialize major array of rows
		
		if(!(fptr = fopen(argv[1], "r")))
		{
			printf("ERROR: couldn't open file %s", argv[1]);
			exit(0);
		}
		
		if(data==NULL)
		{
			printf("ERROR: couldn't allocate memory for data");
			exit(0);
		}
		
		//allocate and populate array of arrays of ints
		for(row=0; row<rows; row++)
		{
			//allocate memory for individual row
			data[row] = (int*)malloc((row+1)*sizeof(int));
			
			if(data[row]==NULL)
			{
				printf("ERROR: couldn't allocate memory for data row %d", row);
				exit(0);
			}
			
			//populate row
			for(slot=0; slot<(row+1); slot++)
			{
				fscanf(fptr, "%d", &num);
				data[row][slot] = num;
			}
		}
		
		fclose(fptr);
		
		//walk down rows and calculate max paths
		for(row=(rows-2); row>=0; row--)
		{
			for(slot=0; slot<(row+1); slot++)
			{
				r = data[row+1][slot+1];
				l = data[row+1][slot];
				num = max(l, r);	//get max of left and right cells
				data[row][slot] += num;	//add max lower cell onto current
			}
		}
		
		if(rows>0)
		{
			printf("max path weight: %d\n", data[0][0]);
			
			//free memory from each row
			for(row=0; row<rows; row++)
			{
				free(data[row]);
			}
			
			//free major array from memory
			free(data);
		}
		else
		{
			printf("no data\n");
		}
	}
}
