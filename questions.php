<?php
// Load the JSON file and convert it to a PHP array of questions.
$questions = json_decode(file_get_contents(__DIR__ . '/../data/questions.json'), true);

// Stop with a friendly error if the quiz data is missing or invalid.
if (!is_array($questions) || count($questions) === 0) {
    http_response_code(500);
    exit('The quiz is temporarily unavailable. Please try again later.');
}
