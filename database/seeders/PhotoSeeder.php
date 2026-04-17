<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class PhotoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create dummy photos for students
        $this->createDummyPhotos('students', 20, '#667EEA');
        
        // Create dummy photos for teachers
        $this->createDummyPhotos('teachers', 6, '#764BA2');
    }

    /**
     * Create dummy photos using GD Library
     */
    private function createDummyPhotos($folder, $count, $bgColor)
    {
        // Ensure storage folder exists
        if (!Storage::disk('public')->exists($folder)) {
            Storage::disk('public')->makeDirectory($folder);
        }

        for ($i = 1; $i <= $count; $i++) {
            // Create image 200x250
            $image = imagecreatetruecolor(200, 250);
            
            // Convert hex color to RGB
            $rgb = $this->hexToRgb($bgColor);
            $colors = [
                'bg' => imagecolorallocate($image, $rgb['r'], $rgb['g'], $rgb['b']),
                'circle' => imagecolorallocate($image, 255, 255, 255),
                'text' => imagecolorallocate($image, 255, 255, 255),
            ];
            
            // Fill background
            imagefilledrectangle($image, 0, 0, 200, 250, $colors['bg']);
            
            // Draw circle for avatar
            imagefilledellipse($image, 100, 60, 80, 80, $colors['circle']);
            
            // Add text
            $label = $folder === 'students' ? 'Foto Siswa' : 'Foto Guru';
            $number = str_pad($i, 2, '0', STR_PAD_LEFT);
            
            imagestring($image, 3, 30, 100, $label, $colors['text']);
            imagestring($image, 5, 75, 200, "#$number", $colors['text']);
            
            // Save image
            $filename = $folder . '/' . $folder . '_' . $i . '.jpg';
            $tempPath = sys_get_temp_dir() . '/' . uniqid() . '.jpg';
            imagejpeg($image, $tempPath, 85);
            
            // Store to public disk
            Storage::disk('public')->put($filename, file_get_contents($tempPath));
            
            // Cleanup
            imagedestroy($image);
            @unlink($tempPath);
        }
    }

    /**
     * Convert hex color to RGB
     */
    private function hexToRgb($hex)
    {
        $hex = str_replace('#', '', $hex);
        return [
            'r' => hexdec(substr($hex, 0, 2)),
            'g' => hexdec(substr($hex, 2, 2)),
            'b' => hexdec(substr($hex, 4, 2)),
        ];
    }
}
