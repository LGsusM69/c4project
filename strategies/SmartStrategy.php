<?php
    class SmartStrategy implements Strategy {

        public function getName(): string {
            return 'Smart';
        }
        public function getMove($board): int {
            return 0;
        }
    }
?>