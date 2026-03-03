<?php

    require_once 'Board.php';
    class Game {

        private $gameId;
        private $board;
        private $strategy;
        private $currentTurn;

        public function __construct($gameId, $strategy) {
            $this->gameId = $gameId;
            $this->strategy = $strategy;
            $this->board = new Board();
            $this->currentTurn = 1;
        }

        public function toArray() {
            return [
                'gameId' => $this->gameId,
                'board' => $this->board->getGrid(),
                'strategy' => $this->strategy->getName(),
                'currentTurn' => $this->currentTurn
            ];
        }

        public function fromArray($data) {
            $strategy = new $data['strategy']();
            $game = new Game($data['gameId'], $strategy);
            $game->board->setGrid($data['board']);
        }
        public function getBoard() {
            return $this->board;
        }
        public function getCurrentTurn() {
            return $this->currentTurn;
        }
        public function setCurrentTurn($currentTurn) {
            $this->currentTurn = $currentTurn;
        }
        public function getStrategy() {
            return $this->strategy;
        }
        public function getGameId() {
            return $this->gameId;
        }
    }
?>