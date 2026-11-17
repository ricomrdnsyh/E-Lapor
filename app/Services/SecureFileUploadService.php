<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SecureFileUploadService
{
    public const MAX_FILE_SIZE_BYTES = 5 * 1024 * 1024;
    public const MAX_IMAGE_DIMENSION = 10000;
    public const MAX_IMAGE_PIXELS = 40_000_000;

    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'pdf'];
    private const IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png'];
    private const ALLOWED_MIME_TYPES = [
        'image/jpeg',
        'image/png',
        'application/pdf',
    ];

    private const DANGEROUS_EXTENSIONS = [
        'php', 'php2', 'php3', 'php4', 'php5', 'php7', 'php8',
        'phtml', 'pht', 'phps', 'phar', 'pgif', 'shtml',
        'htaccess', 'htpasswd', 'ini', 'cgi', 'pl', 'py', 'rb',
        'sh', 'bash', 'bat', 'cmd', 'exe', 'dll', 'msi',
        'jsp', 'jspx', 'asp', 'aspx', 'asa', 'cer', 'cdx', 'cfm',
        'js', 'mjs', 'html', 'htm', 'xhtml', 'svg', 'svgz',
        'xml', 'xsl', 'swf', 'fla', 'vbe', 'vbs', 'wsf',
    ];

    private string $storageDirectory;

    public function __construct(?string $storageDirectory = null)
    {
        $this->storageDirectory = $storageDirectory
            ?? storage_path('app/private/uploads/laporan');
    }

    /**
     * Validate, sanitize, and store a landing-page report attachment in private storage.
     *
     * @throws ValidationException
     */
    public function storeLandingAttachment(UploadedFile $file): string
    {
        $realPath = $this->validateUploadedFileObject($file);
        $clientExt = $this->validateClientFilename($file->getClientOriginalName());
        $mimeType = $this->detectAndMatchMimeType($realPath, $clientExt);

        $contents = @file_get_contents($realPath);
        if ($contents === false || $contents === '') {
            $this->failValidation('File lampiran tidak dapat dibaca atau kosong.');
        }

        $this->assertNoEmbeddedServerScripts($contents);

        File::ensureDirectoryExists($this->storageDirectory, 0755, true);

        if ($mimeType === 'application/pdf') {
            $this->validatePdfContents($contents);

            return $this->storePdf($contents);
        }

        return $this->reencodeAndStoreImage($realPath, $contents, $mimeType);
    }

    /**
     * Remove a previously stored attachment from private storage.
     */
    public function deleteLandingAttachment(?string $filename): void
    {
        if (!$filename) {
            return;
        }

        $safeName = basename($filename);
        if ($safeName !== $filename || str_contains($safeName, '..')) {
            return;
        }

        $targetPath = $this->storageDirectory . DIRECTORY_SEPARATOR . $safeName;
        if (is_file($targetPath)) {
            @unlink($targetPath);
        }
    }

    private function validateUploadedFileObject(UploadedFile $file): string
    {
        if (!$file->isValid()) {
            $this->failValidation('File gagal diunggah. Silakan coba lagi.');
        }

        $realPath = $file->getRealPath();
        if ($realPath === false || !is_file($realPath)) {
            $this->failValidation('File sementara tidak ditemukan.');
        }

        $size = $file->getSize();
        if ($size === false || $size <= 0) {
            $this->failValidation('File lampiran tidak boleh kosong.');
        }

        if ($size > self::MAX_FILE_SIZE_BYTES) {
            $this->failValidation('Ukuran file terlalu besar. Maksimal 5 MB.');
        }

        return $realPath;
    }

    private function validateClientFilename(string $originalName): string
    {
        if (
            $originalName === '' ||
            str_contains($originalName, "\0") ||
            str_contains($originalName, '/') ||
            str_contains($originalName, '\\') ||
            str_contains($originalName, '..') ||
            preg_match('/[\x00-\x1F\x7F]/', $originalName)
        ) {
            $this->failValidation('Nama file lampiran tidak valid.');
        }

        $trimmed = trim($originalName);
        if ($trimmed !== $originalName || str_ends_with($trimmed, '.')) {
            $this->failValidation('Nama file lampiran tidak valid.');
        }

        $lowerName = strtolower($trimmed);
        if (in_array($lowerName, ['.htaccess', '.htpasswd', 'web.config'], true)) {
            $this->failValidation('Nama file tidak diizinkan.');
        }

        $segments = explode('.', $lowerName);
        if (count($segments) < 2) {
            $this->failValidation('File lampiran harus memiliki ekstensi yang valid.');
        }

        $finalExt = array_pop($segments);
        if (!in_array($finalExt, self::ALLOWED_EXTENSIONS, true)) {
            $this->failValidation('Ekstensi file harus berupa JPG, JPEG, PNG, atau PDF.');
        }

        // Reject double extensions such as shell.php.jpg or evil.phtml.png.
        foreach (array_slice($segments, 1) as $segment) {
            if (in_array($segment, self::DANGEROUS_EXTENSIONS, true)) {
                $this->failValidation('Nama file mengandung ekstensi ganda yang tidak diizinkan.');
            }
        }

        return $finalExt;
    }

    private function detectAndMatchMimeType(string $realPath, string $clientExt): string
    {
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($realPath);

        if (!is_string($mimeType) || !in_array($mimeType, self::ALLOWED_MIME_TYPES, true)) {
            $this->failValidation('Format file tidak didukung. Gunakan JPG, PNG, atau PDF yang valid.');
        }

        if ($clientExt === 'pdf' && $mimeType !== 'application/pdf') {
            $this->failValidation('Isi file tidak sesuai dengan ekstensi PDF.');
        }

        if (in_array($clientExt, self::IMAGE_EXTENSIONS, true) && $mimeType === 'application/pdf') {
            $this->failValidation('Isi file tidak sesuai dengan ekstensi gambar.');
        }

        return $mimeType;
    }

    private function assertNoEmbeddedServerScripts(string $contents): void
    {
        if (preg_match('/<\?php(?:\s|\/\*|\/\/|$)/i', $contents)) {
            $this->failValidation('File ditolak karena mengandung kode berbahaya.');
        }

        if (preg_match('/<\?=[^\x00-\x08\x0B\x0C\x0E-\x1F]{0,256}(?:\$_|system|exec|shell_exec|passthru|eval|base64_decode|assert|proc_open|popen|include|require)/i', $contents)) {
            $this->failValidation('File ditolak karena mengandung kode berbahaya.');
        }

        if (preg_match('/<script(?:\s|>)/i', $contents)) {
            $this->failValidation('File ditolak karena mengandung script yang tidak diizinkan.');
        }
    }

    private function validatePdfContents(string $contents): void
    {
        $trimmedStart = str_starts_with($contents, "\xEF\xBB\xBF")
            ? substr($contents, 3)
            : $contents;

        if (!str_starts_with($trimmedStart, '%PDF-')) {
            $this->failValidation('File PDF tidak valid (header PDF tidak ditemukan).');
        }

        $tail = substr($contents, -4096);
        if (!str_contains($tail, '%%EOF')) {
            $this->failValidation('File PDF rusak atau tidak lengkap.');
        }

        // Inspect PDF object dictionaries outside binary streams to avoid false positives on compressed stream bytes.
        $nonStreamText = $this->stripPdfStreams($contents);
        if (preg_match('#/(?:JavaScript|JS|Launch|RichMedia|EmbeddedFile|SubmitForm|ImportData)\b#i', $nonStreamText)) {
            $this->failValidation('File PDF mengandung fitur aktif atau lampiran tersembunyi yang tidak diizinkan.');
        }
    }

    private function stripPdfStreams(string $contents): string
    {
        $result = '';
        $offset = 0;
        $length = strlen($contents);

        while ($offset < $length) {
            $streamPos = strpos($contents, 'stream', $offset);
            if ($streamPos === false) {
                $result .= substr($contents, $offset);
                break;
            }

            $result .= substr($contents, $offset, $streamPos - $offset);

            $endStreamPos = strpos($contents, 'endstream', $streamPos + 6);
            if ($endStreamPos === false) {
                break;
            }

            $result .= ' stream endstream ';
            $offset = $endStreamPos + 9;
        }

        return $result;
    }

    private function storePdf(string $contents): string
    {
        $filename = Str::uuid()->toString() . '.pdf';
        $targetPath = $this->storageDirectory . DIRECTORY_SEPARATOR . $filename;

        if (@file_put_contents($targetPath, $contents, LOCK_EX) === false) {
            $this->failValidation('Gagal menyimpan file lampiran PDF.');
        }

        return $filename;
    }

    private function reencodeAndStoreImage(string $realPath, string $contents, string $mimeType): string
    {
        $expectedType = $mimeType === 'image/png' ? IMAGETYPE_PNG : IMAGETYPE_JPEG;
        $this->assertImageSignature($contents, $expectedType);

        $detectedType = @exif_imagetype($realPath);
        if ($detectedType !== $expectedType) {
            $this->failValidation('File gambar tidak valid atau rusak.');
        }

        $imageInfo = @getimagesize($realPath);
        if ($imageInfo === false || $imageInfo[2] !== $expectedType) {
            $this->failValidation('File gambar tidak valid atau rusak.');
        }

        $width = (int) ($imageInfo[0] ?? 0);
        $height = (int) ($imageInfo[1] ?? 0);
        if (
            $width < 1 ||
            $height < 1 ||
            $width > self::MAX_IMAGE_DIMENSION ||
            $height > self::MAX_IMAGE_DIMENSION ||
            ($width * $height) > self::MAX_IMAGE_PIXELS
        ) {
            $this->failValidation('Dimensi gambar tidak valid atau terlalu besar.');
        }

        return $expectedType === IMAGETYPE_PNG
            ? $this->reencodePng($realPath)
            : $this->reencodeJpeg($realPath);
    }

    private function assertImageSignature(string $contents, int $expectedType): void
    {
        if ($expectedType === IMAGETYPE_JPEG && !str_starts_with($contents, "\xFF\xD8\xFF")) {
            $this->failValidation('Header file JPEG tidak valid.');
        }

        if ($expectedType === IMAGETYPE_PNG && !str_starts_with($contents, "\x89PNG\r\n\x1A\n")) {
            $this->failValidation('Header file PNG tidak valid.');
        }
    }

    private function reencodeJpeg(string $realPath): string
    {
        $image = @imagecreatefromjpeg($realPath);
        if (!$image) {
            $this->failValidation('File JPEG tidak valid atau rusak.');
        }

        $image = $this->applyExifOrientation($image, $realPath);

        $filename = Str::uuid()->toString() . '.jpg';
        $targetPath = $this->storageDirectory . DIRECTORY_SEPARATOR . $filename;

        $saved = @imagejpeg($image, $targetPath, 88);
        unset($image);

        if (!$saved || !is_file($targetPath)) {
            @unlink($targetPath);
            $this->failValidation('Gagal memproses ulang gambar JPEG.');
        }

        return $filename;
    }

    private function reencodePng(string $realPath): string
    {
        $image = @imagecreatefrompng($realPath);
        if (!$image) {
            $this->failValidation('File PNG tidak valid atau rusak.');
        }

        if (function_exists('imagepalettetotruecolor') && !imageistruecolor($image)) {
            @imagepalettetotruecolor($image);
        }

        imagealphablending($image, false);
        imagesavealpha($image, true);

        $filename = Str::uuid()->toString() . '.png';
        $targetPath = $this->storageDirectory . DIRECTORY_SEPARATOR . $filename;

        $saved = @imagepng($image, $targetPath, 6);
        unset($image);

        if (!$saved || !is_file($targetPath)) {
            @unlink($targetPath);
            $this->failValidation('Gagal memproses ulang gambar PNG.');
        }

        return $filename;
    }

    private function applyExifOrientation(\GdImage $image, string $realPath): \GdImage
    {
        if (!function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($realPath);
        $orientation = is_array($exif) ? ($exif['Orientation'] ?? null) : null;

        $rotated = match ($orientation) {
            3 => @imagerotate($image, 180, 0),
            6 => @imagerotate($image, -90, 0),
            8 => @imagerotate($image, 90, 0),
            default => false,
        };

        if ($rotated instanceof \GdImage) {
            unset($image);

            return $rotated;
        }

        return $image;
    }

    private function failValidation(string $message): never
    {
        throw ValidationException::withMessages([
            'lampiran_file' => [$message],
        ]);
    }
}
