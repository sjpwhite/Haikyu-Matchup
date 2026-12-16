<?php



function getSetter($players) {
    $players = getActivePlayers($players);
    $setters = [];
    $r = rand(1, 100);
    if($GLOBALS['lastReceive'] === false) {
        return null;
    }
    foreach($players as $player) {
        if($GLOBALS['lastReceive']['receiver']['name'] === $player['name']) {
            continue;
        }
        if($GLOBALS['lastReceive']['receiver']['position'] === 'setter') {
            if($player['position'] !== 'setter') {
                $setters[] = $player;
            } else {
                continue;
            }
        } else {
            if($r > 5) {
                if($player['position'] === 'setter') {
                    $setters[] = $player;
                } else {
                    continue;
                }
            } else {
                if($player['position'] === 'setter') {
                    continue;
                } else {
                    $setters[] = $player;
                }
            }
        }
    }
    if(!empty($setters)) {
        return $setters[array_rand($setters)];
    }

    return null;
}

function getServer($players) {
    $players = getActivePlayers($players);
    foreach($players as $player) {
        if ($player['sector'] === 1 && $player['position'] !== 'libero') {
            return $player;
        }
    }
    return null;
}

function getReceiver($players) {
    $players = getActivePlayers($players);
    $receivers = [];

    if ($GLOBALS['lastSpike'] === false) {
        return null;
    }

    foreach ($players as $player) {
        if ($player['sector'] <= 3) {
            $receivers[] = $player;
        }
    }

    if (!empty($receivers)) {
        return $receivers[array_rand($receivers)];
    }

    return null;
}

function getBlocker($players) {
    $players = getActivePlayers($players);
    $blockers = [];
    if(!$GLOBALS['lastSpike']) {
        return null;
    }
    foreach($players as $player) {
        if ($player['sector'] > 3 && $player['position'] !== 'libero') {
            if ($player['position'] === 'middleblocker') {
                $blockers[] = $player;
                $blockers[] = $player;
            }
            $blockers[] = $player;
        }
    }

    if(!empty($blockers)) {
        return $blockers[array_rand($blockers)];
    }

    return null;
}

function getSpiker($players) {
    $players = getActivePlayers($players);
    $spikers = [];
    if($GLOBALS['lastSet'] === false) {
        return null;
    }
    foreach($players as $player) {
        if($GLOBALS['lastSet']['setter']['name'] === $player['name']) {
            continue;
        }
        if ($player['sector'] > 3 && $player['position'] !== 'libero') {
            $spikers[] = $player;
        }
    }

    if(!empty($spikers)) {
        return $spikers[array_rand($spikers)];
    }

    return null;
}

function getLibero($players) {
    foreach($players as $player) {
        if ($player['position'] === 'libero') {
            return $player;
        }
    }
    return null;
}

function rotate(&$players) {
    foreach($players as &$player) {
        if ($player['position'] === 'libero') {
            continue;
        }
        $player['sector'] = ($player['sector'] % 6) + 1;   
    }
    unset($player);
}


function getQuote($event, ...$args) {
    $quotes = $GLOBALS['quotes'][$event];

    return sprintf(
        $quotes[array_rand($quotes)],
        ...$args
    );
}

function getActivePlayers($players) {
    $activePlayers = [];
    $libero = getLibero($players);

    foreach ($players as $player) {
        if ($player['position'] === 'libero') {
            continue;
        }

        if (
            $libero !== null &&
            $player['position'] === 'middleblocker' &&
            $player['sector'] <= 3 &&
            ($player['sector'] !== 1 ||
            $GLOBALS['servingTeam'] !== $player['team'])
        ) {
            $libero['sector'] = $player['sector'];
            $activePlayers[$libero['name']] = $libero;
            $libero = null;
        } else {
            $activePlayers[$player['name']] = $player;
        }
    }

    return $activePlayers;
}


?>