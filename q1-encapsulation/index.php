<?php
// Name: Edem Wynn Ankora | Student ID: 22461432 | Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22461432', '  Edem Wynn Ankora  ');
echo "Record for {$record->getName()} ({$record->studentId})\n";
echo "Average with no scores: {$record->getAverage()}\n\n";

// Add a score and report whether it was accepted.
function tryAdd(StudentRecord $record, string $code, float $score): void
{
    $result = $record->addScore($code, $score) ? 'added' : 'rejected';
    echo "addScore('$code', $score): $result\n";
}

echo "Valid scores:\n";
tryAdd($record, 'DCIT 201', 85);
tryAdd($record, 'MATH 223', 72.5);
tryAdd($record, 'STAT 112', 64);

echo "\nInvalid scores:\n";
tryAdd($record, 'DCIT 205', 105);    // above 100
tryAdd($record, 'DCIT 205', -1);     // below 0
tryAdd($record, 'DCIT 201', 90);     // duplicate
tryAdd($record, 'dcit201', 70);      // badly formatted

echo "\nScore for DCIT 201: {$record->getScore('DCIT 201')}\n";
echo "Courses: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n\n";

foreach (['DCIT 201', 'MATH 223', 'STAT 112', 'DCIT 999'] as $code) {
    echo "Grade for $code: {$record->getGrade($code)}\n";
}

echo "\n";

try {
    new StudentRecord('123', 'Ama');
} catch (InvalidArgumentException $e) {
    echo "Bad ID: {$e->getMessage()}\n";
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}\n";
}

try {
    echo $record->scores['DCIT 201'];
} catch (Error $e) {
    echo "Outside access: {$e->getMessage()}\n";
}

try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo "Changing ID: {$e->getMessage()}\n";
}