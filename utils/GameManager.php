<?php

    require_once __DIR__ . '/../models/Game.php';
    require_once __DIR__ . '/../strategies/StrategyFactory.php';
    class GameManager {
        private static $writable = "./../writable/";
        public static function createNewGame($chosenStrategy): string {
            $gameId = uniqid();
            $strategy = StrategyFactory::createStrategy($chosenStrategy);
            $game = new Game($gameId, $strategy);
            $gameData = $game->toArray();
            error_log("Hello from PHP");
            error_log(json_encode($gameData));
            error_log($gameId);
            self::saveGame($gameData);
            return $gameId;
        }
        private static function saveGame($gameData) {
            $gameId = $gameData['gameId'];
            $file = fopen(self::$writable . $gameId . ".json", "w");
            fwrite($file, json_encode($gameData));
            fclose($file);
        }
        public static function loadGame($gameId): ?Game {
            $file = @fopen(self::$writable . $gameId . ".json", "r");
            if (!$file) {return null;}
            $gameData = json_decode(fread($file, filesize(self::$writable . $gameId . ".json")), true);
            fclose($file);
            $strategy = StrategyFactory::createStrategy($gameData['strategy']);
            $game = new Game($gameId, $strategy);
            $game->getBoard()->setGrid($gameData['board']);
            return $game;
        }

        private static function deleteGame($gameId) {
            unlink(self::$writable . $gameId . ".json");
        }
        public static function play($move, $game) {
            require_once __DIR__ . '/../utils/WinChecker.php';
            if(($game->getBoard()->isColumnFull($move))) {
                return null;
            }
            error_log("Board before drop: " . json_encode($game->getBoard()->getGrid()));

            $cell = [$move, $game->getBoard()->dropDisc($move, $game->getCurrentTurn())];
            error_log("isnul: " . (($cell === null) ? 'true' : 'false'));
            error_log("cell value: " . json_encode($cell));
            $winningSequence =  WinChecker::checkWin($game->getBoard()->getGrid(), $cell);
            if(count($winningSequence) > 0) {
                $response = [
                    'response' => true,
                    'ack_move' => [
                        'slot' => $move,
                        'isWin' => true,
                        'isDraw' => false,
                        'row' => $winningSequence
                    ]
                ];
                self::deleteGame($game->getGameId());
                return $response;
            } elseif($game->getBoard()->isFull()) {
                $response = [
                    'response' => true,
                    'ack_move' => [
                        'slot' => '',
                        'isWin' => false,
                        'isDraw' => true,
                        'row' => []
                    ]
                ];
                self::deleteGame($game->getGameId());
                return $response;
            } else {
                $game->setCurrentTurn(($game->getCurrentTurn() == 1) ? 2 : 1);
                self::saveGame($game->toArray());
                $aiMove = $game->getStrategy()->getMove($game->getBoard());
                $cell = [$aiMove, $game->getBoard()->dropDisc($aiMove, $game->getCurrentTurn())];
                $winningSequence =  WinChecker::checkWin($game->getBoard()->getGrid(), $cell);
                if(count($winningSequence) > 0) {
                    $response = [
                        'response' => true,
                        'ack_move' => [
                            'slot' => $move,
                            'isWin' => false,
                            'isDraw' => false,
                            'row' => []
                        ],
                        'move' => [
                            'slot' => $aiMove,
                            'isWin' => true,
                            'isDraw' => false,
                            'row' => $winningSequence
                        ]
                    ];
                    self::deleteGame($game->getGameId());
                    return $response;
                } elseif ($game->getBoard()->isFull()) {
                    $response = [
                        'response' => true,
                        'ack_move' => [
                            'slot' => $move,
                            'isWin' => false,
                            'isDraw' => true,
                            'row' => []
                        ],
                        'move' => [
                            'slot' => $aiMove,
                            'isWin' => false,
                            'isDraw' => true,
                            'row' => []
                        ]
                    ];
                    self::deleteGame($game->getGameId());
                    return $response;
                } else {
                    $game->setCurrentTurn(($game->getCurrentTurn() == 1) ? 2 : 1);
                    self::saveGame($game->toArray());
                    $response = [
                        'response' => true,
                        'ack_move' => [
                            'slot' => $move,
                            'isWin' => false,
                            'isDraw' => false,
                            'row' => []
                        ],
                        'move' => [
                            'slot' => $aiMove,
                            'isWin' => false,
                            'isDraw' => false,
                            'row' => []
                        ]
                    ];
                    return $response;
                }
            }
        }
    }
?>