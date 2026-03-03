<?php
    class Board {
        private $grid;
        private $rows;
        private $columns;

        public function __construct() {
            $this->rows = 6;
            $this->columns = 7;
            $this->grid = [
                [0, 0, 0, 0, 0, 0, 0],
                [0, 0, 0, 0, 0, 0, 0],
                [0, 0, 0, 0, 0, 0, 0],
                [0, 0, 0, 0, 0, 0, 0],
                [0, 0, 0, 0, 0, 0, 0],
                [0, 0, 0, 0, 0, 0, 0]
            ];
        }
        public function dropDisc($column, $player): int {
            for($i = $this->rows - 1; $i >= 0; $i--) {
                if ($this->grid[$i][$column] == 0) {
                    $this->grid[$i][$column] = $player;
                    //returns the row where the disc was dropped
                    error_log("Disc dropped at row: " . $i);
                    return $i;
                }
            }
            throw new Exception("Board is full");
        }

        public function getCell($row, $column) {
            return $this->grid[$row][$column];
        }

        public function isFull() {
            $validMoves = $this->getValidMoves();
            if (count($validMoves) == 0) {
                return true;
            }
            return false;
        }

        public function isColumnFull($column) {
            $validMoves = $this->getValidMoves();
            if (in_array($column, $validMoves)) {
                return false;
            }
            return true;
        }

        public function reset() {
            for($i = 0; $i < $this->rows; $i++) {
                for($j = 0; $j < $this->columns; $j++) {
                    $this->grid[$i][$j] = 0;
                }
            }
        }

        public function getValidMoves() {
            $validMoves = [];
            for ($i = 0; $i < $this->columns; $i++) {
                if ($this->grid[0][$i] == 0) {
                    $validMoves[] = $i;
                }
            }
            return $validMoves;
        }

        public function getGrid() {
            return $this->grid;
        }

        public function setGrid($grid) {
            $this->grid = $grid;
        }
    }

?>