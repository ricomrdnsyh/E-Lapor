<?php

namespace App\Http\Controllers\Unit;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\SubKategori;
use App\Models\Unit;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UnitStatistikController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $scopeKategoriIds = $this->scopeKategoriIds();

        $units = Unit::where('id_unit', $user->unit_id)->get();
        $kategoris = Kategori::whereIn('id_kategori', $scopeKategoriIds)
            ->select('nama_kategori')
            ->distinct()
            ->get()
            ->sortBy('nama_kategori', SORT_NATURAL | SORT_FLAG_CASE);

        return view('unit.statistik.index', compact('units', 'kategoris', 'user'));
    }

    public function getData(Request $request)
    {
        $user = Auth::user();
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $hasDates = $startDate && $endDate;
        $baseQuery = $this->laporanUnitQuery();

        if (!$hasDates) {
            return response()->json([
                'summary'        => ['total' => 0, 'menunggu' => 0, 'proses' => 0, 'selesai' => 0, 'ditolak' => 0, 'completion_rate' => 0, 'avg_sla' => '-'],
                'privasi'        => ['rahasia' => 0, 'anonim' => 0, 'dengan_lampiran' => 0, 'tanpa_lampiran' => 0, 'pct_lampiran' => 0],
                'aging'          => ['under_3d' => 0, 'between_3_7d' => 0, 'over_7d' => 0, 'total_active' => 0],
                'tipeLabels'     => [],
                'tipeValues'     => [],
                'trenLabels'     => [],
                'trenMasuk'      => [],
                'trenSelesai'    => [],
                'labels'         => [],
                'values'         => [],
                'tableData'      => [],
                'katLabels'      => [],
                'katValues'      => [],
                'subLabels'      => [],
                'subValues'      => [],
                'gedungLabels'   => [],
                'gedungValues'   => [],
                'hotspotRuangan' => [],
            ]);
        }

        $baseQuery->whereDate('created_at', '>=', $startDate)
                  ->whereDate('created_at', '<=', $endDate);

        $totalLaporan = (clone $baseQuery)->count();
        $menungguCount = (clone $baseQuery)->where('status', 'menunggu')->count();
        $prosesCount = (clone $baseQuery)->whereIn('status', ['diproses', 'proses'])->count();
        $selesaiCount = (clone $baseQuery)->where('status', 'selesai')->count();
        $ditolakCount = (clone $baseQuery)->where('status', 'ditolak')->count();
        $completionRate = $totalLaporan > 0 ? round(($selesaiCount / $totalLaporan) * 100, 1) : 0;

        $avgHoursGlobal = (clone $baseQuery)
            ->where('status', 'selesai')
            ->selectRaw('AVG(TIMESTAMPDIFF(HOUR, created_at, updated_at)) as avg_hours')
            ->value('avg_hours');

        $avgSlaLabel = $this->formatDurationLabel($avgHoursGlobal, $selesaiCount);

        $summary = [
            'total'           => $totalLaporan,
            'menunggu'        => $menungguCount,
            'proses'          => $prosesCount,
            'selesai'         => $selesaiCount,
            'ditolak'         => $ditolakCount,
            'completion_rate' => $completionRate,
            'avg_sla'         => $avgSlaLabel,
        ];

        // 1. Privasi & Kelengkapan Lampiran Bukti
        $anonimCount = (clone $baseQuery)->where('is_anonymous', 'y')->count();
        $denganLampiran = (clone $baseQuery)->whereNotNull('lampiran_file')->where('lampiran_file', '!=', '')->count();
        $privasi = [
            'rahasia'         => max(0, $totalLaporan - $anonimCount),
            'anonim'          => $anonimCount,
            'dengan_lampiran' => $denganLampiran,
            'tanpa_lampiran'  => max(0, $totalLaporan - $denganLampiran),
            'pct_lampiran'    => $totalLaporan > 0 ? round(($denganLampiran / $totalLaporan) * 100, 1) : 0,
        ];

        // 2. Aging Report / Laporan Mengendap (Menunggu & Diproses)
        $now = Carbon::now();
        $activeQuery = (clone $baseQuery)->whereIn('status', ['menunggu', 'diproses', 'proses']);
        $under3d = (clone $activeQuery)->where('created_at', '>=', $now->copy()->subDays(3))->count();
        $between3And7d = (clone $activeQuery)
            ->where('created_at', '<', $now->copy()->subDays(3))
            ->where('created_at', '>=', $now->copy()->subDays(7))
            ->count();
        $over7d = (clone $activeQuery)->where('created_at', '<', $now->copy()->subDays(7))->count();

        $aging = [
            'under_3d'     => $under3d,
            'between_3_7d' => $between3And7d,
            'over_7d'      => $over7d,
            'total_active' => $under3d + $between3And7d + $over7d,
        ];

        // 3. Tipe Pelapor
        $fixedTipes = ['Dosen', 'Mahasiswa', 'Tenaga Pendidik', 'Masyarakat/Umum'];
        $tipePelaporRaw = (clone $baseQuery)
            ->where(function ($q) {
                $q->where('is_anonymous', 't')
                  ->orWhere('is_anonymous', '!=', 'y')
                  ->orWhereNull('is_anonymous');
            })
            ->whereNotNull('tipe_pelapor')
            ->select('tipe_pelapor', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('tipe_pelapor')
            ->pluck('jumlah', 'tipe_pelapor');

        $normalizedRaw = [];
        foreach ($tipePelaporRaw as $rawTipe => $count) {
            $rawTipeTrim = trim((string) $rawTipe);
            $matched = false;
            foreach ($fixedTipes as $ft) {
                if (strcasecmp($rawTipeTrim, $ft) === 0) {
                    $normalizedRaw[$ft] = ($normalizedRaw[$ft] ?? 0) + (int) $count;
                    $matched = true;
                    break;
                }
            }
            if (!$matched && $rawTipeTrim !== '') {
                $normalizedRaw['Masyarakat/Umum'] = ($normalizedRaw['Masyarakat/Umum'] ?? 0) + (int) $count;
            }
        }

        $tipeLabels = [];
        $tipeValues = [];
        foreach ($fixedTipes as $tipe) {
            $tipeLabels[] = $tipe;
            $tipeValues[] = (int) ($normalizedRaw[$tipe] ?? 0);
        }

        // 4. Tren Laporan
        $startCarbon = Carbon::parse($startDate)->startOfMonth();
        $endCarbon = Carbon::parse($endDate)->endOfMonth();
        $monthsDiff = $startCarbon->diffInMonths($endCarbon);

        $trenLabels = [];
        $trenMasuk = [];
        $trenSelesai = [];

        if ($monthsDiff <= 1) {
            $dailyRaw = (clone $baseQuery)
                ->select(
                    DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d') as tgl"),
                    DB::raw('COUNT(*) as jumlah'),
                    DB::raw("SUM(CASE WHEN status = 'selesai' THEN 1 ELSE 0 END) as selesai")
                )
                ->groupBy('tgl')
                ->orderBy('tgl')
                ->get();

            foreach ($dailyRaw as $row) {
                $trenLabels[] = Carbon::parse($row->tgl)->translatedFormat('d M');
                $trenMasuk[] = (int) $row->jumlah;
                $trenSelesai[] = (int) $row->selesai;
            }
        } else {
            $monthlyRaw = (clone $baseQuery)
                ->select(
                    DB::raw("DATE_FORMAT(created_at, '%Y-%m') as bulan"),
                    DB::raw('COUNT(*) as jumlah'),
                    DB::raw("SUM(CASE WHEN status = 'selesai' THEN 1 ELSE 0 END) as selesai")
                )
                ->groupBy('bulan')
                ->orderBy('bulan')
                ->get()
                ->keyBy('bulan');

            $cursor = $startCarbon->copy();
            $maxLoops = 24;
            while ($cursor->lte($endCarbon) && $maxLoops-- > 0) {
                $ym = $cursor->format('Y-m');
                $found = $monthlyRaw->get($ym);
                $trenLabels[] = $cursor->translatedFormat('M Y');
                $trenMasuk[] = $found ? (int) $found->jumlah : 0;
                $trenSelesai[] = $found ? (int) $found->selesai : 0;
                $cursor->addMonth();
            }
        }

        // 5. Kategori & Sub Kategori dalam lingkup Unit
        $scopeKategoriIds = $this->scopeKategoriIds();
        $subKatFilter = $request->input('sub_kategori_filter');

        $kategoris = Kategori::whereIn('id_kategori', $scopeKategoriIds)
            ->select('nama_kategori')
            ->distinct()
            ->get()
            ->sortBy('nama_kategori', SORT_NATURAL | SORT_FLAG_CASE);

        $katData = collect();
        $tableData = [];
        $unitSingkatan = $user->unit?->singkatan ?: ($user->unit?->nama_unit ?: 'Unit');

        foreach ($kategoris as $kat) {
            $katQuery = (clone $baseQuery)->whereHas('kategori', function ($q) use ($kat) {
                $q->where('nama_kategori', $kat->nama_kategori);
            });

            $katCount = $katQuery->count();
            $katSelesai = (clone $katQuery)->where('status', 'selesai')->count();
            $katRate = $katCount > 0 ? round(($katSelesai / $katCount) * 100, 1) : 0;

            $katAvgHours = (clone $katQuery)
                ->where('status', 'selesai')
                ->selectRaw('AVG(TIMESTAMPDIFF(HOUR, created_at, updated_at)) as avg_hours')
                ->value('avg_hours');

            $katData->push([
                'nama'  => $kat->nama_kategori,
                'total' => $katCount,
            ]);

            $tableData[] = [
                'nama_unit' => $kat->nama_kategori,
                'singkatan' => $unitSingkatan,
                'total'     => $katCount,
                'menunggu'  => (clone $katQuery)->where('status', 'menunggu')->count(),
                'proses'    => (clone $katQuery)->whereIn('status', ['diproses', 'proses'])->count(),
                'selesai'   => $katSelesai,
                'ditolak'   => (clone $katQuery)->where('status', 'ditolak')->count(),
                'rate'      => $katRate,
                'sla'       => $this->formatDurationLabel($katAvgHours, $katSelesai),
            ];
        }

        $katData = $katData->sortByDesc('total')->values();
        $katLabels = $katData->pluck('nama')->values()->all();
        $katValues = $katData->pluck('total')->values()->all();

        $labels = [$unitSingkatan];
        $values = [$totalLaporan];

        $subCountsRaw = (clone $baseQuery)
            ->selectRaw('sub_kategori_id, count(*) as total')
            ->whereNotNull('sub_kategori_id')
            ->groupBy('sub_kategori_id')
            ->pluck('total', 'sub_kategori_id');

        $userKategoriIds = $user->kategoris()->pluck('kategori.id_kategori')->toArray();
        $subQuery = SubKategori::where(function ($q) use ($scopeKategoriIds, $userKategoriIds, $user) {
            $q->whereIn('kategori_id', $scopeKategoriIds);
            if (empty($userKategoriIds) && $user->unit_id) {
                $q->orWhere('unit_id', $user->unit_id);
            }
        });

        if ($subKatFilter && $subKatFilter !== 'all') {
            $subQuery->whereHas('kategori', function ($q) use ($subKatFilter) {
                $q->where('nama_kategori', $subKatFilter);
            });
        }

        $subData = $subQuery->get()
            ->map(fn ($sub) => ['nama' => $sub->nama_sub, 'total' => (int) ($subCountsRaw[$sub->id_sub] ?? 0)])
            ->groupBy('nama')
            ->map(fn ($items) => ['nama' => $items->first()['nama'], 'total' => $items->sum('total')])
            ->sortByDesc('total')
            ->values();

        // 6. Distribusi Lokasi Gedung & Top 5 Hotspot Ruangan (khusus laporan unit ini)
        $scopedLaporanIds = (clone $baseQuery)->pluck('id_laporan')->toArray();

        $gedungQuery = DB::table('gedung')
            ->leftJoin('lantai', 'lantai.gedung_id', '=', 'gedung.id_gedung')
            ->leftJoin('ruangan', 'ruangan.lantai_id', '=', 'lantai.id_lantai')
            ->leftJoin('laporan', function ($join) use ($scopedLaporanIds) {
                $join->on('laporan.ruangan_id', '=', 'ruangan.id_ruangan');
                if (!empty($scopedLaporanIds)) {
                    $join->whereIn('laporan.id_laporan', $scopedLaporanIds);
                } else {
                    $join->whereRaw('0=1');
                }
            })
            ->select('gedung.nama_gedung', DB::raw('COUNT(laporan.id_laporan) as total'))
            ->groupBy('gedung.id_gedung', 'gedung.nama_gedung')
            ->orderByDesc('total')
            ->get();

        $hotspotRuangan = empty($scopedLaporanIds)
            ? collect()
            : DB::table('laporan')
                ->join('ruangan', 'ruangan.id_ruangan', '=', 'laporan.ruangan_id')
                ->leftJoin('lantai', 'lantai.id_lantai', '=', 'ruangan.lantai_id')
                ->leftJoin('gedung', 'gedung.id_gedung', '=', 'lantai.gedung_id')
                ->leftJoin('fungsi_ruangan', 'fungsi_ruangan.id_fungsi', '=', 'ruangan.jenis_ruangan')
                ->whereIn('laporan.id_laporan', $scopedLaporanIds)
                ->select(
                    'ruangan.nama_ruangan',
                    'lantai.nama_lantai',
                    'gedung.nama_gedung',
                    'fungsi_ruangan.nama_fungsi',
                    DB::raw('COUNT(laporan.id_laporan) as total'),
                    DB::raw("SUM(CASE WHEN laporan.status = 'selesai' THEN 1 ELSE 0 END) as selesai")
                )
                ->groupBy(
                    'ruangan.id_ruangan',
                    'ruangan.nama_ruangan',
                    'lantai.nama_lantai',
                    'gedung.nama_gedung',
                    'fungsi_ruangan.nama_fungsi'
                )
                ->orderByDesc('total')
                ->limit(5)
                ->get();

        return response()->json([
            'summary'        => $summary,
            'privasi'        => $privasi,
            'aging'          => $aging,
            'tipeLabels'     => $tipeLabels,
            'tipeValues'     => $tipeValues,
            'trenLabels'     => $trenLabels,
            'trenMasuk'      => $trenMasuk,
            'trenSelesai'    => $trenSelesai,
            'labels'         => $labels,
            'values'         => $values,
            'tableData'      => $tableData,
            'katLabels'      => $katLabels,
            'katValues'      => $katValues,
            'subLabels'      => $subData->pluck('nama')->values(),
            'subValues'      => $subData->pluck('total')->values(),
            'gedungLabels'   => $gedungQuery->pluck('nama_gedung')->values(),
            'gedungValues'   => $gedungQuery->pluck('total')->values(),
            'hotspotRuangan' => $hotspotRuangan,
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

    private function formatDurationLabel($avgHoursRaw, int $selesaiCount): string
    {
        if ($selesaiCount <= 0 || $avgHoursRaw === null) {
            return '-';
        }
        $hours = round((float) $avgHoursRaw, 1);
        if ($hours < 1) {
            return '< 1 Jam';
        }
        if ($hours < 24) {
            return round($hours) . ' Jam';
        }
        return round($hours / 24, 1) . ' Hari';
    }
}

