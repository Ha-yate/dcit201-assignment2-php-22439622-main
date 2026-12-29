<?php
declare(strict_types=1);

// Name: Mohammed Mubarak Abdul-Nasir
// Student ID: 22439622
// Question 1: Encapsulation

require_once 'StudentRecord.php';
$student = new StudentRecord("22467023", "Ayman Wumbei");

echo "STUDENT ACADEMIC RECORD\n";
echo "Name: " . $student->getName() . "\n";
echo "Student ID: " . $student->studentId . "\n\n";

echo "ADD SCORES\n";
var_dump($student->addScore("DCIT 201", 85));
var_dump($student->addScore("MATH 123", 78));

echo "\nINVALID TESTS\n";
var_dump($student->addScore("DCIT 203", 120));
var_dump($student->addScore("DCIT 201", 90));
var_dump($student->addScore("dcit 201", 75));

echo "\nACADEMIC RESULTS\n";
echo "DCIT 201 Score: " . $student->getScore("DCIT 201") . "\n";
echo "Course Count: " . $student->getCourseCount() . "\n";
echo "Average: " . $student->getAverage() . "\n";
echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . "\n";
echo "MATH 123 Grade: " . $student->getGrade("MATH 123") . "\n";
echo "Unregistered Course Grade: " . $student->getGrade("DCIT 203") . "\n";

echo "\nENCAPSULATION TESTS\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . "\n";
}

try {
    echo $student->scores;
} catch (Error $e) {
    echo "Private scores protected: " . $e->getMessage() . "\n";
}

try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Readonly student ID protected: " . $e->getMessage() . "\n";
}
