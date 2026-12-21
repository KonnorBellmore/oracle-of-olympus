<?php
// Return the matching deity key, or null if submitted answers are invalid.
function scoreQuiz($questions, $answers) {
    if (!is_array($answers) || count($answers) !== count($questions)) {
        return null;
    }

    // Start every deity with zero points.
    $scores = ['zeus' => 0, 'poseidon' => 0, 'athena' => 0,
        'apollo' => 0, 'artemis' => 0, 'hades' => 0];

    foreach ($questions as $index => $question) {
        // Only accept answers offered for this particular question.
        if (!isset($answers[$index]) || !is_string($answers[$index])) {
            return null;
        }

        $choice = $answers[$index];
        $valid = false;
        foreach ($question['options'] as $option) {
            if ($choice === $option['deity']) {
                $valid = true;
                break;
            }
        }
        if (!$valid || !isset($scores[$choice])) {
            return null;
        }

        // Award one point to the deity associated with this answer.
        $scores[$choice]++;
    }

    // Identify the highest score. For ties, use the earliest matching answer.
    $highest = max($scores);
    foreach ($questions as $index => $question) {
        if ($scores[$answers[$index]] === $highest) {
            return $answers[$index];
        }
    }
    return null;
}
