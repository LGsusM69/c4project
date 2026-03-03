<?php

    require_once '../utils/GameManager.php';
    require_once __DIR__ . '/../strategies/StrategyFactory.php';
    require_once __DIR__ . '/../strategies/Strategy.php';
    require_once __DIR__ . '/../strategies/RandomStrategy.php';
    require_once __DIR__ . '/../strategies/SmartStrategy.php';
    require_once __DIR__ . '/../models/Game.php';
    require_once __DIR__ . '/../models/Board.php';

    header('Content-Type: application/json');
    $validStrategies = ['Random', 'Smart'];
    $chosenStrategy = isset($_GET['strategy']) ? $_GET['strategy'] : null;
    $response = null;

    if ($chosenStrategy === null || $chosenStrategy === '') {
        // error: Strategy not specified
        $response = [
            'response' => false,
            'reason' => 'Strategy not specified'
        ];
        echo json_encode($response);
    } elseif (!in_array($chosenStrategy, $validStrategies)) {
        // error: Unknown strategy
        $response = [
            'response' => false,
            'reason' => 'Unknown strategy'
        ];
        echo json_encode($response);
    } else {
        $gameId = GameManager::createNewGame($chosenStrategy);
        $response = [
            'response' => true,
            'pid' => $gameId
        ];
        echo json_encode($response);
    }
?>
