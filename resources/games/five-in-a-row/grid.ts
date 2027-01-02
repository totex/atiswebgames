
// class Cell {

//     private x: number;
//     private y: number;

//     constructor(x : number, y : number) {
//         this.x = x;
//         this.y = y;
//     }

//     setX(x: number): void {
//         this.x = x;
//     }

//     setY(y: number): void {
//         this.y = y;
//     }

// }


export class Grid {

    // private cells: Cell[][];
    private grid: number[][];
    private GRID_WIDTH = 32;
    private GRID_HEIGHT = 32;

    constructor() {
        this.grid = this.create();
    }

    create(): number[][] {
        const grid: number[][] = [];
        for (let y = 0; y < this.GRID_HEIGHT; y++) {
            grid[y] = [];
            for (let x = 0; x < this.GRID_WIDTH; x++) {
                grid[y][x] = 0;
            }
        }
        return grid;
    }

    getCellValue(x: number, y: number): number | null {
        return this.grid[y][x] || null;
    }

    setCellValue(x: number, y: number, value: number): void {
        this.grid[y][x] = value;
    }

    isWithinBounds(x: number, y: number): boolean {
        return x >= 0 && x < this.GRID_WIDTH && y >= 0 && y < this.GRID_HEIGHT;
    }
}