<?php
declare(strict_types=1);
namespace App\Services;

use RuntimeException;

final class ProjectEnquiryRepository
{
    private const FILE = BASE_PATH . '/storage/enquiries/project-enquiries.csv';
    private const HEADERS = ['submitted_at', 'name', 'email', 'phone', 'company', 'service', 'budget', 'details'];

    public static function append(array $enquiry): void
    {
        $directory = dirname(self::FILE);
        if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
            throw new RuntimeException('Unable to create the project enquiry storage directory.');
        }

        $file = fopen(self::FILE, 'c+b');
        if ($file === false) {
            throw new RuntimeException('Unable to open the project enquiry CSV file.');
        }

        if (!flock($file, LOCK_EX)) {
            fclose($file);
            throw new RuntimeException('Unable to lock the project enquiry CSV file.');
        }

        try {
            $stats = fstat($file);
            if ($stats === false) {
                throw new RuntimeException('Unable to inspect the project enquiry CSV file.');
            }
            if ($stats['size'] === 0) {
                if (fputcsv($file, self::HEADERS, ',', '"', '\\') === false) {
                    throw new RuntimeException('Unable to write the project enquiry CSV header.');
                }
            } else {
                rewind($file);
                $headers = fgetcsv($file, 0, ',', '"', '\\');
                if ($headers !== self::HEADERS) {
                    throw new RuntimeException('The project enquiry CSV has an invalid or unexpected header.');
                }
            }

            $row = [date('Y-m-d H:i:s')];
            foreach (['name', 'email', 'phone', 'company', 'service', 'budget', 'details'] as $field) {
                $value = $enquiry[$field] ?? '';
                if (!is_string($value)) {
                    throw new RuntimeException('Invalid project enquiry field: ' . $field);
                }
                $row[] = self::spreadsheetSafe($value);
            }

            fseek($file, 0, SEEK_END);
            if (fputcsv($file, $row, ',', '"', '\\') === false || !fflush($file)) {
                throw new RuntimeException('Unable to save the project enquiry.');
            }
        } finally {
            flock($file, LOCK_UN);
            fclose($file);
        }
    }

    private static function spreadsheetSafe(string $value): string
    {
        return preg_match('/^[\s]*[=+\-@]/u', $value) ? "'" . $value : $value;
    }
}
