<?php

    require_once 'Strategy.php';
    require_once 'RandomStrategy.php';
    require_once 'SmartStrategy.php';
    class StrategyFactory {

        public static function createStrategy($chosenStrategy): Strategy {
            $strategy = ($chosenStrategy == 'Smart')
                ? new SmartStrategy() : new RandomStrategy();
            return $strategy;
        }
    }
?>