<?php

namespace Tests\Unit;

use App\Services\SecureFileUploadService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class SecureFileUploadServiceTest extends TestCase
{
    private string $tempDir;
    private string $storageDir;
    private SecureFileUploadService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tempDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'elapor_upload_test_' . uniqid();
        $this->storageDir = storage_path('app/private/uploads/laporan_test_' . uniqid());
        File::ensureDirectoryExists($this->tempDir);

        $this->service = new SecureFileUploadService($this->storageDir);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->tempDir);
        File::deleteDirectory($this->storageDir);

        parent::tearDown();
    }

    private function createUploadedFile(string $originalName, string $bytes, string $mime = 'application/octet-stream'): UploadedFile
    {
        $path = $this->tempDir . DIRECTORY_SEPARATOR . uniqid('src_', true) . '.tmp';
        file_put_contents($path, $bytes);

        return new UploadedFile($path, $originalName, $mime, null, true);
    }

    private function createValidJpegBytes(int $width = 40, int $height = 30): string
    {
        $img = imagecreatetruecolor($width, $height);
        $bg = imagecolorallocate($img, 31, 71, 136);
        imagefill($img, 0, 0, $bg);
        ob_start();
        imagejpeg($img, null, 90);
        $bytes = (string) ob_get_clean();
        unset($img);

        return $bytes;
    }

    private function createValidPngBytes(int $width = 40, int $height = 30): string
    {
        $img = imagecreatetruecolor($width, $height);
        imagealphablending($img, false);
        imagesavealpha($img, true);
        $transparent = imagecolorallocatealpha($img, 0, 120, 255, 60);
        imagefill($img, 0, 0, $transparent);
        ob_start();
        imagepng($img, null, 6);
        $bytes = (string) ob_get_clean();
        unset($img);

        return $bytes;
    }

    private function createMinimalValidPdfBytes(string $extraObject = ''): string
    {
        $obj1 = "1 0 obj\n<< /Type /Catalog /Pages 2 0 R {$extraObject}>>\nendobj\n";
        $obj2 = "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n";
        $obj3 = "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 200 200] >>\nendobj\n";

        $body = "%PDF-1.4\n";
        $off1 = strlen($body);
        $body .= $obj1;
        $off2 = strlen($body);
        $body .= $obj2;
        $off3 = strlen($body);
        $body .= $obj3;

        $xrefOffset = strlen($body);
        $body .= "xref\n0 4\n0000000000 65535 f \n";
        $body .= sprintf("%010d 00000 n \n", $off1);
        $body .= sprintf("%010d 00000 n \n", $off2);
        $body .= sprintf("%010d 00000 n \n", $off3);
        $body .= "trailer\n<< /Size 4 /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF\n";

        return $body;
    }

    public function test_rejects_php_file_disguised_with_jpeg_magic_bytes(): void
    {
        $payload = "\xFF\xD8\xFF\xE0<?php system(\$_GET['cmd']); ?>";
        $file = $this->createUploadedFile('mkt4722.php', $payload, 'image/jpeg');

        $this->expectException(ValidationException::class);
        $this->service->storeLandingAttachment($file);
    }

    public function test_rejects_double_extension_php_jpg_polyglot(): void
    {
        $validJpeg = $this->createValidJpegBytes();
        $polyglot = $validJpeg . "\n<?php echo shell_exec(\$_GET['c']); ?>";
        $file = $this->createUploadedFile('shell.php.jpg', $polyglot, 'image/jpeg');

        $this->expectException(ValidationException::class);
        $this->service->storeLandingAttachment($file);
    }

    public function test_rejects_double_extension_even_when_image_is_clean(): void
    {
        $validJpeg = $this->createValidJpegBytes();
        $file = $this->createUploadedFile('mkt4722.php.jpg', $validJpeg, 'image/jpeg');

        $this->expectException(ValidationException::class);
        $this->service->storeLandingAttachment($file);
    }

    public function test_rejects_fake_one_kb_image_file(): void
    {
        $fake = "\xFF\xD8\xFF\xE0\x00\x10JFIF\x00\x01\x01\x00\x00\x01\x00\x01\x00\x00" . str_repeat('A', 512);
        $file = $this->createUploadedFile('poc5.jpg', $fake, 'image/jpeg');

        $this->expectException(ValidationException::class);
        $this->service->storeLandingAttachment($file);
    }

    public function test_rejects_valid_jpeg_with_appended_php_payload(): void
    {
        $polyglot = $this->createValidJpegBytes() . '<?php phpinfo(); ?>';
        $file = $this->createUploadedFile('qaimg.jpg', $polyglot, 'image/jpeg');

        $this->expectException(ValidationException::class);
        $this->service->storeLandingAttachment($file);
    }

    public function test_rejects_svg_renamed_to_jpg(): void
    {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" onload="alert(1)"><script>alert(1)</script></svg>';
        $file = $this->createUploadedFile('xss.jpg', $svg, 'image/jpeg');

        $this->expectException(ValidationException::class);
        $this->service->storeLandingAttachment($file);
    }

    public function test_rejects_pdf_containing_php_code(): void
    {
        $pdf = $this->createMinimalValidPdfBytes() . "\n<?php system(\$_GET['x']); ?>";
        $file = $this->createUploadedFile('evil.pdf', $pdf, 'application/pdf');

        $this->expectException(ValidationException::class);
        $this->service->storeLandingAttachment($file);
    }

    public function test_rejects_pdf_containing_javascript_action(): void
    {
        $pdf = $this->createMinimalValidPdfBytes('/OpenAction << /S /JavaScript /JS (app.alert(1)) >> ');
        $file = $this->createUploadedFile('js.pdf', $pdf, 'application/pdf');

        $this->expectException(ValidationException::class);
        $this->service->storeLandingAttachment($file);
    }

    public function test_rejects_invalid_pdf_missing_eof(): void
    {
        $brokenPdf = "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\n";
        $file = $this->createUploadedFile('broken.pdf', $brokenPdf, 'application/pdf');

        $this->expectException(ValidationException::class);
        $this->service->storeLandingAttachment($file);
    }

    public function test_rejects_image_renamed_as_pdf(): void
    {
        $jpeg = $this->createValidJpegBytes();
        $file = $this->createUploadedFile('not_a_pdf.pdf', $jpeg, 'application/pdf');

        $this->expectException(ValidationException::class);
        $this->service->storeLandingAttachment($file);
    }

    public function test_accepts_valid_jpeg_and_reencodes_with_uuid_filename(): void
    {
        // Append benign trailing comment bytes (non-PHP) to verify GD re-encoding strips trailing bytes
        $rawBytes = $this->createValidJpegBytes(80, 60) . 'BENIGN_TRAILING_GARBAGE';
        $file = $this->createUploadedFile('bukti_kerusakan.jpg', $rawBytes, 'image/jpeg');

        $storedName = $this->service->storeLandingAttachment($file);

        $this->assertMatchesRegularExpression('/^[0-9a-f\-]{36}\.jpg$/', $storedName);
        $storedPath = $this->storageDir . DIRECTORY_SEPARATOR . $storedName;
        $this->assertFileExists($storedPath);

        $savedContents = file_get_contents($storedPath);
        $this->assertStringNotContainsString('BENIGN_TRAILING_GARBAGE', $savedContents);
        $info = getimagesize($storedPath);
        $this->assertSame(80, $info[0]);
        $this->assertSame(60, $info[1]);
        $this->assertSame(IMAGETYPE_JPEG, $info[2]);
    }

    public function test_accepts_valid_png_and_preserves_clean_png_output(): void
    {
        $rawBytes = $this->createValidPngBytes(50, 40) . 'TRAILING_COMMENT';
        $file = $this->createUploadedFile('Screenshot (209).png', $rawBytes, 'image/png');

        $storedName = $this->service->storeLandingAttachment($file);

        $this->assertMatchesRegularExpression('/^[0-9a-f\-]{36}\.png$/', $storedName);
        $storedPath = $this->storageDir . DIRECTORY_SEPARATOR . $storedName;
        $this->assertFileExists($storedPath);

        $savedContents = file_get_contents($storedPath);
        $this->assertStringNotContainsString('TRAILING_COMMENT', $savedContents);
        $info = getimagesize($storedPath);
        $this->assertSame(50, $info[0]);
        $this->assertSame(40, $info[1]);
        $this->assertSame(IMAGETYPE_PNG, $info[2]);
    }

    public function test_accepts_jpeg_content_with_png_client_extension_and_saves_as_jpg(): void
    {
        $jpegBytes = $this->createValidJpegBytes(32, 32);
        $file = $this->createUploadedFile('profile.png', $jpegBytes, 'image/png');

        $storedName = $this->service->storeLandingAttachment($file);

        $this->assertMatchesRegularExpression('/^[0-9a-f\-]{36}\.jpg$/', $storedName);
        $this->assertFileExists($this->storageDir . DIRECTORY_SEPARATOR . $storedName);
    }

    public function test_accepts_valid_pdf_with_harmless_open_action_zoom(): void
    {
        $pdfBytes = $this->createMinimalValidPdfBytes('/OpenAction [3 0 R /XYZ null null 0] ');
        $file = $this->createUploadedFile('SURAT_PKL_13012913_1.pdf', $pdfBytes, 'application/pdf');

        $storedName = $this->service->storeLandingAttachment($file);

        $this->assertMatchesRegularExpression('/^[0-9a-f\-]{36}\.pdf$/', $storedName);
        $this->assertFileExists($this->storageDir . DIRECTORY_SEPARATOR . $storedName);
    }

    public function test_rejects_short_echo_php_webshell_appended_to_jpeg(): void
    {
        $polyglot = $this->createValidJpegBytes() . '<?= system($_GET["c"]); ?>';
        $file = $this->createUploadedFile('short_echo.jpg', $polyglot, 'image/jpeg');

        $this->expectException(ValidationException::class);
        $this->service->storeLandingAttachment($file);
    }

    public function test_accepts_jpeg_when_binary_bytes_resemble_short_echo_separated_by_control_bytes(): void
    {
        $bytes = $this->createValidJpegBytes() . "\x3C\x3F\x3D\x00\x01\x02\$_";
        $file = $this->createUploadedFile('camera_photo.jpg', $bytes, 'image/jpeg');

        $storedName = $this->service->storeLandingAttachment($file);

        $this->assertMatchesRegularExpression('/^[0-9a-f\-]{36}\.jpg$/', $storedName);
        $saved = file_get_contents($this->storageDir . DIRECTORY_SEPARATOR . $storedName);
        $this->assertStringNotContainsString("\x00\x01\x02\$_", $saved);
    }

    public function test_rejects_htaccess_and_trailing_dot_filenames(): void
    {
        $file = $this->createUploadedFile('.htaccess', 'php_flag engine on', 'text/plain');

        $this->expectException(ValidationException::class);
        $this->service->storeLandingAttachment($file);
    }
}
