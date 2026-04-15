<?php

namespace App\Helpers;

/**
 * فئة مساعدة (Helper) - التفقيط
 * تقوم بتحويل الأرقام (مثل المبالغ المالية) إلى نصوص وحروف باللغة العربية.
 * تُستخدم بشكل خاص في السندات، الفواتير، وقسائم الرواتب (مثال: ريال يمني فقط لا غير).
 */
class Tafqeet
{
    private static $ones = [
        '', 'واحد', 'اثنان', 'ثلاثة', 'أربعة', 'خمسة',
        'ستة', 'سبعة', 'ثمانية', 'تسعة', 'عشرة',
        'أحد عشر', 'اثنا عشر', 'ثلاثة عشر', 'أربعة عشر', 'خمسة عشر',
        'ستة عشر', 'سبعة عشر', 'ثمانية عشر', 'تسعة عشر',
    ];

    private static $tens = [
        '', '', 'عشرون', 'ثلاثون', 'أربعون', 'خمسون',
        'ستون', 'سبعون', 'ثمانون', 'تسعون',
    ];

    private static $hundreds = [
        '', 'مائة', 'مائتان', 'ثلاثمائة', 'أربعمائة', 'خمسمائة',
        'ستمائة', 'سبعمائة', 'ثمانمائة', 'تسعمائة',
    ];

    /**
     * Convert number to Arabic words with Yemeni Rial
     */
    public static function toWords($number): string
    {
        $number = floatval($number);
        if ($number == 0) {
            return 'صفر ريال يمني فقط لا غير';
        }

        $intPart = intval($number);
        $result = self::convertInteger($intPart);

        return 'فقط ' . $result . ' ريال يمني لا غير';
    }

    private static function convertInteger($number): string
    {
        if ($number == 0) return 'صفر';
        if ($number < 0) return 'سالب ' . self::convertInteger(abs($number));

        $parts = [];

        if ($number >= 1000000) {
            $millions = intval($number / 1000000);
            if ($millions == 1) {
                $parts[] = 'مليون';
            } elseif ($millions == 2) {
                $parts[] = 'مليونان';
            } elseif ($millions <= 10) {
                $parts[] = self::$ones[$millions] . ' ملايين';
            } else {
                $parts[] = self::convertBelow1000($millions) . ' مليون';
            }
            $number %= 1000000;
        }

        if ($number >= 1000) {
            $thousands = intval($number / 1000);
            if ($thousands == 1) {
                $parts[] = 'ألف';
            } elseif ($thousands == 2) {
                $parts[] = 'ألفان';
            } elseif ($thousands <= 10) {
                $parts[] = self::$ones[$thousands] . ' آلاف';
            } else {
                $parts[] = self::convertBelow1000($thousands) . ' ألف';
            }
            $number %= 1000;
        }

        if ($number > 0) {
            $parts[] = self::convertBelow1000($number);
        }

        return implode(' و', $parts);
    }

    private static function convertBelow1000($number): string
    {
        $result = '';

        if ($number >= 100) {
            $result = self::$hundreds[intval($number / 100)];
            $number %= 100;
            if ($number > 0) $result .= ' و';
        }

        if ($number >= 20) {
            $unit = $number % 10;
            $ten = intval($number / 10);
            if ($unit > 0) {
                $result .= self::$ones[$unit] . ' و' . self::$tens[$ten];
            } else {
                $result .= self::$tens[$ten];
            }
        } elseif ($number > 0) {
            $result .= self::$ones[$number];
        }

        return $result;
    }
}
