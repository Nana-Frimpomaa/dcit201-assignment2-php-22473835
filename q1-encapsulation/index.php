<?php

declare(strict_types=1);

// Name: Nana Efua Frimpomaa | Student ID: 22473835 | Question 1: Encapsulation

require_once __DIR__ . '/StudentRecord.php';

function show(string $label, bool $result): void
{
    echo str_pad($label, 48) . ($result ? 'accepted' : 'rejected') . PHP_EOL;
}

$record = new StudentRecord('10943567', '  Ama Mensah  ');
echo "Created record for {$record->getName()} ({$record->studentId})" . PHP_EOL;
echo '(the extra spaces around the name were trimmed)' . PHP_EOL;

echo PHP_EOL . '--- Adding valid scores ---' . PHP_EOL;
show('DCIT 201 with 82', $record->addScore('DCIT 201', 82));
show('DCIT 203 with 76.5', $record->addScore('DCIT 203', 76.5));
show('MATH 223 with 68', $record->addScore('MATH 223', 68));
show('UGRC 110 with 41', $record->addScore('UGRC 110', 41));
show('STAT 111 with 100 (top of the range)', $record->addScore('STAT 111', 100));

echo PHP_EOL . '--- Scores that should be rejected ---' . PHP_EOL;
show('DCIT 205 with 105 (above 100)', $record->addScore('DCIT 205', 105));
show('DCIT 205 with -5 (below 0)', $record->addScore('DCIT 205', -5));
show('DCIT 201 again (duplicate course)', $record->addScore('DCIT 201', 90));
show('dcit 205 (lower case letters)', $record->addScore('dcit 205', 70));
show('DCIT205 (no space)', $record->addScore('DCIT205', 70));
show('DCT 205 (only 3 letters)', $record->addScore('DCT 205', 70));
show('DCIT 2050 (4 digits)', $record->addScore('DCIT 2050', 70));

echo PHP_EOL . '--- Scores, average and grades ---' . PHP_EOL;
echo "Courses recorded: {$record->getCourseCount()}" . PHP_EOL;
echo 'Score for DCIT 203: ' . $record->getScore('DCIT 203') . PHP_EOL;
echo 'Score for DCIT 999: ' . var_export($record->getScore('DCIT 999'), true) . ' (not added)' . PHP_EOL;
echo 'Average: ' . $record->getAverage() . PHP_EOL;
foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'UGRC 110', 'STAT 111', 'DCIT 999'] as $course) {
    echo "Grade for $course: " . $record->getGrade($course) . PHP_EOL;
}

$empty = new StudentRecord('10987654', 'Kofi Boateng');
echo "Average for {$empty->getName()} with no scores: " . $empty->getAverage() . PHP_EOL;

echo PHP_EOL . '--- Grade boundaries ---' . PHP_EOL;
$scale = new StudentRecord('11112222', 'Grade Check');
$boundaries = [80, 79, 75, 74, 70, 69, 65, 64, 60, 59, 55, 54, 50, 49, 45, 44, 0];
$line = [];
foreach ($boundaries as $i => $mark) {
    $course = sprintf('TEST %03d', $i);
    $scale->addScore($course, (float) $mark);
    $line[] = "$mark=" . $scale->getGrade($course);
}
echo implode(', ', $line) . PHP_EOL;

echo PHP_EOL . '--- Things that should fail ---' . PHP_EOL;
try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Empty name: ' . $e->getMessage() . PHP_EOL;
}
echo "Name is still: {$record->getName()}" . PHP_EOL;

try {
    new StudentRecord('2247383', 'Short Id');
} catch (InvalidArgumentException $e) {
    echo 'Bad student ID: ' . $e->getMessage() . PHP_EOL;
}

try {
    $scores = $record->scores;
} catch (Error $e) {
    echo 'Reading $scores: ' . $e->getMessage() . PHP_EOL;
}

try {
    $record->scores['DCIT 999'] = 100;
} catch (Error $e) {
    echo 'Writing $scores: ' . $e->getMessage() . PHP_EOL;
}

try {
    $record->studentId = '99999999';
} catch (Error $e) {
    echo 'Changing $studentId: ' . $e->getMessage() . PHP_EOL;
}
echo "Student ID is still: {$record->studentId}" . PHP_EOL;
