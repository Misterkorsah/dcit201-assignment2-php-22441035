<?php
declare(strict_types=1);

// Name: Emmanuel Arku Korsah
// Student ID: 22441035
// Question 1: Encapsulation

require_once 'StudentRecord.php';

$record = new StudentRecord("22441035", "Emmanuel Arku Korsah");

echo "STUDENT ACADEMIC RECORD\n";
echo "Name: " . $record->getName() . "\n";
echo "ID: " . $record->studentId . "\n\n";

// Valid scores
echo "ADDING SCORES\n";
var_dump($record->addScore("DCIT 201", 85.0));
var_dump($record->addScore("MATH 223", 78.0));
var_dump($record->addScore("STAT 111", 72.0));

// Invalid scores
echo "\nREJECTION TESTS\n";
var_dump($record->addScore("DCIT 203", 105.0));
var_dump($record->addScore("DCIT 201", 90.0));
var_dump($record->addScore("dcit201", 80.0));

// Average and grades
echo "\nAVERAGE: " . $record->getAverage() . "\n";
echo "DCIT 201 Grade: " . $record->getGrade("DCIT 201") . "\n";
echo "MATH 223 Grade: " . $record->getGrade("MATH 223") . "\n";
echo "Unknown Grade: " . $record->getGrade("DCIT 203") . "\n";

// Empty name test
echo "\nEMPTY NAME TEST\n";
try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}

// Private scores test
echo "\nPRIVATE SCORES TEST\n";
try {
    echo $record->scores;
} catch (Error $e) {
    echo "Rejected: Cannot access private scores.\n";
}

// Readonly student ID test
echo "\nREADONLY ID TEST\n";
try {
    $record->studentId = "12345678";
} catch (Error $e) {
    echo "Rejected: Student ID cannot be changed.\n";
}