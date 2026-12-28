<?php
declare(strict_types=1);

// Name: Ralph Caesar Johnson Jnr.
// Student ID: 22479745
// Question 4: Abstraction

require_once 'Exportable.php';
require_once 'Timestampable.php';
require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'SaveReport.php';

// Student lab scores
$rows = [
    [
        'Name' => 'Ama',
        'Student ID' => '22479211',
        'Course' => 'DCIT 201',
        'Score' => 85
    ],
    [
        'Name' => 'Kojo',
        'Student ID' => '22479481',
        'Course' => 'DCIT 201',
        'Score' => 72
    ],
    [
        'Name' => 'Esi',
        'Student ID' => '22476789',
        'Course' => 'DCIT 201',
        'Score' => 90
    ]
];

// Create exporter objects
$csvExporter = new CsvExporter('Student Lab Scores', '2026-12-28');
$markdownExporter = new MarkdownExporter('Student Lab Scores', '2026-12-28');

// Export CSV report
echo "----CSV REPORT----\n";
echo $csvExporter->export($rows) . "\n\n";

// Export Markdown report
echo "----MARKDOWN REPORT----\n";
echo $markdownExporter->export($rows) . "\n\n";

// Save both reports
$csvFile = saveReport($csvExporter, $rows, 'student_scores');
$markdownFile = saveReport($markdownExporter, $rows, 'student_scores');

echo "----SAVED FILES----\n";
echo "CSV File: " . $csvFile . "\n";
echo "Markdown File: " . $markdownFile . "\n";

// Test abstract class instantiation
echo "\n----ABSTRACT CLASS TEST----\n";

try {
    $report = new ReportExporter('Test Report', '2026-12-28');
} catch (Error $e) {
    echo "Cannot instantiate ReportExporter because it is an abstract class.\n";
}