<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HistoryLaporan;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\SubKategori;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $baseQuery = Laporan::query();

        $stats = [
            'total'    => (clone $baseQuery)->count(),
            'menunggu' => (clone $baseQuery)->where('status', 'menunggu')->count(),
            'diproses' => (clone $baseQuery)->whereIn('status', ['diproses', 'proses'])->count(),
            'selesai'  => (clone $baseQuery)->where('status', 'selesai')->count(),
            'ditolak'  => (clone $baseQuery)->where('status', 'ditolak')->count(),
        ];

        $meta = [
            'total_unit' => Unit::where('status', 'aktif')->count(),
            'total_user' => User::count(),
        ];

        $recentHistory = HistoryLaporan::with(['laporan.kategori', 'laporan.subKategori', 'laporan.units', 'user.unit'])
            ->orderByDesc('id_history')
            ->limit(6)
            ->get();

        return view('admin.dashboard.index', compact(
            'user',
            'stats',
            'meta',
            'recentHistory'
        ));
    }

    public function getUnitChartData(Request $request)
    {
        $unitId = $request->input('unit_id');
        $kategoriId = $request->input('kategori_id');

        if (!$unitId) {
            return response()->json([
                'kategoriLabels' => [],
                'kategoriValues' => [],
                'kategoriList'   => [],
                'subLabels'      => [],
                'subValues'      => [],
            ]);
        }

        $unitKategoriIds = Kategori::where('unit_id', $unitId)
            ->pluck('id_kategori')
            ->toArray();

        $baseQuery = Laporan::whereHas('units', function ($q) use ($unitId) {
            $q->where('unit_id', $unitId);
        });

        $kategoriCountsRaw = (clone $baseQuery)
            ->selectRaw('kategori_id, count(*) as total')
            ->whereNotNull('kategori_id')
            ->groupBy('kategori_id')
            ->pluck('total', 'kategori_id');

        $kategoriData = collect();
        if (!empty($unitKategoriIds)) {
            $kategoriData = Kategori::whereIn('id_kategori', $unitKategoriIds)
                ->get()
                ->map(fn ($kat) => [
                    'id'    => $kat->id_kategori,
                    'nama'  => $kat->nama_kategori,
                    'total' => (int) ($kategoriCountsRaw[$kat->id_kategori] ?? 0),
                ])
                ->groupBy('nama')
                ->map(fn ($items) => [
                    'id'    => $items->first()['id'],
                    'nama'  => $items->first()['nama'],
                    'total' => $items->sum('total'),
                ])
                ->sortByDesc('total')
                ->values();
        }

        $subKategoriBaseQuery = clone $baseQuery;
        if ($kategoriId) {
            $subKategoriBaseQuery->where('kategori_id', $kategoriId);
        }

        $subKategoriCountsRaw = (clone $subKategoriBaseQuery)
            ->selectRaw('sub_kategori_id, count(*) as total')
            ->whereNotNull('sub_kategori_id')
            ->groupBy('sub_kategori_id')
            ->pluck('total', 'sub_kategori_id');

        $subKategoriQuery = SubKategori::whereIn('kategori_id', $unitKategoriIds)
            ->orWhere('unit_id', $unitId);

        if ($kategoriId) {
            $subKategoriQuery = SubKategori::where('kategori_id', $kategoriId);
        }

        $subKategoriData = $subKategoriQuery
            ->get()
            ->map(fn ($sub) => [
                'nama'  => $sub->nama_sub,
                'total' => (int) ($subKategoriCountsRaw[$sub->id_sub] ?? 0),
            ])
            ->groupBy('nama')
            ->map(fn ($items) => [
                'nama'  => $items->first()['nama'],
                'total' => $items->sum('total'),
            ])
            ->sortByDesc('total')
            ->values();

        return response()->json([
            'kategoriLabels' => $kategoriData->pluck('nama'),
            'kategoriValues' => $kategoriData->pluck('total'),
            'kategoriList'   => $kategoriData->map(fn ($item) => ['id' => $item['id'], 'nama' => $item['nama']]),
            'subLabels'      => $subKategoriData->pluck('nama'),
            'subValues'      => $subKategoriData->pluck('total'),
        ]);
    }
}
