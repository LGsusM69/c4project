<?php
    header('Content-Type: application/json');
    $width = 7;
    $height = 6;
    $strategies = ["Random", "Smart"];
    $info = [
        "width" => $width, "height" => $height, "strategies" => $strategies
    ];
    echo json_encode($info);
?>