
<?php
/**
 * CSV → questions.js Generator
 * Run once, then delete this file
 */

$csvFiles = [
    'computer_science'     => 'questions_data/computer_science.csv',
    'cybersecurity'       => 'questions_data/cybersecurity.csv',
    'information_systems' => 'questions_data/information_systems.csv',
    'medical_systems'     => 'questions_data/medical_systems.csv'
];

$output = "const QUESTIONS = {\n";

foreach ($csvFiles as $category => $path) {

    if (!file_exists($path)) {
        die("Missing file: $path");
    }

    $rows = array_map('str_getcsv', file($path));
    $header = array_shift($rows); // remove header

    $output .= "    {$category}: [\n";

    foreach ($rows as $row) {

        if (count($row) < 7) continue;

        $question = addslashes(trim($row[1]));
        $options = [
            addslashes(trim($row[2])),
            addslashes(trim($row[3])),
            addslashes(trim($row[4])),
            addslashes(trim($row[5]))
        ];

        $map = ['A'=>0,'B'=>1,'C'=>2,'D'=>3];
        $correctLetter = strtoupper(trim($row[6]));
        $correctIndex = $map[$correctLetter] ?? 0;

        $output .= "        {\n";
        $output .= "            question: \"{$question}\",\n";
        $output .= "            options: [\"{$options[0]}\", \"{$options[1]}\", \"{$options[2]}\", \"{$options[3]}\"],\n";
        $output .= "            correct: {$correctIndex}\n";
        $output .= "        },\n";
    }

    $output .= "    ],\n";
}

$output .= "};\n";

// حفظ الملف
file_put_contents('js/questions.js', $output);

echo "✅ questions.js generated successfully!";
