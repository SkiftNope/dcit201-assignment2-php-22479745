<?php
declare(strict_types=1);

// Name: Ralph Caesar Johnson Jnr.
// Student ID: 22479745
// Question 1: Encapsulation 

require_once __DIR__ . '/StudentRecord.php';

echo "------STUDENT ACADEMIC RECORD-----\n\n";

// Create a student record
$student = new StudentRecord("22578789", "Kwesi Appiah");

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n\n";

// Test valid scores
echo "----ADDING VALID SCORES ----\n";

var_dump($student->addScore("DCIT 201", 85));
var_dump($student->addScore("DCIT 203", 76));
var_dump($student->addScore("MATH 121", 68));

echo "\n----TESTING INVALID SCORES-----\n";

// Score above 100
echo "Score above 100: ";
var_dump($student->addScore("DCIT 205", 105));

// Duplicate course
echo "Duplicate course: ";
var_dump($student->addScore("DCIT 201", 90));

// Invalid course code
echo "Invalid course code: ";
var_dump($student->addScore("dcit201", 70));

// Display academic information
echo "\n----ACADEMIC SUMMARY----\n";

echo "Total Courses: " . $student->getCourseCount() . "\n";
echo "Average Score: " . $student->getAverage() . "\n";

echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . "\n";
echo "DCIT 203 Grade: " . $student->getGrade("DCIT 203") . "\n";
echo "MATH 121 Grade: " . $student->getGrade("MATH 121") . "\n";
echo "Missing Course Grade: " . $student->getGrade("DCIT 299") . "\n";

// Test empty name
echo "\n----TESTING ENCAPSULATION-----\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty Name Error: " . $e->getMessage() . "\n";
}

// Test private scores
try {
    echo $student->scores;
} catch (Error $e) {
    echo "Private Scores Error: " . $e->getMessage() . "\n";
}

// Test readonly student ID
try {
    $student->studentId = "87654321";
} catch (Error $e) {
    echo "Readonly ID Error: " . $e->getMessage() . "\n";
}

// Test invalid student ID
try {
    $invalidStudent = new StudentRecord("123", "Test Student");
} catch (InvalidArgumentException $e) {
    echo "Invalid Student ID Error: " . $e->getMessage() . "\n";
}