<?php

namespace Tests\Unit;

use App\Support\ImageUpload;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ImageUploadTest extends TestCase
{
    public function test_large_photos_are_shrunk_to_webp(): void
    {
        $name = ImageUpload::save(UploadedFile::fake()->image('dish.png', 3000, 1500), 'uploads/test-tmp');
        $path = public_path('uploads/test-tmp/'.$name);

        $this->assertStringEndsWith('.webp', $name);
        $this->assertSame([1200, 600], array_slice(getimagesize($path), 0, 2));

        unlink($path);
        rmdir(dirname($path));
    }
}
