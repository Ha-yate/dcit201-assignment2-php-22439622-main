<?php
declare(strict_types=1);

// Name: Mohammed Mubarak Abdul-Nasir
// Student ID: 22439622
// Question 4: Abstraction

require_once 'Exportable.php';
require_once 'Timestampable.php';
require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'saveReport.php';

// Creating report records
$rows = [
    ["Name" => "Ayman", "Course" => "DCIT 201", "Score" => 85],
    ["Name" => "Ama", "Course" => "MATH 123", "Score" => 78],
    ["Name" => "Kwame", "Course" => "DCIT 203", "Score" => 90]
];

// Creating exporters
$csvExporter = new CsvExporter("Student Report", "2026-12-28");
$markdownExporter = new MarkdownExporter("Student Report", "2026-12-28");

// Exporting CSV report
echo "CSV REPORT\n\n";
echo $csvExporter->export($rows) . "\n\n";

// Exporting Markdown report
echo "MARKDOWN REPORT\n\n";
echo $markdownExporter->export($rows) . "\n\n";

// Saving both reports
echo "SAVING REPORTS\n";

echo saveReport($csvExporter, $rows, "student-report") . "\n";
echo saveReport($markdownExporter, $rows, "student-report") . "\n";

// Testing abstract class
echo "\nABSTRACT CLASS TEST\n";

try {
    $report = new ReportExporter("Test Report", "2026-12-28");
} catch (Error $e) {
    echo "ReportExporter cannot be instantiated: " . $e->getMessage() . "\n";
}
