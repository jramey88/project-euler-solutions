/**

	Starting in the top left corner of a 2×2 grid, and only being able to move to the right and down,
	there are exactly 6 routes to the bottom right corner.

	How many such routes are there through a 20×20 grid?
*/

#include <stdio.h>

#define GRID_W 20
#define GRID_H 20

/*
	we'll be counting by nodes instead of grid squares
*/
long get_paths(int x, int y)
{
	if(x==GRID_W && y==GRID_H)
		return 1;
	
	if(x<0 || y<0 || x>GRID_W || y>GRID_H)	//current node out of range
		return 0;
	
	return get_paths(x+1, y) + get_paths(x, y+1);	//return neighbors path counts
}

int main(int argc, int argv)
{
	printf("there are %ld paths in a %d x %d grid\n", get_paths(0, 0), GRID_W, GRID_H);

	return 0;
}
