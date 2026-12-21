<?php
// Optional local test harness for the PHP scoring logic (run from terminal).
require __DIR__ . '/../includes/questions.php';
require __DIR__ . '/../includes/score.php';

$cases = [
    ['Zeus match', ['zeus','zeus','athena','zeus','artemis','zeus','zeus','zeus'], 'zeus'],
    ['Hades match', ['athena','athena','hades','hades','hades','hades','hades','hades'], 'hades'],
    ['Tie uses earliest answer', ['apollo','artemis','athena','poseidon','apollo','hades','poseidon','hades'], 'apollo'],
    ['Incomplete submission', ['zeus'], null],
    ['Invalid answer', ['hades','zeus','athena','zeus','artemis','zeus','zeus','zeus'], null],
    ['Missing submission', null, null]
];
$failures = 0;
foreach ($cases as $case) {
    $actual = scoreQuiz($questions, $case[1]);
    $passed = $actual === $case[2];
    echo ($passed ? 'PASS: ' : 'FAIL: ') . $case[0] . PHP_EOL;
    if (!$passed) {
        $failures++;
    }
}
exit($failures > 0 ? 1 : 0);
