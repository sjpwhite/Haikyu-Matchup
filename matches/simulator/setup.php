<?php



function formatPlayers($players, $team) {
    $formattedPlayers = [];
    foreach($players as $player) {
        $player['position'] = strtolower($player['position']);
        $player['position'] = str_replace(' ', '', $player['position']);

        $player['team'] = $team;

        $formattedPlayers[$player['name']] = $player;
    }

    return $formattedPlayers;
}

function assignSectors($players) {
    $assignedSectors = [
        "setter" => [1],
        "outsidehitter" => [2, 5],
        "middleblocker" => [3, 6],
        "oppositehitter" => [4],
        "libero" => [7]
    ];

    foreach($players as &$player) {
        $position = $player['position'];

        $player['sector'] = array_shift($assignedSectors[$position]);
    }
    unset($player);
    return $players;
}

function validateRoster($players) {
    $positionValues = [
        "setter" => 0,
        "outsidehitter" => 0,
        "middleblocker" => 0,
        "oppositehitter" => 0,
        "libero" => 0
    ];

    $names = [];

    foreach($players as $player) {
        $position = str_replace(' ','', strtolower($player['position']));
        if(!isset($positionValues[$position])) {
            return false;
        }

        $positionValues[$position]++;

        if (in_array($player['name'], $names, true)) {
            return false;
        }
        $names[] = $player['name'];
    }

    if (
        $positionValues['setter'] === 1 &&
        $positionValues['outsidehitter'] === 2 &&
        $positionValues['middleblocker'] === 2 &&
        $positionValues['oppositehitter'] === 1 &&
        $positionValues['libero'] === 1
    ) {
        return true;
    }

    return false;
}


?>