<?php
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

$filePath = 'c:/xampp/htdocs/inogest-one/docs/Venda Semanal.csv';
$spreadsheet = IOFactory::load($filePath);
$sheet = $spreadsheet->getActiveSheet();
$rows = $sheet->toArray();

echo "Total Rows: " . count($rows) . "\n";
echo "Headers Sample: " . json_encode($rows[0]) . "\n";
echo "Row 1 Sample: " . json_encode($rows[1]) . "\n";

$headers = array_shift($rows);
$headerMap = [];
foreach ($headers as $index => $header) {
    if ($header) {
        $slug = \Illuminate\Support\Str::slug(trim($header), '_');
        $headerMap[$slug] = $index;
        echo "Header: '$header' -> Slug: '$slug' -> Index: $index\n";
    }
}
