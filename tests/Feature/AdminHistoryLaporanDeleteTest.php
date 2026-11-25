<?php

namespace Tests\Feature;

use App\Models\HistoryLaporan;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\LaporanSsoTracking;
use App\Models\LogStatusLaporan;
use App\Models\TelegramOutboxLaporan;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminHistoryLaporanDeleteTest extends TestCase
{
    private array $createdFiles = [];

    protected function setUp(): void
    {
        parent::setUp();

        DB::statement('PRAGMA foreign_keys = ON');
        $this->createTestSchema();
    }

    protected function tearDown(): void
    {
        foreach ($this->createdFiles as $path) {
            if (is_file($path)) {
                @unlink($path);
            }
        }

        parent::tearDown();
    }

    private function createTestSchema(): void
    {
        Schema::create('unit', function (Blueprint $table) {
            $table->increments('id_unit');
            $table->string('nama_unit');
            $table->string('singkatan')->nullable();
            $table->string('status')->default('aktif');
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('username')->unique();
            $table->string('password');
            $table->string('role')->default('unit');
            $table->unsignedInteger('unit_id')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('kategori', function (Blueprint $table) {
            $table->increments('id_kategori');
            $table->string('nama_kategori');
            $table->unsignedInteger('unit_id');
            $table->timestamps();
        });

        Schema::create('laporan', function (Blueprint $table) {
            $table->increments('id_laporan');
            $table->string('kode_tiket')->unique();
            $table->unsignedInteger('kategori_id');
            $table->unsignedInteger('sub_kategori_id')->nullable();
            $table->string('judul_laporan');
            $table->dateTime('tgl_kejadian');
            $table->unsignedInteger('ruangan_id')->nullable();
            $table->text('deskripsi_laporan');
            $table->string('lampiran_file')->nullable();
            $table->string('is_anonymous', 1)->default('t');
            $table->string('nama_pelapor')->nullable();
            $table->string('email_pelapor')->nullable();
            $table->string('no_telp_pelapor')->nullable();
            $table->string('tipe_pelapor')->nullable();
            $table->string('status')->default('menunggu');
            $table->timestamps();
        });

        Schema::create('laporan_unit', function (Blueprint $table) {
            $table->unsignedInteger('laporan_id');
            $table->unsignedInteger('unit_id');
            $table->foreign('laporan_id')->references('id_laporan')->on('laporan');
            $table->foreign('unit_id')->references('id_unit')->on('unit');
        });

        Schema::create('history_laporan', function (Blueprint $table) {
            $table->increments('id_history');
            $table->unsignedInteger('laporan_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('status');
            $table->string('lampiran_file')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
            $table->foreign('laporan_id')->references('id_laporan')->on('laporan');
        });

        Schema::create('log_status_laporan', function (Blueprint $table) {
            $table->increments('id_log');
            $table->unsignedInteger('history_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('status');
            $table->text('catatan')->nullable();
            $table->timestamps();
            $table->foreign('history_id')->references('id_history')->on('history_laporan');
        });

        Schema::create('laporan_sso_trackings', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('laporan_id');
            $table->string('sso_nim_nip')->nullable();
            $table->string('sso_nama')->nullable();
            $table->timestamps();
            $table->foreign('laporan_id')->references('id_laporan')->on('laporan');
        });

        Schema::create('telegram_outbox_laporans', function (Blueprint $table) {
            $table->id();
            $table->string('outbox_id')->nullable();
            $table->string('telegram_message_id')->nullable();
            $table->string('chat_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedInteger('laporan_id')->nullable();
            $table->unsignedInteger('history_id')->nullable();
            $table->timestamps();
            $table->foreign('laporan_id')->references('id_laporan')->on('laporan');
            $table->foreign('history_id')->references('id_history')->on('history_laporan');
        });
    }

    private function createReportGraph(string $ticket, ?string $laporanFile = null, ?string $historyFile = null): array
    {
        $unit = Unit::first() ?? Unit::create(['nama_unit' => 'PDSI', 'singkatan' => 'PDSI', 'status' => 'aktif']);
        $kategori = Kategori::first() ?? Kategori::create(['nama_kategori' => 'TI', 'unit_id' => $unit->id_unit]);

        $laporan = Laporan::create([
            'kode_tiket' => $ticket,
            'kategori_id' => $kategori->id_kategori,
            'judul_laporan' => 'Uji Hapus ' . $ticket,
            'tgl_kejadian' => '2026-11-25 10:00:00',
            'deskripsi_laporan' => 'Deskripsi uji',
            'lampiran_file' => $laporanFile,
            'is_anonymous' => 'y',
            'nama_pelapor' => 'Anonymous',
            'email_pelapor' => 'Anonymous',
            'no_telp_pelapor' => 'Anonymous',
            'status' => 'selesai',
        ]);
        $laporan->units()->attach($unit->id_unit);

        $history = HistoryLaporan::create([
            'laporan_id' => $laporan->id_laporan,
            'status' => 'selesai',
            'lampiran_file' => $historyFile,
            'catatan' => 'Selesai',
        ]);

        LogStatusLaporan::create([
            'history_id' => $history->id_history,
            'status' => 'selesai',
            'catatan' => 'Log selesai',
        ]);

        LaporanSsoTracking::create([
            'laporan_id' => $laporan->id_laporan,
            'sso_nim_nip' => '12345',
            'sso_nama' => 'Tester',
        ]);

        TelegramOutboxLaporan::create([
            'outbox_id' => 'out-' . $ticket,
            'laporan_id' => $laporan->id_laporan,
            'history_id' => $history->id_history,
        ]);

        return [$laporan, $history];
    }

    public function test_admin_deleting_validasi_laporan_also_deletes_kelola_laporan_and_related_data(): void
    {
        $admin = User::create([
            'nama' => 'Admin',
            'username' => 'admin_del',
            'password' => bcrypt('secret'),
            'role' => 'admin',
        ]);

        $laporanFile = 'test_del_laporan_' . uniqid() . '.jpg';
        $historyFile = 'test_del_history_' . uniqid() . '.jpg';
        $laporanPath = storage_path('app/private/uploads/laporan/' . $laporanFile);
        $historyPath = public_path('uploads/history-laporan/' . $historyFile);
        File::ensureDirectoryExists(dirname($laporanPath));
        File::ensureDirectoryExists(dirname($historyPath));
        file_put_contents($laporanPath, 'fake');
        file_put_contents($historyPath, 'fake');
        $this->createdFiles[] = $laporanPath;
        $this->createdFiles[] = $historyPath;

        [$targetLaporan, $targetHistory] = $this->createReportGraph('UNUJA-ELP-DEL-0001', $laporanFile, $historyFile);
        [$otherLaporan, $otherHistory] = $this->createReportGraph('UNUJA-ELP-KEEP-0002');

        $response = $this->actingAs($admin)
            ->deleteJson(route('admin.history-laporan.destroy', $targetHistory->id_history));

        $response->assertOk()->assertJson(['status' => 'success']);

        $this->assertDatabaseMissing('history_laporan', ['id_history' => $targetHistory->id_history]);
        $this->assertDatabaseMissing('laporan', ['id_laporan' => $targetLaporan->id_laporan]);
        $this->assertDatabaseMissing('laporan_unit', ['laporan_id' => $targetLaporan->id_laporan]);
        $this->assertDatabaseMissing('log_status_laporan', ['history_id' => $targetHistory->id_history]);
        $this->assertDatabaseMissing('laporan_sso_trackings', ['laporan_id' => $targetLaporan->id_laporan]);
        $this->assertDatabaseMissing('telegram_outbox_laporans', ['laporan_id' => $targetLaporan->id_laporan]);
        $this->assertFileDoesNotExist($laporanPath);
        $this->assertFileDoesNotExist($historyPath);

        $this->assertDatabaseHas('laporan', ['id_laporan' => $otherLaporan->id_laporan]);
        $this->assertDatabaseHas('history_laporan', ['id_history' => $otherHistory->id_history]);
    }

    public function test_non_admin_cannot_delete_from_admin_validasi_laporan(): void
    {
        $unitUser = User::create([
            'nama' => 'Unit User',
            'username' => 'unit_del',
            'password' => bcrypt('secret'),
            'role' => 'unit',
        ]);

        [$laporan, $history] = $this->createReportGraph('UNUJA-ELP-AUTH-0003');

        $this->actingAs($unitUser)
            ->deleteJson(route('admin.history-laporan.destroy', $history->id_history))
            ->assertRedirect(route('beranda'));

        $this->assertDatabaseHas('laporan', ['id_laporan' => $laporan->id_laporan]);
        $this->assertDatabaseHas('history_laporan', ['id_history' => $history->id_history]);
    }

    public function test_admin_can_delete_orphan_history_laporan(): void
    {
        $admin = User::create([
            'nama' => 'Admin Orphan',
            'username' => 'admin_orphan',
            'password' => bcrypt('secret'),
            'role' => 'admin',
        ]);

        $history = HistoryLaporan::create([
            'laporan_id' => null,
            'status' => 'menunggu',
        ]);

        LogStatusLaporan::create([
            'history_id' => $history->id_history,
            'status' => 'menunggu',
            'catatan' => 'Orphan log',
        ]);

        $this->actingAs($admin)
            ->deleteJson(route('admin.history-laporan.destroy', $history->id_history))
            ->assertOk()
            ->assertJson(['status' => 'success']);

        $this->assertDatabaseMissing('history_laporan', ['id_history' => $history->id_history]);
        $this->assertDatabaseMissing('log_status_laporan', ['history_id' => $history->id_history]);
    }
}
