<?php

namespace App\Services;

class ReportExportService
{
    /**
     * Format data to CSV string with Arabic UTF-8 BOM
     */
    public function toCsv(array $data, array $headers = []): string
    {
        $output = "\xEF\xBB\xBF"; // UTF-8 BOM for Excel support
        $fp = fopen('php://memory', 'r+');

        if (!empty($headers)) {
            fputcsv($fp, $headers);
        } elseif (!empty($data)) {
            fputcsv($fp, array_keys($data[0]));
        }

        foreach ($data as $row) {
            fputcsv($fp, array_values((array)$row));
        }

        rewind($fp);
        $csv = stream_get_contents($fp);
        fclose($fp);

        return $output . $csv;
    }
}
