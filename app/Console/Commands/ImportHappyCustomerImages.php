<?php

namespace App\Console\Commands;

use App\Models\HappyCustomerImage;
use Illuminate\Console\Command;

class ImportHappyCustomerImages extends Command
{
    protected $signature = 'happy-customers:import {--fresh : Delete existing DB rows before import (does not delete files)}';

    protected $description = 'Import existing public/images/happy-customers photos into the admin CRUD table';

    public function handle(): int
    {
        $dir = public_path('images/happy-customers');
        if (!is_dir($dir)) {
            $this->error("Folder not found: {$dir}");
            return self::FAILURE;
        }

        if ($this->option('fresh')) {
            HappyCustomerImage::query()->delete();
            $this->warn('Cleared happy_customer_images table.');
        }

        $files = scandir($dir) ?: [];
        $paths = [];
        foreach ($files as $file) {
            if (!preg_match('/\.(jpg|jpeg|png|webp)$/i', $file)) {
                continue;
            }
            $base = pathinfo($file, PATHINFO_FILENAME);
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if ($ext === 'jpeg' && in_array($base . '.jpg', $files, true)) {
                continue;
            }
            $paths[] = 'images/happy-customers/' . $file;
        }

        natsort($paths);
        $paths = array_values($paths);

        $imported = 0;
        $skipped = 0;
        foreach ($paths as $i => $relative) {
            $exists = HappyCustomerImage::where('image_path', $relative)->exists();
            if ($exists) {
                $skipped++;
                continue;
            }

            $full = public_path($relative);
            HappyCustomerImage::create([
                'title' => null,
                'alt_text' => 'Happy MSK Customer',
                'image_path' => $relative,
                'storage_disk' => 'legacy',
                'file_size' => is_file($full) ? filesize($full) : null,
                'order' => $i + 1,
                'is_active' => true,
            ]);
            $imported++;
        }

        $this->info("Imported {$imported} photo(s). Skipped {$skipped} existing.");
        return self::SUCCESS;
    }
}
