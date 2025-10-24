<?php

namespace Tests\Unit;

use App\Helpers\VideoHelper;
use Tests\TestCase;

class SimpleVideoHelperTest extends TestCase
{
    public function test_is_video_returns_true_for_video_files(): void
    {
        $videoExtensions = ['mp4', 'webm', 'ogg', 'avi', 'mov', 'wmv', 'flv', 'm4v', 'mkv'];
        
        foreach ($videoExtensions as $extension) {
            $path = "test.{$extension}";
            $result = VideoHelper::isVideo($path);
            
            $this->assertTrue($result, "Failed for extension: {$extension}");
        }
    }

    public function test_is_video_returns_false_for_non_video_files(): void
    {
        $nonVideoExtensions = ['jpg', 'png', 'gif', 'pdf', 'txt', 'doc', 'mp3', 'wav'];
        
        foreach ($nonVideoExtensions as $extension) {
            $path = "test.{$extension}";
            $result = VideoHelper::isVideo($path);
            
            $this->assertFalse($result, "Should be false for extension: {$extension}");
        }
    }

    public function test_is_video_handles_case_insensitive_extensions(): void
    {
        $this->assertTrue(VideoHelper::isVideo('test.MP4'));
        $this->assertTrue(VideoHelper::isVideo('test.Mp4'));
        $this->assertTrue(VideoHelper::isVideo('test.mP4'));
        $this->assertFalse(VideoHelper::isVideo('test.JPG'));
        $this->assertFalse(VideoHelper::isVideo('test.PNG'));
    }

    public function test_get_mime_type_returns_correct_mime_types(): void
    {
        $mimeTypes = [
            'mp4' => 'video/mp4',
            'webm' => 'video/webm',
            'ogg' => 'video/ogg',
            'avi' => 'video/x-msvideo',
            'mov' => 'video/quicktime',
            'wmv' => 'video/x-ms-wmv',
            'flv' => 'video/x-flv',
            'm4v' => 'video/x-m4v',
            'mkv' => 'video/x-matroska'
        ];
        
        foreach ($mimeTypes as $extension => $expectedMimeType) {
            $path = "test.{$extension}";
            $result = VideoHelper::getMimeType($path);
            
            $this->assertEquals($expectedMimeType, $result, "Failed for extension: {$extension}");
        }
    }

    public function test_get_mime_type_returns_default_for_unknown_extension(): void
    {
        $path = 'test.unknown';
        $result = VideoHelper::getMimeType($path);
        
        $this->assertEquals('application/octet-stream', $result);
    }

    public function test_get_mime_type_handles_case_insensitive_extensions(): void
    {
        $this->assertEquals('video/mp4', VideoHelper::getMimeType('test.MP4'));
        $this->assertEquals('video/webm', VideoHelper::getMimeType('test.WEBM'));
    }

    public function test_is_video_handles_paths_with_directories(): void
    {
        $this->assertTrue(VideoHelper::isVideo('/path/to/video.mp4'));
        $this->assertTrue(VideoHelper::isVideo('videos/subfolder/movie.webm'));
        $this->assertFalse(VideoHelper::isVideo('/path/to/image.jpg'));
    }

    public function test_get_mime_type_handles_paths_with_directories(): void
    {
        $this->assertEquals('video/mp4', VideoHelper::getMimeType('/path/to/video.mp4'));
        $this->assertEquals('video/webm', VideoHelper::getMimeType('videos/subfolder/movie.webm'));
    }
}
