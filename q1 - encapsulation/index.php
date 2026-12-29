<?php
// Name: Kelvin Owusu Lawson
// Student ID: 22453052
// Question 1
declare(strict_types=1);

require_once __DIR__ . "/StudentRecord.php";

// helper to show true or false
function show(bool $result): string
{
    return $result ? "added" : "rejected";
}

$record = new StudentRecord("22453052", "  Kelvin Owusu Lawson  ");
echo "Student: " . $record->getName() . " (" . $record->studentId . ")\n";
echo "Average with no scores: " . $record->getAverage() . "\n\n";

echo "DCIT 201, 85: " . show($record->addScore("DCIT 201", 85)) . "\n";
echo "MATH 223, 72.5: " . show($record->addScore("MATH 223", 72.5)) . "\n";
echo "DCIT 203, 64: " . show($record->addScore("DCIT 203", 64)) . "\n";
echo "CBAS 210, 120 (too high): " . show($record->addScore("CBAS 210", 120)) . "\n";
echo "CBAS 210, -5 (too low): " . show($record->addScore("CBAS 210", -5)) . "\n";
echo "DCIT 201 again (duplicate): " . show($record->addScore("DCIT 201", 90)) . "\n";
echo "dcit201 (bad code): " . show($record->addScore("dcit201", 70)) . "\n\n";

echo "Score for DCIT 201: " . $record->getScore("DCIT 201") . "\n";
echo "Course count: " . $record->getCourseCount() . "\n";
echo "Average: " . $record->getAverage() . "\n";
echo "Grade DCIT 201: " . $record->getGrade("DCIT 201") . "\n";
echo "Grade MATH 223: " . $record->getGrade("MATH 223") . "\n";
echo "Grade DCIT 203: " . $record->getGrade("DCIT 203") . "\n";
echo "Grade STAT 111 (not added): " . $record->getGrade("STAT 111") . "\n\n";

try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

try {
    new StudentRecord("123", "Test");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

try {
    print_r($record->scores);
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

try {
    $record->studentId = "11111111";
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
