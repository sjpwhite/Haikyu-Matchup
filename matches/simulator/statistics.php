<?php





function calculateRate($successfulAttempts, $totalAttempts, $errors = null) {
    if($errors !== null) {
        $successRate = ($totalAttempts === 0) ? null :
            ($totalAttempts - $errors) / $totalAttempts * 100;
    } else {
    $successRate = ($totalAttempts === 0) ? null :
        ($successfulAttempts / $totalAttempts) * 100;
    }

    return $successRate;
}

function getPlayerRates($player) {
    $PPER = $player['performance'];

    $spikeSuccessRate = calculateRate(null, $PPER['spikeAttempts'], $PPER['spikeErrors']);
    $spikeScoreRate = calculateRate($PPER['spikePoints'], $PPER['spikeAttempts']);

    $serveSuccess = calculateRate(null, $PPER['serveAttempts'], $PPER['serveErrors']);
    $aceRate = calculateRate($PPER['serveAces'], $PPER['serveAttempts']);

    $receiveRate = calculateRate(null, $PPER['receiveAttempts'], $PPER['receiveErrors']);

    $setSuccessRate = calculateRate(null, $PPER['setAttempts'], $PPER['setErrors']);
    $assistRate = calculateRate($PPER['assists'], $PPER['setAttempts']);

    $blockErrorRate = calculateRate($PPER['blockErrors'], $PPER['blockAttempts']);
    $killBlockRate = calculateRate($PPER['killBlocks'], $PPER['blockAttempts']);

    return [
        "spikeSuccessRate" => $spikeSuccessRate,
        "spikeScoreRate" => $spikeScoreRate,
        "serveSuccessRate" => $serveSuccess,
        "aceRate" => $aceRate,
        "receiveRate" => $receiveRate,
        "setSuccessRate" => $setSuccessRate,
        "assistRate" => $assistRate,
        "blockErrorRate" => $blockErrorRate,
        "killBlockRate" => $killBlockRate
    ];
}






?>