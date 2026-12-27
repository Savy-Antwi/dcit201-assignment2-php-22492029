<?php
declare(strict_types=1);
// Q1 | ChatGPT study example for Nana Antwi Gyasi (22492029)

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22492029', '  Nana Antwi Gyasi  ');
echo $record->getName(), ' (', $record->studentId, ')', PHP_EOL;
echo 'Initial average = ', $record->getAverage(), PHP_EOL;

$attempts = [
    ['DCIT 201', 85], ['MATH 223', 77], ['CBAS 210', 68],
    ['DCIT 203', 101], ['DCIT 201', 90], ['dcit203', 65], ['DCIT 205', -1],
];
foreach ($attempts as [$code, $score]) {
    $result = $record->addScore($code, $score) ? 'added' : 'rejected';
    echo "$code ($score) $result", PHP_EOL;
}
echo 'Courses = ', $record->getCourseCount(), PHP_EOL;
echo 'Average = ', $record->getAverage(), PHP_EOL;
foreach (['DCIT 201', 'MATH 223', 'CBAS 210', 'DCIT 203'] as $code) {
    echo $code, ' grade = ', $record->getGrade($code), PHP_EOL;
}

try {
    new StudentRecord('1234', 'Test Student');
} catch (InvalidArgumentException $e) {
    echo $e->getMessage(), PHP_EOL;
}
try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo $e->getMessage(), PHP_EOL;
}
try {
    $scores = $record->scores;
} catch (Error $e) {
    echo $e->getMessage(), PHP_EOL;
}
try {
    $record->studentId = '12345678';
} catch (Error $e) {
    echo $e->getMessage(), PHP_EOL;
}
