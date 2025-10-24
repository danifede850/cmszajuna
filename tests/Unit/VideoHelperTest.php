<?php

namespace Tests\Unit;

use App\Helpers\VideoHelper;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class VideoHelperTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        
        // Registrar la ruta de streaming para las pruebas
        Route::get('/video/stream/{disk}/{path}', function ($disk, $path) {
            return response('streaming video');
        })->name('video.stream');
    }

    public function test_stream_url_returns_correct_url_for_video_files(): void
    {
        $path = 'videos/test.mp4';
        $disk = 'public';
        
        $result = VideoHelper::streamUrl($path, $disk);
        
        $encodedPath = base64_encode($path);
        $expectedUrl = route('video.stream', [
            'disk' => $disk,
            'path' => $encodedPath
        ]);
        
        $this->assertEquals($expectedUrl, $result);
    }

    public function test_stream_url_handles_different_video_extensions(): void
    {
        $videoExtensions = ['mp4', 'webm', 'ogg', 'avi', 'mov', 'wmv', 'flv', 'm4v', 'mkv'];
        
        foreach ($videoExtensions as $extension) {
            $path = "videos/test.{$extension}";
            $result = VideoHelper::streamUrl($path, 'public');
            
            $this->assertStringContains('video/stream', $result);
        }
    }

    public function test_stream_url_returns_normal_url_for_non_video_files(): void
    {
        $path = 'images/test.jpg';
        $disk = 'public';
        
        // Mock Storage facade
        $this->app->instance('filesystem', new class {
            public function disk($name) {
                return new class {
                    public function url($path) {
                        return "http://localhost/storage/{$path}";
                    }
                };
            }
        });
        
        $result = VideoHelper::streamUrl($path, $disk);
        
        $this->assertStringContains('storage/', $result);
    }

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

    public function test_stream_url_encodes_path_correctly(): void
    {
        $path = 'videos/test with spaces.mp4';
        $disk = 'public';
        
        $result = VideoHelper::streamUrl($path, $disk);
        
        $encodedPath = base64_encode($path);
        $this->assertStringContains($encodedPath, $result);
    }

    public function test_stream_url_handles_empty_path(): void
    {
        $path = '';
        $disk = 'public';
        
        $result = VideoHelper::streamUrl($path, $disk);
        
        $encodedPath = base64_encode($path);
        $this->assertStringContains($encodedPath, $result);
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
