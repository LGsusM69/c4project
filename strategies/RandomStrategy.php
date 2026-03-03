<?php
    class RandomStrategy implements Strategy {

        public function getName(): string {
            return 'Random';
        }
        public function getMove($board): int {
            $validMoves = [];
            for($i = 0; $i < 7; $i++) {
                if(!$board->isColumnFull($i)) {
                    $validMoves[] = $i;
                }
            }
            return $validMoves[array_rand($validMoves)];
        }
    }
?>
