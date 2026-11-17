<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LaporanAttachmentController extends Controller
{
    private const INLINE_SAFE_MIMES = [
        'image/jpeg',
        'image/png',
        'application/pdf',
    ];

    public function show(string $filename): BinaryFileResponse
    {
        $safeName = $this->sanitizeFilename($filename);
        $laporan = Laporan::where('lampiran_file', $safeName)->first();
        abort_if(!$laporan, 404);

        $this->authorizeAccess($laporan);

        $resolvedPath = $this->resolveExistingAttachmentPath($safeName);
        abort_if($resolvedPath === null, 404);

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $detectedMime = $finfo->file($resolvedPath) ?: 'application/octet-stream';
        $isInlineSafe = in_array($detectedMime, self::INLINE_SAFE_MIMES, true);

        $contentType = $isInlineSafe ? $detectedMime : 'application/octet-stream';
        $disposition = $isInlineSafe ? 'inline' : 'attachment';
        $downloadName = preg_replace('/[^A-Za-z0-9._-]/', '_', $safeName) ?: 'lampiran';

        return response()->file($resolvedPath, [
            'Content-Type' => $contentType,
            'Content-Disposition' => "{$disposition}; filename=\"{$downloadName}\"",
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }

    private function sanitizeFilename(string $filename): string
    {
        abort_if(
            $filename === '' ||
            str_contains($filename, '/') ||
            str_contains($filename, '\\') ||
            str_contains($filename, '..') ||
            preg_match('/[\x00-\x1F\x7F]/', $filename) ||
            basename($filename) !== $filename,
            404
        );

        return $filename;
    }

    private function authorizeAccess(Laporan $laporan): void
    {
        $user = Auth::user();
        abort_if(!$user, 403);

        if (in_array($user->role, ['admin', 'pimpinan'], true)) {
            return;
        }

        if ($user->role !== 'unit' || !$user->unit_id) {
            abort(403);
        }

        $belongsToUnit = $laporan->units()->where('unit_id', $user->unit_id)->exists();
        abort_if(!$belongsToUnit, 403);

        $kategoriIds = $user->kategoris()->pluck('kategori.id_kategori')->toArray();
        if (!empty($kategoriIds) && !in_array($laporan->kategori_id, $kategoriIds, true)) {
            abort(403);
        }
    }

    private function resolveExistingAttachmentPath(string $safeName): ?string
    {
        $searchBases = [
            storage_path('app/private/uploads/laporan'),
            public_path('uploads/laporan'),
        ];

        foreach ($searchBases as $baseDir) {
            $realBase = realpath($baseDir);
            if ($realBase === false) {
                continue;
            }

            $realTarget = realpath($realBase . DIRECTORY_SEPARATOR . $safeName);
            if (
                $realTarget !== false &&
                is_file($realTarget) &&
                str_starts_with($realTarget, $realBase . DIRECTORY_SEPARATOR)
            ) {
                return $realTarget;
            }
        }

        return null;
    }
}
