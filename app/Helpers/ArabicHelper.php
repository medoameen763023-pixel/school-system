<?php

namespace App\Helpers;

/**
 * فئة مساعدة (Helper) - معالجة النصوص العربية
 * تحتوي على دوال للتعامل مع النصوص العربية وتصحيحها،
 * وتُستخدم بشكل أساسي لعكس الحروف العربية لتتوافق مع مكتبة المخرجات (مثل DomPDF).
 */
class ArabicHelper
{
    private static $arabic = null;
    private static bool $checkedPackage = false;
    private static bool $hasPackage = false;

    /**
     * Fix Arabic text for PDF rendering
     */
    public static function fix(string $text): string
    {
        if (empty($text)) return $text;

        // Try ar-php package first
        if (!self::$checkedPackage) {
            self::$checkedPackage = true;
            self::$hasPackage = class_exists('ArPHP\I18N\Arabic');
            if (self::$hasPackage) {
                try {
                    self::$arabic = new \ArPHP\I18N\Arabic();
                } catch (\Throwable $e) {
                    self::$hasPackage = false;
                }
            }
        }

        if (self::$hasPackage && self::$arabic) {
            try {
                return self::$arabic->utf8Glyphs($text);
            } catch (\Throwable $e) {
                // fallback
            }
        }

        // Fallback: manual Arabic text fix for DomPDF
        return self::manualFix($text);
    }

    /**
     * Manual Arabic fix: reverse the text so DomPDF renders it RTL correctly
     */
    private static function manualFix(string $text): string
    {
        // Split into segments: Arabic and non-Arabic
        $segments = self::splitSegments($text);
        $result = '';

        foreach ($segments as $segment) {
            if (self::isArabic($segment)) {
                // Reverse Arabic text characters
                $chars = self::mbStrSplit($segment);
                $result .= implode('', array_reverse($chars));
            } else {
                $result .= $segment;
            }
        }

        return $result;
    }

    /**
     * Split text into Arabic and non-Arabic segments
     */
    private static function splitSegments(string $text): array
    {
        $segments = [];
        $current = '';
        $currentIsArabic = null;

        $chars = self::mbStrSplit($text);
        foreach ($chars as $char) {
            $isAr = self::isArabicChar($char);
            
            if ($currentIsArabic === null) {
                $currentIsArabic = $isAr;
            }

            if ($isAr === $currentIsArabic || $char === ' ') {
                $current .= $char;
            } else {
                if ($current !== '') {
                    $segments[] = $current;
                }
                $current = $char;
                $currentIsArabic = $isAr;
            }
        }

        if ($current !== '') {
            $segments[] = $current;
        }

        return $segments;
    }

    /**
     * Check if a single character is Arabic
     */
    private static function isArabicChar(string $char): bool
    {
        $ord = mb_ord($char, 'UTF-8');
        if ($ord === false) return false;

        return ($ord >= 0x0600 && $ord <= 0x06FF)  // Arabic
            || ($ord >= 0x0750 && $ord <= 0x077F)  // Arabic Supplement
            || ($ord >= 0xFB50 && $ord <= 0xFDFF)  // Arabic Presentation Forms-A
            || ($ord >= 0xFE70 && $ord <= 0xFEFF); // Arabic Presentation Forms-B
    }

    /**
     * Check if a string contains Arabic
     */
    private static function isArabic(string $text): bool
    {
        return (bool) preg_match('/[\x{0600}-\x{06FF}\x{0750}-\x{077F}\x{FB50}-\x{FDFF}\x{FE70}-\x{FEFF}]/u', $text);
    }

    /**
     * Split a multibyte string into array of characters
     */
    private static function mbStrSplit(string $string): array
    {
        return preg_split('//u', $string, -1, PREG_SPLIT_NO_EMPTY);
    }
}
