<?php

require_once __DIR__ . '/../../includes/get_session.php';

if(!isset($_SESSION['user_id'])) {
    http_response_code(401);
    exit;
}

if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

// $testing = in_array('--testing', $argv ?? [], true);

// if($testing) {
//     ob_start();
// }

require_once __DIR__ . '/actions.php';
require_once __DIR__ . '/selection.php';
require_once __DIR__ . '/statistics.php';
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/setup.php';

$matchPost = file_get_contents("php://input");
$matchJSON = json_decode($matchPost, true);

if  (
    !is_array($matchJSON) ||
    !isset($matchJSON['team1id']) ||
    !isset($matchJSON['team2id'])
    ) 
{
    http_response_code(400);
    exit;
}

$team1ID = filter_var(
    $matchJSON['team1id'],
    FILTER_VALIDATE_INT);
$team2ID = filter_var(
    $matchJSON['team2id'],
    FILTER_VALIDATE_INT);

if (
    $team1ID === false ||
    $team2ID === false ||
    $team1ID < 1 ||
    $team2ID < 1 ||
    $team1ID === $team2ID
) {
    http_response_code(400);
    exit;
}

$teamQuery = $pdo->prepare(
    "SELECT *
    FROM teams
    WHERE team_id = :id"
);

$charQuery = $pdo->prepare(
    "SELECT characters.*
    FROM characters
    JOIN team_characters
    ON characters.char_id = team_characters.char_id
    WHERE team_characters.team_id = :id"
);

$teamQuery->bindValue(":id", $team1ID);
$teamQuery->execute();

$team1 = $teamQuery->fetch(PDO::FETCH_ASSOC);

$charQuery->bindValue(":id", $team1ID);
$charQuery->execute();

$team1players = $charQuery->fetchAll(PDO::FETCH_ASSOC);

$teamQuery->bindValue(":id", $team2ID);
$teamQuery->execute();

$team2 = $teamQuery->fetch(PDO::FETCH_ASSOC);

$charQuery->bindValue(":id", $team2ID);
$charQuery->execute();

$team2players = $charQuery->fetchAll(PDO::FETCH_ASSOC);

if(!$team1 || !$team2) {
    http_response_code(404);
    exit;
}

if(!validateRoster($team1players)) {
    error_log("Team 1 has an invalid roster.");
    http_response_code(422);
    exit;
}

if(!validateRoster($team2players)) {
    error_log("Team 2 has an invalid roster.");
    http_response_code(422);
    exit;
}

if(
    ((int) $team1['user_id'] !== (int) $_SESSION['user_id'] && (int) $team1['user_id'] !== 2) ||
    ((int) $team2['user_id'] !== (int) $_SESSION['user_id'] && (int) $team2['user_id'] !== 2)
    ) {
        http_response_code(403);
        exit;
    }

    ob_start();

$team1players = formatPlayers($team1players, 1);
$team2players = formatPlayers($team2players, 2);

$team1players = assignSectors($team1players);
$team2players = assignSectors($team2players);


$teams = [
    1 => [
        "team_name" => $team1['team_name'],
        "team_id" => $team1['team_id'],
        "team_color" => $team1['color'],
        "score" => 0,
        "sets" => 0,
        "players" => $team1players
    ],
    2 => [
        "team_name" => $team2['team_name'],
        "team_id" => $team2['team_id'],
        "team_color" => $team2['color'],
        "score" => 0,
        "sets" => 0,
        "players" => $team2players
    ],
];

foreach ($teams as &$team) {
    foreach ($team['players'] as &$player) {
        $player['performance'] = [
            "serveAces" => 0,
            "receives" => 0,
            "assists" => 0,
            "spikePoints" => 0,
            "killBlocks" => 0,

            "serveErrors" => 0,
            "receiveErrors" => 0,
            "setErrors" => 0,
            "spikeErrors" => 0,
            "blockErrors" => 0,

            "overallGrade" => 0,

            "serveAttempts" => 0,
            "receiveAttempts" => 0,
            "setAttempts" => 0,
            "spikeAttempts" => 0,
            "blockAttempts" => 0,
        ];
    }
    unset($player);
}
unset($team);



$lastPointWinner = rand(1,2);
$secondServe = ($lastPointWinner === 1) ? 2 : 1;
$firstAndThird = $lastPointWinner;
$t1SetScores = [];
$t2SetScores = [];

while($teams[1]['sets'] < 2 && $teams[2]['sets'] < 2) {
    while(
        max($teams[1]['score'], $teams[2]['score']) < 25 ||
        abs($teams[1]['score'] - $teams[2]['score']) < 2) 
        {
            if ($teams[1]['score'] > 0 || $teams[2]['score'] > 0) {
                $servingTeam = $lastPointWinner;
            } else {
                if ($teams[1]['sets'] === 1 xor $teams[2]['sets'] === 1) {
                    $servingTeam = $secondServe;
                } else {
                    $servingTeam = $firstAndThird;
                }
            }
            
            $defendingTeam = $servingTeam;
            $attackingTeam = ($defendingTeam === 1) ? 2 : 1;

            $lastSet = 0;
            $lastBlock = true;
            $lastReceive = false;
            $pointScored = false;

            $lastSpike = serve(getServer($teams[$servingTeam]['players']));

            while(!$pointScored) {

                $lastReceive = receive(
                    getReceiver($teams[$attackingTeam]['players']),
                    $lastSpike
                );
                if($pointScored) {
                    break;
                }


                $lastSet = set(
                    getSetter($teams[$attackingTeam]['players']), $lastReceive
                );
                if($pointScored) {
                    break;
                }

                $lastSpike = spike(
                    getSpiker($teams[$attackingTeam]['players']),
                    $lastSet
                );
                if($pointScored) {
                    break;
                }

                $lastBlock = block(
                    getBlocker($teams[$defendingTeam]['players']),
                    $lastSpike
                );
                if($pointScored) {
                    break;
                }

                [$attackingTeam, $defendingTeam] =
                    [$defendingTeam, $attackingTeam];

            }
            if ($lastPointWinner !== $servingTeam) {
                rotate($teams[$lastPointWinner]['players']);
            }
            
        }

    if ($teams[1]['score'] > $teams[2]['score']) {
        $teams[1]['sets']++;
    } else {
        $teams[2]['sets']++;
    }

    $t1SetScores[] = $teams[1]['score'];
    $t2SetScores[] = $teams[2]['score'];

    echo "\nSET FINISHED\n";
    echo "-------------\n";
    echo strtoupper($teams[1]['team_name']) . " : " . $teams[1]['score'] . "\n";
    echo strtoupper($teams[2]['team_name']) . " : " . $teams[2]['score'] . "\n";
    echo "-------------\n\n\n";

    $teams[1]['score'] = 0;
    $teams[2]['score'] = 0;
}


if ($teams[1]['sets'] === 2) {
    $winningTeam = 1;
    $losingTeam = 2;
} else {
    $winningTeam = 2;
    $losingTeam = 1;
}


$setResults = [];

for($i = 0; $i < count($t1SetScores); $i++) {
    $setResults[$i + 1] = ($t1SetScores[$i] > $t2SetScores[$i]) ?
    strtoupper($teams[1]['team_name']) . ": " . $t1SetScores[$i] . " - " . strtoupper($teams[2]['team_name']) . ": " . $t2SetScores[$i] :
    strtoupper($teams[2]['team_name']) . ": " . $t2SetScores[$i] . " - " . strtoupper($teams[1]['team_name']) . ": " . $t1SetScores[$i];
}

foreach ($setResults as $set => $result) {
    echo "--------------------------------\n";
    echo "SET $set: $result\n";
}
echo "--------------------------------\n\n";



echo "\nTHE WINNER IS " . strtoupper($teams[$winningTeam]['team_name']) . "!\n\n";



$gradeMVP = -INF;
$nameMVP = null;
$MVPid = null;

$spikeMVP = -INF;
$spikeName = null;

$blockMVP = -INF;
$blockName = null;

$recMVP = -INF;
$recName = null;

$assMVP = -INF;
$assName = null;

$aceMVP = -INF;
$aceName = null;

foreach($teams as &$team) {
    echo "\n\n" . strtoupper($team['team_name']) . ":\n";
    foreach($team['players'] as &$player) {
        // GOOD STATS
        $player['performance']['overallGrade'] += ($player['performance']['spikePoints']);
        $player['performance']['overallGrade'] += ($player['performance']['killBlocks'] * 1.5);
        $player['performance']['overallGrade'] += ($player['performance']['receives'] * 0.6);
        $player['performance']['overallGrade'] += ($player['performance']['serveAces'] * 1.2);
        $player['performance']['overallGrade'] += ($player['performance']['assists'] * 0.5);

        // BAD STATS
        $player['performance']['overallGrade'] -= ($player['performance']['spikeErrors'] * 0.6);
        $player['performance']['overallGrade'] -= ($player['performance']['receiveErrors'] * 0.8);
        $player['performance']['overallGrade'] -= ($player['performance']['serveErrors'] * 1.2);
        $player['performance']['overallGrade'] -= ($player['performance']['setErrors'] * 0.7);
        $player['performance']['overallGrade'] -= ($player['performance']['blockErrors'] * 0.1);

        // MVP ASSIGNMENT
        if($player['performance']['overallGrade'] > $gradeMVP) {    
            $gradeMVP = $player['performance']['overallGrade'];
            $nameMVP = $player['name'];
            $MVPid = $player['char_id'];
        }

        // SPIKE MVP ASSIGNMENT
        if($player['performance']['spikePoints'] > $spikeMVP) {    
            $spikeMVP = $player['performance']['spikePoints'];
            $spikeName = $player['name'];
        }

        // BLOCK MVP ASSIGNMENT
        if($player['performance']['killBlocks'] > $blockMVP) {    
            $blockMVP = $player['performance']['killBlocks'];
            $blockName = $player['name'];
        }

        // RECEIVE MVP ASSIGNMENT
        if($player['performance']['receives'] > $recMVP) {    
            $recMVP = $player['performance']['receives'];
            $recName = $player['name'];
        }

        // ASSIST MVP ASSIGNMENT
        if($player['performance']['assists'] > $assMVP) {    
            $assMVP = $player['performance']['assists'];
            $assName = $player['name'];
        }

        // ACE MVP ASSIGNMENT
        if($player['performance']['serveAces'] > $aceMVP) {    
            $aceMVP = $player['performance']['serveAces'];
            $aceName = $player['name'];
        }
        
        echo "\n" . $player['name'] . ":\n---------------------\n";
        foreach($player['performance'] as $stat => $value) {
            echo $stat . ": " . $value . "\n";
        }
        echo "---------------------\n";
    }
    unset($player);
}
unset($team);

echo "\n\nMVP: " . $nameMVP . "\n\n";


// try {
//     foreach ($teams as $team) {
//         foreach ($team['players'] as $player) {
//             echo $player['name'] . "\n";
//             print_r(getPlayerRates($player));
//         }
//     }
// } catch (Throwable $e) {
//     echo error_log($e->getMessage());
// }


$rawSetScores = [];

for($i = 0; $i < count($t1SetScores); $i++) {
    $rawSetScores[] = [
        1 => $t1SetScores[$i],
        2 => $t2SetScores[$i]
    ];
}

$bestPlayers = [
    "bestWinners" => [
        $spikeName,
        $blockName,
        $recName,
        $assName,
        $aceName
    ],
    "bestAmounts" => [
        $spikeMVP,
        $blockMVP,
        $recMVP,
        $assMVP,
        $aceMVP
    ]
];

$matchResults = [
    "winner" => $winningTeam,
    "loser" => $losingTeam,
    "mvp" => $MVPid,
    "mvpName" => $nameMVP,
    "setScores" => $rawSetScores,
    "teams" => $teams,
    "bestPlayers" => $bestPlayers,
];

$matchInsert = $pdo->prepare(
    "INSERT INTO matches (winner_id, loser_id, winner_score, loser_score, mvp_id, match_date)
    VALUES (:w_id, :l_id, :w_score, :l_score, :m_id, NOW())"
);

$matchInsert->bindValue(":w_id", $teams[$winningTeam]['team_id']);
$matchInsert->bindValue(":l_id", $teams[$losingTeam]['team_id']);
$matchInsert->bindValue(":w_score", $teams[$winningTeam]['sets']);
$matchInsert->bindValue(":l_score", $teams[$losingTeam]['sets']);
$matchInsert->bindValue(":m_id", $MVPid);

$matchInsert->execute();

$matchResults['match_id'] = (int) $pdo->lastInsertId();


ob_end_clean();

header('Content-type: application/json');

echo json_encode($matchResults);



?>