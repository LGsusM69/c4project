<?php
    interface Strategy {

        public function getName(): string;

        public function getMove($board): int;
    }
?>