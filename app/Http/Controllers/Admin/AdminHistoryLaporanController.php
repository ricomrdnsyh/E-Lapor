<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HistoryLaporan;
use App\Models\LaporanSsoTracking;
use App\Models\LogStatusLaporan;
use App\Models\PengalihanLaporan;
use App\Models\TelegramOutboxLaporan;
use App\Services\EmailNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class AdminHistoryLaporanController extends Controller
{
    public function index()
    {
        $kategoris = \App\Models\Kategori::with('unit')->get();
        $units = \App\Models\Unit::has('kategoris')->get();
        return view('admin.history-laporan.index', compact('kategoris', 'units'));
    }

    public function getHistoryLaporan(Request $request)
    {
        $query = HistoryLaporan::with(['laporan.kategori', 'laporan.subKategori', 'laporan.units', 'laporan.pengalihanPending', 'user.unit'])
            ->select([
                'id_history',
                'laporan_id',
                'user_id',
                'status',
                'lampiran_file',
                'catatan',
                'created_at'
            ])
            ->orderByDesc('id_history');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('kategori_id')) {
            $query->whereHas('laporan', function ($q) use ($request) {
                $q->where('kategori_id', $request->kategori_id);
            });
        }

        if ($request->filled('sub_kategori_id')) {
            $query->whereHas('laporan', function ($q) use ($request) {
                $q->where('sub_kategori_id', $request->sub_kategori_id);
            });
        }

        if ($request->filled('unit_id')) {
            $query->whereHas('laporan.units', function ($q) use ($request) {
                $q->where('unit_id', $request->unit_id);
            });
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
                return $row->laporan?->judul_laporan ?? '-';
            })
            ->addColumn('unit_tujuan', function ($row) {
                if ($row->laporan && $row->laporan->units->isNotEmpty()) {
                    return $row->laporan->units->pluck('nama_unit')->join(', ');
                }
                return '-';
            })
            ->addColumn('kategori', function ($row) {
                return $row->laporan?->kategori?->nama_kategori ?? '-';
            })
            ->addColumn('sub_kategori', function ($row) {
                return $row->laporan?->subKategori?->nama_sub ?? '-';
            })
            ->addColumn('nama_pelapor', function ($row) {
                return $row->laporan?->nama_pelapor ?: '-';
            })
            ->addColumn('unit_penangan', function ($row) {
                if ($row->user) {
                    return $row->user->nama . ' - ' . ($row->user->unit?->singkatan ?? '-');
                }
                return '-';
            })
            ->editColumn('status', function ($row) {
                $badge = $this->formatStatusBadge($row->status ?? $row->laporan?->status);
                if ($row->laporan?->pengalihanPending) {
                    $badge .= '<br><span class="badge bg-light-warning text-warning mt-1"><i class="fas fa-exchange-alt me-1 text-warning"></i>Menunggu Pengalihan</span>';
                }
                return $badge;
            })
            ->addColumn('tgl_laporan_masuk', function ($row) {
                if ($row->laporan && $row->laporan->created_at) {
                    $date = $row->laporan->created_at->setTimezone('Asia/Jakarta')->locale('id');
                    return $date->translatedFormat('d F Y, H:i') . '<br><small class="text-muted">' . $date->diffForHumans() . '</small>';
                }
                return '-';
            })
            ->editColumn('catatan', function ($row) {
                return $row->catatan ? Str::limit($row->catatan, 80) : '-';
            })
            ->addColumn('action', function ($row) {
                $showBtn = '<a href="javascript:void(0)"
                                class="btn btn-sm btn-light btn-active-light-info text-center btn-show"
                                data-id="' . $row->id_history . '"
                                data-bs-toggle="tooltip" title="Detail" data-bs-title="Detail">
                                <i class="fa fa-file-alt"></i>
                            </a>';

                $status = $row->status ?? $row->laporan?->status;
                $editBtn = '';
                if (!in_array($status, ['selesai', 'ditolak'])) {
                    $editBtn = '<a href="' . route('admin.history-laporan.edit', $row->id_history) . '"
                                    class="btn btn-sm btn-light btn-active-light-warning text-center"
                                    data-bs-toggle="tooltip" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>';
                }

                $deleteBtn = '<a href="javascript:void(0)"
                                onclick="confirmDelete(' . (int) $row->id_history . ')"
                                class="btn btn-sm btn-light btn-active-light-danger text-center"
                                data-bs-toggle="tooltip" title="Hapus" data-bs-title="Hapus">
                                <i class="fas fa-trash-alt"></i>
                            </a>';

                return '<div class="text-center">' . implode(' ', array_filter([$showBtn, $editBtn, $deleteBtn])) . '</div>';
            })
            ->filterColumn('kode_tiket', function($query, $keyword) {
                $query->whereHas('laporan', function($q) use ($keyword) {
                    $q->where('kode_tiket', 'like', "%{$keyword}%");
                });
            })
            ->filterColumn('judul_laporan', function($query, $keyword) {
                $query->whereHas('laporan', function($q) use ($keyword) {
                    $q->where('judul_laporan', 'like', "%{$keyword}%");
                });
            })
            ->filterColumn('unit_tujuan', function($query, $keyword) {
                $query->whereHas('laporan.units', function($q) use ($keyword) {
                    $q->where('nama_unit', 'like', "%{$keyword}%");
                });
            })
            ->filterColumn('sub_kategori', function($query, $keyword) {
                $query->whereHas('laporan.subKategori', function($q) use ($keyword) {
                    $q->where('nama_sub', 'like', "%{$keyword}%");
                });
            })
            ->filterColumn('nama_pelapor', function($query, $keyword) {
                $query->whereHas('laporan', function($q) use ($keyword) {
                    $q->where('nama_pelapor', 'like', "%{$keyword}%");
                });
            })
            ->filterColumn('kategori', function($query, $keyword) {
                $query->whereHas('laporan.kategori', function($q) use ($keyword) {
                    $q->where('nama_kategori', 'like', "%{$keyword}%");
                });
            })
            ->rawColumns(['status', 'tgl_laporan_masuk', 'action'])
            ->make(true);
    }

    public function show(string $id)
    {
        $history = HistoryLaporan::with(['laporan.kategori.unit', 'laporan.subKategori', 'laporan.ruangan.lantai.gedung', 'user.unit'])->findOrFail($id);

        $timeline = \App\Models\LogStatusLaporan::with(['user.unit', 'historyLaporan'])
            ->whereHas('historyLaporan', function ($q) use ($history) {
                $q->where('laporan_id', $history->laporan_id);
            })
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($log) {
                return [
                    'status' => $log->status,
                    'catatan' => $log->catatan,
                    'lampiran_file' => $log->status === 'selesai' ? $log->historyLaporan?->lampiran_file : null,
                    'created_at_formatted' => $log->created_at ? $log->created_at->copy()->setTimezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y') : '',
                    'time_formatted' => $log->created_at ? $log->created_at->copy()->setTimezone('Asia/Jakarta')->format('H:i') : '',
                    'user_nama' => $log->user ? $log->user->nama : null,
                    'unit_nama' => $log->user && $log->user->unit ? ($log->user->unit->singkatan ?: $log->user->unit->nama_unit) : null,
                ];
            });

        return response()->json([
            'history' => $history,
            'timeline' => $timeline,
            'created_at_formatted' => $history->created_at
                ? $history->created_at->copy()->setTimezone('Asia/Jakarta')->locale('id')->isoFormat('DD MMMM YYYY, HH:mm')
                : '-',
            'updated_at_formatted' => $history->updated_at
                ? $history->updated_at->copy()->setTimezone('Asia/Jakarta')->locale('id')->isoFormat('DD MMMM YYYY, HH:mm')
                : '-',
        ]);
    }

    public function edit(string $id)
    {
        $history = HistoryLaporan::with(['laporan.kategori.unit', 'laporan.subKategori', 'laporan.ruangan.lantai.gedung', 'user.unit'])->findOrFail($id);

        return view('admin.history-laporan.edit', compact('history'));
    }

    public function update(Request $request, string $id)
    {
        $rules = [
            'status'        => 'required|in:menunggu,diproses,selesai,ditolak',
            'catatan'       => 'nullable|string|max:2000',
            'lampiran_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ];

        if ($request->status === 'selesai') {
            $rules['lampiran_file'] = 'required|file|mimes:jpg,jpeg,png,pdf|max:5120';
        }

        if ($request->status === 'ditolak') {
            $rules['catatan'] = 'required|string|max:2000';
        }

        $request->validate($rules, [
            'status.required'           => 'Status harus dipilih',
            'status.in'                 => 'Status tidak valid',
            'catatan.required'          => 'Catatan tindak lanjut wajib diisi saat laporan ditolak',
            'catatan.max'               => 'Catatan maksimal 2000 karakter',
            'lampiran_file.required'    => 'Lampiran bukti wajib diunggah saat laporan selesai',
            'lampiran_file.mimes'       => 'Lampiran harus berupa jpg, jpeg, png, pdf',
            'lampiran_file.max'         => 'Ukuran lampiran maksimal 5 MB',
        ]);

        $history = HistoryLaporan::findOrFail($id);
        $lampiranFile = $history->lampiran_file;

        if ($request->hasFile('lampiran_file')) {
            $file           = $request->file('lampiran_file');
            $filename       = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/history-laporan'), $filename);
            $lampiranFile   = $filename;
        }

        $history->update([
            'user_id'       => Auth::id(),
            'status'        => $request->status,
            'lampiran_file' => $lampiranFile,
            'catatan'       => $request->filled('catatan') ? $request->catatan : null,
        ]);

        LogStatusLaporan::create([
            'history_id'    => $history->id_history,
            'user_id'       => Auth::id(),
            'status'        => $request->status,
            'catatan'       => $request->filled('catatan') ? $request->catatan : null,
        ]);

        $history->laporan()->update([
            'status' => $request->status,
        ]);

        try {
            $laporan = $history->laporan;
            if ($laporan) {
                app(EmailNotificationService::class)->notifyLaporanUpdate(
                    $laporan,
                    $request->status,
                    $request->catatan
                );
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('[EmailNotif] Error update admin: ' . $e->getMessage());
        }

        return redirect()->route('admin.history-laporan.index')->with('success', 'History laporan berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $history = HistoryLaporan::with('laporan')->findOrFail($id);
        $laporan = $history->laporan;
        $filesToDelete = [];

        DB::transaction(function () use ($history, $laporan, &$filesToDelete) {
            if ($laporan) {
                $histories = HistoryLaporan::where('laporan_id', $laporan->id_laporan)->get();
                $historyIds = $histories->pluck('id_history');

                if (is_string($laporan->lampiran_file) && $laporan->lampiran_file !== '' && basename($laporan->lampiran_file) === $laporan->lampiran_file) {
                    $filesToDelete[] = storage_path('app/private/uploads/laporan/' . $laporan->lampiran_file);
                    $filesToDelete[] = public_path('uploads/laporan/' . $laporan->lampiran_file);
                }

                foreach ($histories as $item) {
                    if (is_string($item->lampiran_file) && $item->lampiran_file !== '' && basename($item->lampiran_file) === $item->lampiran_file) {
                        $filesToDelete[] = public_path('uploads/history-laporan/' . $item->lampiran_file);
                    }
                }

                TelegramOutboxLaporan::where('laporan_id', $laporan->id_laporan)
                    ->when($historyIds->isNotEmpty(), fn ($q) => $q->orWhereIn('history_id', $historyIds))
                    ->delete();

                if ($historyIds->isNotEmpty()) {
                    LogStatusLaporan::whereIn('history_id', $historyIds)->delete();
                }

                if (Schema::hasTable('pengalihan_laporan')) {
                    PengalihanLaporan::where('laporan_id', $laporan->id_laporan)
                        ->when($historyIds->isNotEmpty(), fn ($q) => $q->orWhereIn('history_id', $historyIds))
                        ->delete();
                }

                LaporanSsoTracking::where('laporan_id', $laporan->id_laporan)->delete();
                HistoryLaporan::where('laporan_id', $laporan->id_laporan)->delete();
                $laporan->units()->detach();
                $laporan->delete();
                return;
            }

            if (is_string($history->lampiran_file) && $history->lampiran_file !== '' && basename($history->lampiran_file) === $history->lampiran_file) {
                $filesToDelete[] = public_path('uploads/history-laporan/' . $history->lampiran_file);
            }

            if (Schema::hasTable('pengalihan_laporan')) {
                PengalihanLaporan::where('history_id', $history->id_history)->delete();
            }

            TelegramOutboxLaporan::where('history_id', $history->id_history)->delete();
            LogStatusLaporan::where('history_id', $history->id_history)->delete();
            $history->delete();
        });

        foreach (array_unique($filesToDelete) as $path) {
            if (is_file($path)) {
                @unlink($path);
            }
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Data laporan berhasil dihapus.',
        ]);
    }

    private function formatStatusBadge(?string $status): string
    {
        if (!$status) {
            return '<span class="badge text-white bg-dark">-</span>';
        }

        return match ($status) {
            'menunggu'      => '<span class="badge text-white bg-warning">Menunggu</span>',
            'diproses'      => '<span class="badge text-white bg-info">Diproses</span>',
            'selesai'       => '<span class="badge text-white bg-success">Selesai</span>',
            'ditolak'       => '<span class="badge text-white bg-danger">Ditolak</span>',
            default         => '<span class="badge text-white bg-secondary">Tidak Diketahui</span>',
        };
    }
}
