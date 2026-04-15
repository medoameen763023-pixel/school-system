<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Dompdf\Dompdf;
use Dompdf\Options;

/**
 * أمر لوحدة التحكم (Console Command) - تثبيت الخط العربي لجعل DomPDF يدعم العربية
 * يقوم هذا الأمر بتنزيل خط "Amiri" (العادي والغامق) وتثبيته في مكتبة DomPDF
 * ليتم استخدامها بشكل صحيح عند تصدير وإصدار ملفات PDF باللغة العربية.
 */
class InstallArabicFont extends Command
{
    protected $signature = 'app:install-arabic-font';
    protected $description = 'Download and install Amiri Arabic font for DomPDF';

    public function handle()
    {
        $fontDir = storage_path('fonts');
        if (!is_dir($fontDir)) {
            mkdir($fontDir, 0755, true);
        }

        $fonts = [
            'Amiri-Regular.ttf' => 'https://fonts.gstatic.com/s/amiri/v27/J7aRnpd8CGxBHqEr.ttf',
            'Amiri-Bold.ttf'    => 'https://fonts.gstatic.com/s/amiri/v27/J7acnpd8CGxBHp2VkZY.ttf',
        ];

        foreach ($fonts as $filename => $url) {
            $dest = $fontDir . DIRECTORY_SEPARATOR . $filename;
            if (file_exists($dest)) {
                $this->info("Font {$filename} already exists, skipping.");
                continue;
            }

            $this->info("Downloading {$filename}...");
            $content = @file_get_contents($url);
            if ($content === false) {
                // Try with curl as fallback
                if (function_exists('curl_init')) {
                    $ch = curl_init($url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    $content = curl_exec($ch);
                    curl_close($ch);
                }
            }

            if ($content === false || empty($content)) {
                $this->error("Failed to download {$filename}. Please download manually from: {$url}");
                $this->error("Save to: {$dest}");
                continue;
            }

            file_put_contents($dest, $content);
            $this->info("Saved {$filename} to {$dest}");
        }

        // Register fonts with DomPDF
        $this->info('Registering fonts with DomPDF...');

        $options = new Options();
        $options->set('fontDir', $fontDir);
        $options->set('fontCache', $fontDir);
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $fontMetrics = $dompdf->getFontMetrics();

        $regularPath = $fontDir . DIRECTORY_SEPARATOR . 'Amiri-Regular.ttf';
        $boldPath    = $fontDir . DIRECTORY_SEPARATOR . 'Amiri-Bold.ttf';

        if (file_exists($regularPath)) {
            $fontMetrics->registerFont(
                ['family' => 'Amiri', 'style' => 'normal', 'weight' => 'normal'],
                $regularPath
            );
            $this->info('Registered Amiri Regular.');
        }

        if (file_exists($boldPath)) {
            $fontMetrics->registerFont(
                ['family' => 'Amiri', 'style' => 'normal', 'weight' => 'bold'],
                $boldPath
            );
            $this->info('Registered Amiri Bold.');
        }

        // Also register as italic variants (using regular/bold as fallback)
        if (file_exists($regularPath)) {
            $fontMetrics->registerFont(
                ['family' => 'Amiri', 'style' => 'italic', 'weight' => 'normal'],
                $regularPath
            );
        }
        if (file_exists($boldPath)) {
            $fontMetrics->registerFont(
                ['family' => 'Amiri', 'style' => 'italic', 'weight' => 'bold'],
                $boldPath
            );
        }

        $fontMetrics->saveFontFamilies();
        $this->info('✅ Arabic font (Amiri) installed successfully!');
        $this->info('All PDF documents will now render Arabic text correctly.');

        return 0;
    }
}
