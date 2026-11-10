<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Controller;
use App\Models\HistoryLaporan;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\SubKategori;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class PimpinanDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $baseQuery = $this->laporanUnitQuery();

        $stats = [
            'total'    => (clone $baseQuery)->count(),
            'menunggu' => (clone $baseQuery)->where('status', 'menunggu')->count(),
            'diproses' => (clone $baseQuery)->whereIn('status', ['diproses', 'proses'])->count(),
            'selesai'  => (clone $baseQuery)->where('status', 'selesai')->count(),
            'ditolak'  => (clone $baseQuery)->where('status', 'ditolak')->count(),
        ];

        $scopeKategoriIds = $this->scopeKategoriIds();

        $unitsQuery = Unit::where('status', 'aktif')->where(function ($q) use ($user, $scopeKategoriIds) {
            if (!empty($scopeKategoriIds)) {
                $q->whereHas('kategoris', function ($q2) use ($scopeKategoriIds) {
                    $q2->whereIn('id_kategori', $scopeKategoriIds);
                });
            }
            if ($user->unit_id) {
                $q->orWhere('id_unit', $user->unit_id);
            }
        });

        $totalKategoriNama = !empty($scopeKategoriIds)
            ? Kategori::whereIn('id_kategori', $scopeKategoriIds)->distinct('nama_kategori')->count('nama_kategori')
            : 0;

        $meta = [
            'unit_nama'      => $user->unit?->singkatan ?: ($user->unit?->nama_unit ?: 'Pimpinan / BAK'),
            'total_unit'     => $unitsQuery->count(),
            'total_kategori' => $totalKategoriNama,
        ];

        $kategoriIds = $user->kategoris()->pluck('kategori.id_kategori')->toArray();

        $recentHistory = HistoryLaporan::with(['laporan.kategori', 'laporan.subKategori', 'laporan.units', 'user.unit'])
            ->where(function ($q) use ($user, $kategoriIds) {
                $hasFilter = false;

                if ($user->unit_id) {
                    $hasFilter = true;
                    $q->whereHas('laporan.units', function ($query) use ($user) {
                        $query->where('unit_id', $user->unit_id);
                    });
                }

                if (!empty($kategoriIds)) {
                    $hasFilter = true;
                    $q->orWhereHas('laporan', function ($query) use ($kategoriIds) {
                        $query->whereIn('kategori_id', $kategoriIds);
                    });
                }

                if (!$hasFilter) {
                    $q->whereRaw('0=1');
                }
            })
            ->orderByDesc('id_history')
            ->limit(6)
            ->get();

        return view('pimpinan.dashboard.index', compact('stats', 'meta', 'user', 'recentHistory'));
    }

    private function scopeKategoriIds(): array
    {
        $user = Auth::user();
        $kategoriIds = $user->kategoris()->pluck('kategori.id_kategori')->toArray();
        $unitKategoriIds = Kategori::where('unit_id', $user->unit_id)->pluck('id_kategori')->toArray();
        return array_unique(array_merge($kategoriIds, $unitKategoriIds));
    }

    private function laporanUnitQuery(): Builder
    {
        $user = Auth::user();
        $kategoriIds = $this->scopeKategoriIds();

        return Laporan::where(function ($q) use ($user, $kategoriIds) {
            $hasFilter = false;

            if ($user->unit_id) {
                $hasFilter = true;
                $q->whereHas('units', function ($q2) use ($user) {
                    $q2->where('unit_id', $user->unit_id);
                });
            }

            if (!empty($kategoriIds)) {
                $hasFilter = true;
                $q->orWhereIn('kategori_id', $kategoriIds);
            }

            if (!$hasFilter) {
                $q->whereRaw('0=1');
            }
        });
    }

    public function getSubKategoriData(\Illuminate\Http\Request $request)
    {
        $kategoriId = $request->input('kategori_id');
        $user = Auth::user();

        $baseQuery = $this->laporanUnitQuery();

        if ($kategoriId) {
            $baseQuery->where('kategori_id', $kategoriId);
        }

        $subKategoriCountsRaw = (clone $baseQuery)
            ->selectRaw('sub_kategori_id, count(*) as total')
            ->whereNotNull('sub_kategori_id')
            ->groupBy('sub_kategori_id')
            ->pluck('total', 'sub_kategori_id');

        $scopeKategoriIds = $this->scopeKategoriIds();

        $subKategoriQuery = SubKategori::whereIn('kategori_id', $scopeKategoriIds)
            ->orWhere('unit_id', $user->unit_id);

        if ($kategoriId) {
            $subKategoriQuery = SubKategori::where('kategori_id', $kategoriId);
        }

        $subKategoriData = $subKategoriQuery
            ->get()
            ->map(function ($sub) use ($subKategoriCountsRaw) {
                return ['nama' => $sub->nama_sub, 'total' => $subKategoriCountsRaw[$sub->id_sub] ?? 0];
            })
            ->groupBy('nama')
            ->map(function ($items) {
                return ['nama' => $items->first()['nama'], 'total' => $items->sum('total')];
            })
            ->sortByDesc('total')
            ->values();

        return response()->json([
            'subLabels' => $subKategoriData->pluck('nama'),
            'subValues' => $subKategoriData->pluck('total'),
        ]);
    }
}
