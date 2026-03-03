<?php

    header('Content-Type: application/json');

    $gameId = isset($_GET['pid']) ? $_GET['pid'] : null;
    $playerMove = isset($_GET['move']) ? $_GET['move'] : null;

    if($gameId === null || $gameId === '') {
        $response = [
            'response' => false,
            'reason' => 'Pid not specified'
        ];
        echo json_encode($response);
    } elseIf($playerMove === null || $playerMove === '') {
      $response = [
          'response' => false,
          'reason' => 'Move not specified'
      ];
      echo json_encode($response);
    } else {
        require_once __DIR__ . '/../models/Game.php';
        require_once __DIR__ . '/../utils/GameManager.php';

        $game = GameManager::loadGame($gameId);
        if($game === null) {
            $response = [
                'response' => false,
                'reason' => 'Unknown pid'
            ];
            echo json_encode($response);
        } elseif(($playerMove < 0) || ($playerMove > 6)) {
            $response = [
                'response' => false,
                'reason' => `Invalid slot, $playerMove`
            ];
        } else {
            $response = GameManager::play($playerMove, $game);
            echo json_encode($response);
        }
    }