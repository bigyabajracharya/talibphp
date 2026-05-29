<?php

namespace App\Helpers;

class Helper
{
    /**
     * Convert a string into a URL-safe slug.
     * e.g. "Hello World!" → "hello-world"
     */
    public static function slugify(string $text): string
    {
        // Replace non-letter/digit characters with a dash
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        // Transliterate to ASCII
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        // Remove unwanted characters
        $text = preg_replace('~[^-\w]+~', '', $text);
        $text = trim($text, '-');
        // Collapse multiple dashes
        $text = preg_replace('~-+~', '-', $text);
        $text = strtolower($text);

        return empty($text) ? 'n-a' : $text;
    }

    /**
     * Handle a file upload and move it to the target directory.
     * Returns the stored filename on success, or null on failure.
     *
     * @param array  $file      The $_FILES['field'] entry.
     * @param string $targetDir Path to the upload directory (with trailing slash).
     */
    public static function uploadImage(array $file, string $targetDir = '../../uploads/'): ?string
    {
        if (!isset($file['name']) || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $extension  = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename   = uniqid() . '.' . strtolower($extension);
        $targetFile = $targetDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
            return $filename;
        }

        return null;
    }
}
