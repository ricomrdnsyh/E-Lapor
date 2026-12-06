<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HistoryLaporan;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\LogStatusLaporan;
use App\Models\PengalihanLaporan;
use App\Models\SubKategori;
use App\Models\Unit;
use App\Services\TelegramNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\Facades\DataTables;

class AdminPengalihanLaporanController extends Controller
{
    public function index()
    {
        $units = Unit::where('status', 'aktif')
            ->has('kategoris')
            ->orderBy('nama_unit')
            ->get();

        $pendingCount = PengalihanLaporan::pending()->count();

        return view('admin.pengalihan-laporan.index', compact('units', 'pendingCount'));
    }

    public function getData(Request $request)
    {
        $query = PengalihanLaporan::with([
            'laporan',
            'unitAsal',
            'kategoriAsal',
            'subKategoriAsal',
            'unitTujuan',
            'kategoriTujuan',
            'subKategoriTujuan',
            'unitDisetujui',
            'kategoriDisetujui',
            'subKategoriDisetujui',
            'pengaju',
            'pemroses',
        ])
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->orderByDesc('id_pengalihan');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('unit_asal_id')) {
            $query->where('unit_asal_id', $request->unit_asal_id);
        }

        if ($request->filled('unit_tujuan_id')) {
            $query->where('unit_tujuan_id', $request->unit_tujuan_id);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        return DataTables::of($query)
            ->addColumn('kode_tiket', function ($row) {
                return $row->laporan?->kode_tiket ?? '-';
            })
            ->addColumn('judul_laporan', function ($row) {
                return $row->laporan?->judul_laporan ? Str::limit($row->laporan->judul_laporan, 70) : '-';
            })
            ->addColumn('asal', function ($row) {
                $unit = e($row->unitAsal?->nama_unit ?? '-');
                $kat = e($row->kategoriAsal?->nama_kategori ?? '-');
                $sub = $row->subKategoriAsal?->nama_sub;
                $html = '<div class="fw-bold text-gray-800">' . $unit . '</div>'
                    . '<div class="text-muted fs-8">' . $kat . ($sub ? ' / ' . e($sub) : '') . '</div>';
                return $html;
            })
            ->addColumn('usulan', function ($row) {
                $unit = e($row->unitTujuan?->nama_unit ?? '-');
                $kat = e($row->kategoriTujuan?->nama_kategori ?? '-');
                $sub = $row->subKategoriTujuan?->nama_sub;
                $html = '<div class="fw-bold text-primary">' . $unit . '</div>'
                    . '<div class="text-muted fs-8">' . $kat . ($sub ? ' / ' . e($sub) : '') . '</div>';
                return $html;
            })
            ->addColumn('pengaju_alasan', function ($row) {
                $pengaju = e($row->pengaju?->nama ?? '-');
                $alasan = e(Str::limit($row->alasan_pengalihan, 80));
                return '<div class="fw-semibold text-gray-800">' . $pengaju . '</div>'
                    . '<div class="text-muted fs-8">' . $alasan . '</div>';
            })
            ->editColumn('status', function ($row) {
                return match ($row->status) {
                    'pending'   => '<span class="badge text-white bg-warning">Menunggu</span>',
                    'disetujui' => '<span class="badge text-white bg-success">Disetujui</span>',
                    'ditolak'   => '<span class="badge text-white bg-danger">Ditolak</span>',
                    default     => '<span class="badge text-white bg-secondary">' . e($row->status) . '</span>',
                };
            })
            ->addColumn('keputusan', function ($row) {
                if ($row->status === 'pending') {
                    return '<span class="badge badge-light-secondary text-gray-700 fw-semibold px-3 py-2">Belum diproses</span>';
                }

                $admin = e($row->pemroses?->nama ?? 'Admin');
                if ($row->status === 'disetujui') {
                    $unit = e($row->unitDisetujui?->nama_unit ?? '-');
                    $kat = e($row->kategoriDisetujui?->nama_kategori ?? '-');
                    $sub = $row->subKategoriDisetujui?->nama_sub;
                    return '<span class="badge badge-light-success text-success fw-semibold mb-1">Dialihkan</span>'
                        . '<div class="fw-bold text-gray-800 fs-7">' . $unit . '</div>'
                        . '<div class="text-muted fs-8">' . $kat . ($sub ? ' / ' . e($sub) : '') . '</div>'
                        . '<div class="text-muted fs-9">Oleh: ' . $admin . '</div>';
                }

                $catatan = e(Str::limit($row->catatan_admin ?? '-', 60));
                return '<span class="badge badge-light-danger text-danger fw-semibold mb-1">Ditolak</span>'
                    . '<div class="text-gray-700 fs-8">' . $catatan . '</div>'
                    . '<div class="text-muted fs-9">Oleh: ' . $admin . '</div>';
            })
            ->addColumn('tgl_pengajuan', function ($row) {
                if (!$row->created_at) {
                    return '-';
                }
                $date = $row->created_at->copy()->setTimezone('Asia/Jakarta')->locale('id');
                return $date->translatedFormat('d F Y, H:i') . '<br><small class="text-muted">' . $date->diffForHumans() . '</small>';
            })
            ->addColumn('action', function ($row) {
                if ($row->status === 'pending') {
                    return '<div class="text-center">
                                <a href="javascript:void(0)"
                                    class="btn btn-sm btn-light btn-active-light-warning text-center btn-review"
                                    data-id="' . $row->id_pengalihan . '"
                                    data-bs-toggle="tooltip" title="Tinjau & Putuskan" data-bs-title="Tinjau & Putuskan">
                                    <i class="fas fa-exchange-alt"></i>
                                </a>
                            </div>';
                }

                return '<div class="text-center">
                            <a href="javascript:void(0)"
                                class="btn btn-sm btn-light btn-active-light-info text-center btn-review"
                                data-id="' . $row->id_pengalihan . '"
                                data-bs-toggle="tooltip" title="Detail" data-bs-title="Detail">
                                <i class="fa fa-file-alt"></i>
                            </a>
                        </div>';
            })
            ->filterColumn('kode_tiket', function ($query, $keyword) {
                $query->whereHas('laporan', function ($q) use ($keyword) {
                    $q->where('kode_tiket', 'like', "%{$keyword}%");
                });
            })
            ->filterColumn('judul_laporan', function ($query, $keyword) {
                $query->whereHas('laporan', function ($q) use ($keyword) {
                    $q->where('judul_laporan', 'like', "%{$keyword}%");
                });
            })
            ->rawColumns(['asal', 'usulan', 'pengaju_alasan', 'status', 'keputusan', 'tgl_pengajuan', 'action'])
            ->make(true);
    }

    public function show(string $id)
    {
        $pengalihan = PengalihanLaporan::with([
            'laporan.ruangan.lantai.gedung',
            'laporan.kategori.unit',
            'laporan.subKategori',
            'unitAsal',
            'kategoriAsal',
            'subKategoriAsal',
            'unitTujuan',
            'kategoriTujuan',
            'subKategoriTujuan',
            'unitDisetujui',
            'kategoriDisetujui',
            'subKategoriDisetujui',
            'pengaju.unit',
            'pemroses',
        ])->findOrFail($id);

        $lampiranUrl = null;
        if ($pengalihan->laporan?->lampiran_file) {
            $lampiranUrl = route('lampiran.laporan', ['filename' => $pengalihan->laporan->lampiran_file]);
        }

        return response()->json([
            'pengalihan'           => $pengalihan,
            'lampiran_url'         => $lampiranUrl,
            'created_at_formatted' => $pengalihan->created_at
                ? $pengalihan->created_at->copy()->setTimezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i')
                : '-',
            'diproses_at_formatted' => $pengalihan->diproses_at
                ? $pengalihan->diproses_at->copy()->setTimezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i')
                : '-',
            'tgl_kejadian_formatted' => $pengalihan->laporan?->tgl_kejadian
                ? $pengalihan->laporan->tgl_kejadian->copy()->setTimezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i')
                : '-',
        ]);
    }

    public function approve(Request $request, string $id)
    {
        $validated = $request->validate([
            'unit_disetujui_id'         => 'required|integer|exists:unit,id_unit',
            'kategori_disetujui_id'     => 'required|integer|exists:kategori,id_kategori',
            'sub_kategori_disetujui_id' => 'nullable|integer|exists:sub_kategori,id_sub',
            'catatan_admin'             => 'nullable|string|max:1000',
        ], [
            'unit_disetujui_id.required'     => 'Unit tujuan final wajib dipilih.',
            'unit_disetujui_id.exists'       => 'Unit tujuan final tidak valid.',
            'kategori_disetujui_id.required' => 'Kategori tujuan final wajib dipilih.',
            'kategori_disetujui_id.exists'   => 'Kategori tujuan final tidak valid.',
            'sub_kategori_disetujui_id.exists' => 'Sub kategori tujuan final tidak valid.',
            'catatan_admin.max'              => 'Catatan admin maksimal 1000 karakter.',
        ]);

        $unitDisetujui = Unit::where('id_unit', $validated['unit_disetujui_id'])
            ->where('status', 'aktif')
            ->first();

        if (!$unitDisetujui) {
            throw ValidationException::withMessages([
                'unit_disetujui_id' => 'Unit tujuan tidak aktif atau tidak ditemukan.',
            ]);
        }

        $kategoriDisetujui = Kategori::where('id_kategori', $validated['kategori_disetujui_id'])
            ->where('unit_id', $unitDisetujui->id_unit)
            ->first();

        if (!$kategoriDisetujui) {
            throw ValidationException::withMessages([
                'kategori_disetujui_id' => 'Kategori tujuan tidak sesuai dengan unit yang dipilih.',
            ]);
        }

        $subKategoriDisetujui = null;
        if (!empty($validated['sub_kategori_disetujui_id'])) {
            $subKategoriDisetujui = SubKategori::where('id_sub', $validated['sub_kategori_disetujui_id'])
                ->where('kategori_id', $kategoriDisetujui->id_kategori)
                ->first();

            if (!$subKategoriDisetujui) {
                throw ValidationException::withMessages([
                    'sub_kategori_disetujui_id' => 'Sub kategori tujuan tidak sesuai dengan kategori yang dipilih.',
                ]);
            }
        }

        $blockMessage = null;
        $updatedLaporan = null;
        $updatedPengalihan = null;

        DB::transaction(function () use (
            $id,
            $validated,
            $unitDisetujui,
            $kategoriDisetujui,
            $subKategoriDisetujui,
            &$blockMessage,
            &$updatedLaporan,
            &$updatedPengalihan
        ) {
            $pengalihan = PengalihanLaporan::with(['unitAsal', 'kategoriAsal'])
                ->where('id_pengalihan', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pengalihan->status !== 'pending') {
                $blockMessage = 'Pengajuan pengalihan ini sudah diproses sebelumnya.';
                return;
            }

            $laporan = Laporan::where('id_laporan', $pengalihan->laporan_id)
                ->lockForUpdate()
                ->first();

            if (!$laporan) {
                $blockMessage = 'Laporan terkait tidak ditemukan.';
                return;
            }

            if ($laporan->status !== 'menunggu') {
                $blockMessage = 'Laporan sudah tidak berstatus menunggu sehingga tidak dapat dialihkan.';
                return;
            }

            $laporan->update([
                'kategori_id'     => $kategoriDisetujui->id_kategori,
                'sub_kategori_id' => $subKategoriDisetujui?->id_sub,
            ]);

            $unitIds = [$unitDisetujui->id_unit];
            if ($subKategoriDisetujui && $subKategoriDisetujui->unit_id && (int) $subKategoriDisetujui->unit_id !== (int) $unitDisetujui->id_unit) {
                $unitIds[] = $subKategoriDisetujui->unit_id;
            }
            $laporan->units()->sync(array_unique($unitIds));

            $catatanAdmin = isset($validated['catatan_admin']) && trim($validated['catatan_admin']) !== ''
                ? trim($validated['catatan_admin'])
                : null;

            $pengalihan->update([
                'unit_disetujui_id'         => $unitDisetujui->id_unit,
                'kategori_disetujui_id'     => $kategoriDisetujui->id_kategori,
                'sub_kategori_disetujui_id' => $subKategoriDisetujui?->id_sub,
                'status'                    => 'disetujui',
                'diproses_oleh'             => Auth::id(),
                'catatan_admin'             => $catatanAdmin,
                'diproses_at'               => now(),
            ]);

            $history = HistoryLaporan::where('laporan_id', $laporan->id_laporan)
                ->orderByDesc('id_history')
                ->first();

            if (!$history) {
                $history = HistoryLaporan::create([
                    'laporan_id' => $laporan->id_laporan,
                    'user_id'    => null,
                    'status'     => 'menunggu',
                ]);
            }

            $asalText = ($pengalihan->unitAsal?->nama_unit ?? '-') . ' (' . ($pengalihan->kategoriAsal?->nama_kategori ?? '-') . ')';
            $tujuanText = $unitDisetujui->nama_unit . ' (' . $kategoriDisetujui->nama_kategori
                . ($subKategoriDisetujui ? ' - ' . $subKategoriDisetujui->nama_sub : '') . ')';

            $logCatatan = "Laporan dialihkan dari {$asalText} ke {$tujuanText} oleh Admin.";
            if ($catatanAdmin) {
                $logCatatan .= " Catatan: {$catatanAdmin}";
            }

            LogStatusLaporan::create([
                'history_id' => $history->id_history,
                'user_id'    => Auth::id(),
                'status'     => 'menunggu',
                'catatan'    => $logCatatan,
            ]);

            $updatedLaporan = $laporan->fresh();
            $updatedPengalihan = $pengalihan->fresh();
        });

        if ($blockMessage !== null) {
            return $this->errorResponse($request, $blockMessage, 422);
        }

        try {
            app(TelegramNotificationService::class)->notifyLaporanDialihkan($updatedLaporan, $updatedPengalihan);
        } catch (\Exception $e) {
            Log::error('[TelegramNotif] Error laporan dialihkan: ' . $e->getMessage());
        }

        $pendingCount = PengalihanLaporan::pending()->count();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status'        => 'success',
                'message'       => 'Pengalihan unit berhasil disetujui dan laporan telah dipindahkan ke unit tujuan.',
                'pending_count' => $pendingCount,
            ]);
        }

        return redirect()
            ->route('admin.pengalihan-laporan.index')
            ->with('success', 'Pengalihan unit berhasil disetujui dan laporan telah dipindahkan ke unit tujuan.');
    }

    public function reject(Request $request, string $id)
    {
        $validated = $request->validate([
            'catatan_admin' => 'required|string|max:1000',
        ], [
            'catatan_admin.required' => 'Catatan alasan penolakan wajib diisi.',
            'catatan_admin.max'      => 'Catatan admin maksimal 1000 karakter.',
        ]);

        $blockMessage = null;

        DB::transaction(function () use ($id, $validated, &$blockMessage) {
            $pengalihan = PengalihanLaporan::where('id_pengalihan', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pengalihan->status !== 'pending') {
                $blockMessage = 'Pengajuan pengalihan ini sudah diproses sebelumnya.';
                return;
            }

            $pengalihan->update([
                'status'        => 'ditolak',
                'diproses_oleh' => Auth::id(),
                'catatan_admin' => trim($validated['catatan_admin']),
                'diproses_at'   => now(),
            ]);
        });

        if ($blockMessage !== null) {
            return $this->errorResponse($request, $blockMessage, 422);
        }

        $pendingCount = PengalihanLaporan::pending()->count();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status'        => 'success',
                'message'       => 'Pengajuan pengalihan unit berhasil ditolak. Laporan tetap berada di unit asal.',
                'pending_count' => $pendingCount,
            ]);
        }

        return redirect()
            ->route('admin.pengalihan-laporan.index')
            ->with('success', 'Pengajuan pengalihan unit berhasil ditolak.');
    }

    private function errorResponse(Request $request, string $message, int $status = 422)
    {
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status'  => 'error',
                'message' => $message,
            ], $status);
        }

        return redirect()->back()->with('failed', $message);
    }
}
