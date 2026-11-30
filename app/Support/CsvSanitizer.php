<?php

namespace App\Support;

class CsvSanitizer
{
    /**
     * Neutralize spreadsheet formula-injection characters (OWASP CSV Injection defense).
     *
     * Cells starting with =, +, -, @, tab, CR, or leading whitespace followed by
     * a formula trigger character are prefixed with an apostrophe (').
     */
    public static function sanitize(?string $value): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        // Normalize CR/LF line endings inside cell text cleanly
        $cleaned = str_replace(["\r\n", "\r"], "\n", $value);

        if (preg_match('/^[\t\r\n ]*[=+\-@]/u', $cleaned) === 1 || preg_match('/^[\t\n]/', $cleaned) === 1) {
            return "'" . $cleaned;
        }

        return $cleaned;
    }
}
