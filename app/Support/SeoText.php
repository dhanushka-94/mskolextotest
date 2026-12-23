<?php

namespace App\Support;

use Illuminate\Support\Str;

class SeoText
{
    /** Words that must not be title-cased. */
    private const KEEP = [
        'PC' => 'PC', 'RAM' => 'RAM', 'VGA' => 'VGA', 'UPS' => 'UPS', 'SSD' => 'SSD', 'HDD' => 'HDD',
        'NVME' => 'NVMe', 'CCTV' => 'CCTV', 'NVR' => 'NVR', 'DVR' => 'DVR', 'POS' => 'POS', 'SD' => 'SD',
        'RC' => 'RC', 'USB' => 'USB', 'ASUS' => 'ASUS', 'MSI' => 'MSI',
    ];

    /** "BRAND NEW LAPTOP" => "Brand New Laptop", prefixed with the parent for brand ranges. */
    public static function categoryName(object $category): string
    {
        $name = self::titleCase((string) $category->name);
        $parent = strtoupper(trim((string) ($category->parent->name ?? '')));

        if (in_array($parent, ['BASEUS', 'UGREEN'], true)) {
            $name = self::titleCase($parent) . ' ' . $name;
        }

        return $name;
    }

    private static function titleCase(string $text): string
    {
        return preg_replace_callback(
            '/\pL+/u',
            fn (array $m) => self::KEEP[mb_strtoupper($m[0])] ?? Str::ucfirst(mb_strtolower($m[0])),
            trim($text)
        );
    }
}
