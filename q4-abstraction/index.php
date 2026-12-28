<?php
declare(strict_types=1);

// Name: Emmanuel Arku Korsah
// Student ID: 22441035
// Question 4: Abstraction

require_once 'ReportExporter.php';

$rows = [
    ['Name' => 'Ama', 'Course' => 'DCIT 201', 'Score' => 85],
    ['Name' => 'Kojo', 'Course' => 'MATH 223', 'Score' => 78],
    ['Name' => 'Abena', 'Course' => 'STAT 111', 'Score' => 72]
];

$csv = new CsvExporter("Student Performance Report", date('Y-m-d'));
$markdown = new MarkdownExporter("Student Performance Report", date('Y-m-d'));

echo "CSV REPORT\n";
echo $csv->export($rows) . "\n\n";

echo "MARKDOWN REPORT\n";
echo $markdown->export($rows) . "\n\n";

echo "SAVING REPORTS\n";
echo saveReport($csv, $rows, "student-report") . "\n";
echo saveReport($markdown, $rows, "student-report") . "\n";

echo "\nABSTRACT CLASS TEST\n";

try {
    new ReportExporter("Test Report", date('Y-m-d'));
} catch (Error $e) {
    echo "Rejected: Cannot instantiate an abstract class.\n";
}