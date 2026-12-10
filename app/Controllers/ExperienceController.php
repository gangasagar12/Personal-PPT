<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Experience;
use App\Models\Award;
use App\Core\View;

class ExperienceController {
    public function index(): void {
        $experiences = Experience::allWithDetails();
        $awards = Award::allWithDetails();
        $certificates = $this->getCertificates();

        View::render('experience', [
            'experiences' => $experiences,
            'awards' => $awards,
            'certificates' => $certificates
        ]);
    }

    private function getCertificates(): array {
        $publicPath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'public';
        $certificates = [];

        foreach (['certificate', 'certificates'] as $directoryName) {
            $directory = $publicPath . DIRECTORY_SEPARATOR . $directoryName;
            if (!is_dir($directory)) {
                continue;
            }

            $files = scandir($directory);
            if ($files === false) {
                throw new \RuntimeException('Unable to read certificate directory: ' . $directory);
            }

            foreach ($files as $filename) {
                if ($filename === '.' || $filename === '..') {
                    continue;
                }

                $filePath = $directory . DIRECTORY_SEPARATOR . $filename;
                $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                if (!is_file($filePath) || !in_array($extension, ['pdf', 'png', 'jpg', 'jpeg', 'webp', 'gif'], true)) {
                    continue;
                }

                $title = pathinfo($filename, PATHINFO_FILENAME);
                $certificates[] = [
                    'title' => ucwords(str_replace(['_', '-'], ' ', $title)),
                    'type' => $extension === 'pdf' ? 'pdf' : 'image',
                    'url' => '/' . $directoryName . '/' . rawurlencode($filename)
                ];
            }
        }

        return $certificates;
    }
}

