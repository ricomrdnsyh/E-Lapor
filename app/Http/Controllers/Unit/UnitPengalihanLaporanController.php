<?php

namespace App\Http\Controllers\Unit;

use App\Http\Controllers\Controller;
use App\Models\HistoryLaporan;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\PengalihanLaporan;
use App\Models\SubKategori;
use App\Models\Unit;
use App\Services\TelegramNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class UnitPengalihanLaporanController extends Controller
{
    public function store(Request $request, string $id)
    {
        $validated = $request->validate([
            'unit_tujuan_id'         => 'required|integer|exists:unit,id_unit',
            'kategori_tujuan_id'     => 'required|integer|exists:kategori,id_kategori',
            'sub_kategori_tujuan_id' => 'nullable|integer|exists:sub_kategori,id_sub',
            'alasan_pengalihan'      => 'required|string|max:1000',
        ], [
            'unit_tujuan_id.required'     => 'Unit tujuan wajib dipilih.',
            'unit_tujuan_id.exists'       => 'Unit tujuan tidak valid.',
            'kategori_tujuan_id.required' => 'Kategori tujuan wajib dipilih.',
            'kategori_tujuan_id.exists'   => 'Kategori tujuan tidak valid.',
            'sub_kategori_tujuan_id.exists' => 'Sub kategori tujuan tidak valid.',
            'alasan_pengalihan.required'  => 'Alasan pengalihan wajib diisi.',
            'alasan_pengalihan.max'       => 'Alasan pengalihan maksimal 1000 karakter.',
        ]);

        $history = $this->findOwnedHistoryOrFail($id);
        $laporan = $history->laporan;

        if (!$laporan) {
            return $this->errorResponse($request, 'Data laporan tidak ditemukan.', 404);
        }

        $unitTujuan = Unit::where('id_unit', $validated['unit_tujuan_id'])
            ->where('status', 'aktif')
            ->first();

        if (!$unitTujuan) {
            throw ValidationException::withMessages([
                'unit_tujuan_id' => 'Unit tujuan tidak aktif atau tidak ditemukan.',
            ]);
        }

        $kategoriTujuan = Kategori::where('id_kategori', $validated['kategori_tujuan_id'])
            ->where('unit_id', $unitTujuan->id_unit)
            ->first();

        if (!$kategoriTujuan) {
            throw ValidationException::withMessages([
                'kategori_tujuan_id' => 'Kategori tujuan tidak sesuai dengan unit yang dipilih.',
            ]);
        }

        $subKategoriTujuanId = $validated['sub_kategori_tujuan_id'] ?? null;
        if ($subKategoriTujuanId) {
            $subValid = SubKategori::where('id_sub', $subKategoriTujuanId)
                ->where('kategori_id', $kategoriTujuan->id_kategori)
                ->exists();

            if (!$subValid) {
                throw ValidationException::withMessages([
                    'sub_kategori_tujuan_id' => 'Sub kategori tujuan tidak sesuai dengan kategori yang dipilih.',
                ]);
            }
        }

        $pengalihan = null;
        $blockMessage = null;

        DB::transaction(function () use (
            $laporan,
            $history,
            $validated,
            $subKategoriTujuanId,
            &$pengalihan,
            &$blockMessage
        ) {
            $lockedLaporan = Laporan::with('kategori')
                ->where('id_laporan', $laporan->id_laporan)
                ->lockForUpdate()
                ->first();

            $lockedHistory = HistoryLaporan::where('id_history', $history->id_history)
                ->lockForUpdate()
                ->first();

            if (!$lockedLaporan || !$lockedHistory) {
                $blockMessage = 'Data laporan tidak ditemukan.';
                return;
            }

            if ($lockedLaporan->status !== 'menunggu' || $lockedHistory->status !== 'menunggu') {
                $blockMessage = 'Pengalihan unit hanya dapat diajukan untuk laporan yang masih berstatus menunggu.';
                return;
            }

            if (PengalihanLaporan::where('laporan_id', $lockedLaporan->id_laporan)->pending()->exists()) {
                $blockMessage = 'Laporan ini sudah memiliki pengajuan pengalihan yang sedang menunggu persetujuan Admin.';
                return;
            }

            $unitAsalId = $lockedLaporan->kategori?->unit_id ?? Auth::user()?->unit_id;
            $sameUnit = (int) $unitAsalId === (int) $validated['unit_tujuan_id'];
            $sameKategori = (int) $lockedLaporan->kategori_id === (int) $validated['kategori_tujuan_id'];
            $sameSub = (int) ($lockedLaporan->sub_kategori_id ?? 0) === (int) ($subKategoriTujuanId ?? 0);

            if ($sameUnit && $sameKategori && $sameSub) {
                $blockMessage = 'Unit, kategori, dan sub kategori tujuan tidak boleh sama persis dengan kondisi laporan saat ini.';
                return;
            }

            $pengalihan = PengalihanLaporan::create([
                'laporan_id'             => $lockedLaporan->id_laporan,
                'history_id'             => $lockedHistory->id_history,
                'unit_asal_id'           => $unitAsalId,
                'kategori_asal_id'       => $lockedLaporan->kategori_id,
                'sub_kategori_asal_id'   => $lockedLaporan->sub_kategori_id,
                'unit_tujuan_id'         => $validated['unit_tujuan_id'],
                'kategori_tujuan_id'     => $validated['kategori_tujuan_id'],
                'sub_kategori_tujuan_id' => $subKategoriTujuanId,
                'diajukan_oleh'          => Auth::id(),
                'alasan_pengalihan'      => trim($validated['alasan_pengalihan']),
                'status'                 => 'pending',
            ]);
        });

        if ($blockMessage !== null) {
            return $this->errorResponse($request, $blockMessage, 422);
        }

        try {
            app(TelegramNotificationService::class)->notifyPengajuanPengalihan($pengalihan);
        } catch (\Exception $e) {
            Log::error('[TelegramNotif] Error pengajuan pengalihan: ' . $e->getMessage());
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Pengajuan pengalihan unit berhasil dikirim dan menunggu persetujuan Admin.',
                'data'    => $pengalihan,
            ]);
        }

        return redirect()
            ->route('unit.history-laporan.edit', $history->id_history)
            ->with('success', 'Pengajuan pengalihan unit berhasil dikirim dan menunggu persetujuan Admin.');
    }

    private function findOwnedHistoryOrFail(string $id): HistoryLaporan
    {
        $user = Auth::user();
        $kategoriIds = $user->kategoris()->pluck('kategori.id_kategori')->toArray();

        return HistoryLaporan::with(['laporan.kategori.unit'])
            ->whereHas('laporan', function ($laporanQuery) use ($user, $kategoriIds) {
                if ($user->unit_id) {
                    $laporanQuery->whereHas('units', function ($query) use ($user) {
                        $query->where('unit_id', $user->unit_id);
                    });
                } else {
                    $laporanQuery->whereRaw('0=1');
                }

                if (!empty($kategoriIds)) {
                    $laporanQuery->whereIn('kategori_id', $kategoriIds);
                }
            })
            ->findOrFail($id);
    }

    private function errorResponse(Request $request, string $message, int $status = 422)
    {
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status'  => 'error',
                'message' => $message,
            ], $status);
        }

        return redirect()->back()->withInput()->with('failed', $message);
    }
}
