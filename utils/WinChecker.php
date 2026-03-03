<?php
    class WinChecker {
        public static function checkWin($grid, $slot) {
            //error_log(`calamardo $slot`);
            $disc = $grid[$slot[1]][$slot[0]];

            $winningSequence = [];
            $sequenceLength = 1;
            //check horizontal win
            $columnIndex = $slot[0];
            while(1 === 1) {
                $columnIndex = $columnIndex + 6;
                $columnIndex = $columnIndex % 7;
                if($grid[$slot[1]][$columnIndex] != $disc) {break;}
            }
            $columnIndex = ($columnIndex +8) % 7;
            $winningSequence[] = $columnIndex;
            $winningSequence[] = $slot[1];
            for($i = 0; $i < 3; $i++) {
                $columnIndex = ($columnIndex + 8) % 7;
                if($grid[$slot[1]][$columnIndex] != $disc) {break;}
                $winningSequence[] = $columnIndex;
                $winningSequence[] = $slot[1];
                $sequenceLength++;
            }
            if($sequenceLength >= 4) {
                return $winningSequence;
            }
            $winningSequence = [];

            $sequenceLength = 1;
            //check vertical win
            $rowIndex = $slot[1];
            while(1 === 1) {
                $rowIndex = $rowIndex + 5;
                $rowIndex = $rowIndex % 6;
                if($grid[$rowIndex][$slot[0]] != $disc) {break;}
            }
            $rowIndex = ($rowIndex + 1) % 6;
            $winningSequence[] = $slot[0];
            $winningSequence[] = $rowIndex;
            for($i = 0; $i < 3; $i++) {
                $rowIndex = ($rowIndex + 1) % 6;
                if($grid[$rowIndex][$slot[0]] != $disc) {break;}
                $winningSequence[] = $slot[0];
                $winningSequence[] = $rowIndex;
                $sequenceLength++;
            }
            if($sequenceLength >= 4) {
                return $winningSequence;
            }
            $winningSequence = [];

            //check first diagonal
            $sequenceLength = 1;
            $columnIndex = $slot[0];
            $rowIndex = $slot[1];
            while($columnIndex > 0 && $rowIndex > 0) {
                $columnIndex = $columnIndex - 1;
                $rowIndex = $rowIndex - 1;
                if($grid[$rowIndex][$columnIndex] ===$disc) {$sequenceLength++; }
                else {break;}
            }
            $winningSequence[] = $columnIndex;
            $winningSequence[] = $rowIndex;
            $columnIndex = $slot[0];
            $rowIndex = $slot[1];
            while($columnIndex < 6 && $rowIndex < 5) {
                $columnIndex = $columnIndex + 1;
                $rowIndex = $rowIndex + 1;
                if($grid[$rowIndex][$columnIndex] ===$disc) {
                    $winningSequence[] = $columnIndex;
                    $winningSequence[] = $rowIndex;
                    $sequenceLength++;
                }
                else {break;}
            }
            if($sequenceLength >= 4) {return $winningSequence;}
            $winningSequence = [];

            //check second diagonal
            $sequenceLength = 1;
            $columnIndex = $slot[0];
            $rowIndex = $slot[1];
            while($columnIndex > 0 && $rowIndex < 5) {
                $columnIndex = $columnIndex - 1;
                $rowIndex = $rowIndex + 1;
                if($grid[$rowIndex][$columnIndex] ===$disc) {$sequenceLength++; }
                else {break;}
            }
            $winningSequence[] = $columnIndex;
            $winningSequence[] = $rowIndex;
            $columnIndex = $slot[0];
            $rowIndex = $slot[1];
            while($columnIndex < 6 && $rowIndex > 0) {
                $columnIndex = $columnIndex + 1;
                $rowIndex = $rowIndex - 1;
                if($grid[$rowIndex][$columnIndex] ===$disc) {
                    $winningSequence[] = $columnIndex;
                    $winningSequence[] = $rowIndex;
                    $sequenceLength++;
                }
                else {break;}
            }
            if($sequenceLength >= 4) {return $winningSequence;}
            $winningSequence = [];

            return $winningSequence; // Returns empty array if no win
        }
    }
?>