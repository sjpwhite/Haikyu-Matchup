<?php

$quotes = [
    "serveAces" => [
        "%1\$s blasts the ball past %4\$s's defense with their serve.",
        "That serve could've left orbit.. Service Ace from %1\$s!",
        'A tremor shakes the pandemonium with that service ace from %1$s!',
        "%1\$s gets a point right off the serve! I don't think %4\$s could've done much about that."
    ],
    "serveErrors" => [
        'Ahhh! Missed the court just by an inch, %1$s misses their serve.',
        "Seems like %1\$s forgot to bring their glasses, %4\$s's point.",
        'Slip-up from %1$s, serve went out of bounds.'
    ],
    "receive" => [
        '%4$s wont be getting past %1$s that easy, a nice receive goes towards the setter.',
        '%1$s single-handedly holding down the fort for %3$s with that last receive.',
        'A near-collision averted, %1$s jumps over their teammate and gets the ball in the air!'
    ],
    "receiveErrors" => [
        '%1$s misjudges the ball completely! Another point for %4$s.',
        "That ball slipped right through %1\$s's defense!",
        '%1$s was caught completely off guard by %2$s!'
    ],
    "assists" => [
        "A beautiful set crosses %3\$s's side of the court, %1\$s seems to be demanding a point here.",
        '%1$s delivers a beautifully timed set, giving %2$s the perfect opportunity to strike!',
        'With pinpoint precision, %1$s sends the ball towards an approaching %2$s!',
        '%1$s spots an opening in the defense of %4$s and sets %2$s up for the attack!'
    ],
    "setErrors" => [
        'A miscommunication on the court! %1$s fails to deliver the set.',
        "Not quite what %2\$s was hoping for from %1\$s!",
        'An unfortunate mistake from %1$s brings an end to the rally.'
    ],
    "spikePoints" => [
        "Just when you thought he couldn't get any better, %1\$s asserts his dominance with that last spike!",
        "%1\$s smashes it onto %4\$s's court with the help of %2\$s.",
        "Another point for %3\$s! %1\$s doesn't seem to be slowing down anytime soon.",
        'The man, the myth; The legendary %1$s of %3$s, scores another!'
    ],
    "spikeErrors" => [
        'All that power and nowhere to put it! %1$s sends the ball out of bounds.',
        "%2\$s couldn't have asked for a worse finish to that set from %1\$s.",
        'The entire crowd holds its breath as %1$s sends the ball straight into the net!'
    ],
    "killBlocks" => [
        '%1$s stopped %2$s in his tracks!',
        "%2\$s's attempt was put to an end by %1\$s!",
        '%1$s made quick work of %2$s',
        '%1$s read %2$s like a book!'
    ],
    "blockErrors" => [
        '%2$s deliberately targets the hands of %1$s, sending the ball out of bounds!',
        "A clever attack from %2\$s! The ball deflects off %1\$s's fingertips and flies beyond the court.",
        '%1$s gets a touch on the ball, but it sails into the stands! Another point for %4$s.'
    ]
];


function spike($player, $set) {
    $oppTeam = ($player['team'] === 1) ? 2 : 1;
    if (!$set) {
        return false;
    } else {
        echo getQuote('assists',
            $set['name'],
            $player['name'],
            $GLOBALS['teams'][$player['team']]['team_name'],
            $GLOBALS['teams'][$oppTeam]['team_name']
        ) . "\n\n";

        $spikeChance = 
                $player['technique'] * 0.35 +
				$player['game_sense'] * 0.3 +
				$player['speed'] * 0.2 +
				$player['jump'] * 0.15 -
				$player['power'] * 0.15 +
				$set['setValue'] * 0.15;

        $spikeChance *= staminaChanceMultiplier($player);
        $spikeChance = min(99, $spikeChance);
        $r = rand(1, 100);

        if ($r > $spikeChance) {
            echo getQuote('spikeErrors', $player['name'], $set['name'], 
                $GLOBALS['teams'][$player['team']]['team_name'], 
                $GLOBALS['teams'][$oppTeam]['team_name']) . "\n\n";
            $GLOBALS['teams'][$oppTeam]['score']++;
            $GLOBALS['lastPointWinner'] = $oppTeam;
            $GLOBALS['pointScored'] = true;
            addPerformance($player, 'spikeErrors');
            addPerformance($player, 'spikeAttempts');
            staminaDegrade($player);
            return false;
        } else {
            $spikeValue = $player['technique'] * 0.3 +
                $player['power'] * 0.25 +
                $player['game_sense'] * 0.25 +
                $player['speed'] * 0.15 +
                $player['jump'] * 0.15 +
                $set['setValue'] * 0.55;

            $spikeValue *= staminaValueMultiplier($player);
            addPerformance($player, 'spikeAttempts');
            staminaDegrade($player);
            return [
                "spikeValue" => $spikeValue,
                "team" => $player['team'],
                "name" => $player['name'],
                "type" => "spike",
                "spiker" => $player,
                "setter" => $set['setter']
            ];
        }
    }
}

function block($player, $spike) {
    $oppTeam = ($player['team'] === 1) ? 2 : 1;
    if ($spike === false) {
        return false;
    } elseif ($spike['type'] === 'serve') {
        return false;
    } else {
        $blockValue = 
            $player['game_sense'] * 0.3 +
            $player['block'] * 0.3 +
            $player['technique'] * 0.2 +
            $player['speed'] * 0.1 +
            $player['jump'] * 0.1;

        $blockValue *= staminaValueMultiplier($player);

        $blockChance = ($blockValue / $spike['spikeValue']) * 0.35;

        staminaDegrade($player);

        $errorRoll = rand(1, (int) (
            ($player['technique'] +
            $player['game_sense'] +
            $player['block']) / 3
        ));

        $r = rand(1, 100) / 100;

        if ($errorRoll === 1) {

            echo getQuote('blockErrors', $player['name'], $spike['name'], 
                $GLOBALS['teams'][$player['team']]['team_name'], 
                $GLOBALS['teams'][$oppTeam]['team_name']) . "\n\n";

            $GLOBALS['pointScored'] = true;
            $GLOBALS['teams'][$oppTeam]['score']++;
            $GLOBALS['lastPointWinner'] = $oppTeam;
            addPerformance($player, 'blockErrors');
            addPerformance($player, 'blockAttempts');
            addPerformance($spike['spiker'], 'spikePoints');
            addPerformance($spike['setter'], 'assists');

            return false;
        } elseif ($blockChance >= $r) {
            echo getQuote('killBlocks', $player['name'], $spike['name'], 
                $GLOBALS['teams'][$player['team']]['team_name'], 
                $GLOBALS['teams'][$oppTeam]['team_name']) . "\n\n";
                
            
            $GLOBALS['teams'][$player['team']]['score']++;
            $GLOBALS['lastPointWinner'] = $player['team'];
            $GLOBALS['pointScored'] = true;
            addPerformance($player, 'killBlocks');
            addPerformance($player, 'blockAttempts');
            return false;
        } else {
            addPerformance($player, 'blockAttempts');
            return true;
        };
    }
}

function receive($player, $spike) {
    if (!$GLOBALS['lastBlock']) {
        return false;
    } elseif (!$spike) {
        return false;
    } else {
        $oppTeam = ($player['team'] === 1) ? 2 : 1;
        
        $receiveValue =
            $player['receive'] * 0.3 +
            $player['game_sense'] * 0.3 +
            $player['technique'] * 0.2 +
            $player['speed'] * 0.2;

        $receiveValue *= staminaValueMultiplier($player);
        staminaDegrade($player);
        
        $receiveChance = ($receiveValue / $spike['spikeValue']) *
                 (rand($player['game_sense'], 100) / 100);
        $r = rand(1, 100) / 100;
        
        if ($receiveChance >= $r && rand(1, $player['receive']) !== 1) {

            echo getQuote('receive', 
                $player['name'],
                $spike['name'], 
                $GLOBALS['teams'][$player['team']]['team_name'], 
                $GLOBALS['teams'][$oppTeam]['team_name']) . "\n\n";

            addPerformance($player, 'receives');
            addPerformance($player, 'receiveAttempts');
            return [
                "receiveValue" => $receiveValue,
                "name" => $player['name'],
                "receiver" => $player
            ];
        } else {
            if ($spike['type'] === 'serve') {

                echo getQuote('serveAces',
                    $spike['name'],
                    $player['name'],
                    $GLOBALS['teams'][$oppTeam]['team_name'],
                    $GLOBALS['teams'][$player['team']]['team_name']
                ) . "\n\n";

                addPerformance($spike['spiker'], 'serveAces');
                addPerformance($player, 'receiveErrors');
                addPerformance($player, 'receiveAttempts');
            } else {

                echo getQuote('receiveErrors',
                    $player['name'],
                    $spike['name'],
                    $GLOBALS['teams'][$player['team']]['team_name'],
                    $GLOBALS['teams'][$oppTeam]['team_name']
                ) . "\n\n";

                echo getQuote('spikePoints',
                    $spike['name'],
                    $spike['setter']['name'],
                    $GLOBALS['teams'][$oppTeam]['team_name'],
                    $GLOBALS['teams'][$player['team']]['team_name']
                ) . "\n\n";

                addPerformance($spike['spiker'], 'spikePoints');
                addPerformance($spike['setter'], 'assists');
                addPerformance($player, 'receiveErrors');
                addPerformance($player, 'receiveAttempts');
            }
            $GLOBALS['teams'][$oppTeam]['score']++;
            $GLOBALS['lastPointWinner'] = $oppTeam;
            $GLOBALS['pointScored'] = true;
            return false;
        }
    }
}

function set($player, $receive) {
    $oppTeam = ($player['team'] === 1) ? 2 : 1;
    if(!$receive) {
        return false;
    } else {
        $setChance = ($player['technique'] * 0.8 +
			  $player['setting'] * 0.2 +
			  $player['game_sense'] * 0.05) *
			 ($receive['receiveValue'] / 65);

        $setChance *= staminaChanceMultiplier($player);
        $setChance = min(99, $setChance);

        $r = rand(1, 100);

        if ($r > $setChance) {

            echo getQuote('setErrors',
                    $player['name'],
                    $receive['name'],
                    $GLOBALS['teams'][$player['team']]['team_name'],
                    $GLOBALS['teams'][$oppTeam]['team_name'],
                ) . "\n\n";

            $GLOBALS['teams'][$oppTeam]['score']++;
            $GLOBALS['pointScored'] = true;
            $GLOBALS['lastPointWinner'] = $oppTeam;

            addPerformance($player, 'setErrors');
            addPerformance($player, 'setAttempts');
            staminaDegrade($player, 'set');

            return false;
        } else {

            $setValue =
                $player['technique'] * 0.35 +
                $player['setting'] * 0.3 +
                $player['game_sense'] * 0.2 +
                $player['speed'] * 0.1 +
                $player['jump'] * 0.05 +
                $receive['receiveValue'] * 0.25;

            $setValue *= staminaValueMultiplier($player);
            staminaDegrade($player, 'set');

            addPerformance($player, 'setAttempts');

            return [
                "setValue" => $setValue,
                "name" => $player['name'],
                "setter" => $player
            ];
        }
    }
}

function serve($player) {
    $oppTeam = ($player['team'] === 1) ? 2 : 1;

    $serveFail = max((($player['technique'] * $player['serve']) / max(1, $player['power'])), 3);

    if ($player['power'] - $player['technique'] >= 5) {
        $serveFail /= rand($player['power'] - $player['technique'], 100);
    } else {
        $serveFail /= rand(1, 100);
    }

    $serveFail *= staminaChanceMultiplier($player);

    if (rand(1, 100) <= ($serveFail >= 0.8 ? 98 : 3)) {
        $serveValue =
            $player['serve'] * 0.6 +
            $player['power'] * 0.2 +
            $player['technique'] * 0.2;

        $serveValue *= staminaValueMultiplier($player);
        staminaDegrade($player);
        addPerformance($player, 'serveAttempts');

        return [
            "spikeValue" => $serveValue,
            "team" => $player['team'],
            "name" => $player['name'],
            "type" => "serve",
            "spiker" => $player
        ];
    } else {

        echo getQuote('serveErrors', $player['name'], '', 
            $GLOBALS['teams'][$player['team']]['team_name'], 
            $GLOBALS['teams'][$oppTeam]['team_name']) . "\n\n";

        $GLOBALS['teams'][$oppTeam]['score']++;
        $GLOBALS['pointScored'] = true;
        $GLOBALS['lastPointWinner'] = $oppTeam;

        addPerformance($player, 'serveErrors');
        addPerformance($player, 'serveAttempts');
        staminaDegrade($player);
        return false;
    }
}

function addPerformance($player, $stat) {
    $GLOBALS['teams'][$player['team']]
        ['players'][$player['name']]
        ['performance'][$stat]++;
}

function staminaDegrade($player, $action = null) {
    $cost = ($action === 'set') ? 0.1 : 0.5;

    $pStamina = &$GLOBALS['teams'][$player['team']]
                ['players'][$player['name']]['stamina'];
    $pStamina = max(1, $pStamina - $cost);
}

function staminaValueMultiplier($player) {
    $fatigueChance = min(50, 15 * (1.6 ** ((55 - $player['stamina']) / 8)));
    return (rand(1, 10000) <= $fatigueChance * 100) ? 0.95 : 1;
}

function staminaChanceMultiplier($player) {
    return 0.8 + ($player['stamina'] / 500);
}

?>