<?php

namespace App\Http\Controllers\Unit;

use App\Http\Controllers\Controller;
use App\Models\HistoryLaporan;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\SubKategori;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class UnitDashboardController extends Controller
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

        $meta = [
            'unit_nama'      => $user->unit?->singkatan ?: ($user->unit?->nama_unit ?: 'Unit Kerja'),
            'unit_lengkap'   => $user->unit?->nama_unit ?: 'Unit Kerja E-Lapor',
            'total_kategori' => count($scopeKategoriIds),
        ];

        $kategoriIds = $user->kategoris()->pluck('kategori.id_kategori')->toArray();

        $recentHistory = HistoryLaporan::with(['laporan.kategori', 'laporan.subKategori', 'laporan.units', 'user.unit'])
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
            ->orderByDesc('id_history')
            ->limit(6)
            ->get();

        return view('unit.dashboard.index', compact('stats', 'meta', 'user', 'recentHistory'));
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
        $userKategoriIds = $user->kategoris()->pluck('kategori.id_kategori')->toArray();

        $subKategoriQuery = SubKategori::whereIn('kategori_id', $scopeKategoriIds);

        if (empty($userKategoriIds)) {
            $subKategoriQuery->orWhere('unit_id', $user->unit_id);
        }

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

    private function scopeKategoriIds(): array
    {
        $user = Auth::user();
        $kategoriIds = $user->kategoris()->pluck('kategori.id_kategori')->toArray();
        if (!empty($kategoriIds)) {
            return $kategoriIds;
        }
        return Kategori::where('unit_id', $user->unit_id)->pluck('id_kategori')->toArray();
    }

    private function laporanUnitQuery(): Builder
    {
        $user = Auth::user();
        $kategoriIds = $user->kategoris()->pluck('kategori.id_kategori')->toArray();

        return Laporan::where(function ($q) use ($user, $kategoriIds) {
            if ($user->unit_id) {
                $q->whereHas('units', function ($q2) use ($user) {
                    $q2->where('unit_id', $user->unit_id);
                });
            } else {
                $q->whereRaw('0=1');
            }

            if (!empty($kategoriIds)) {
                $q->whereIn('kategori_id', $kategoriIds);
            }
        });
    }
}
