<?php

namespace Tests\Feature;

use App\Models\HistoryLaporan;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\LogStatusLaporan;
use App\Models\PengalihanLaporan;
use App\Models\SubKategori;
use App\Models\TelegramOutboxLaporan;
use App\Models\Unit;
use App\Models\User;
use App\Services\TelegramNotificationService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Mockery;
use Tests\TestCase;

class PengalihanUnitLaporanTest extends TestCase
{
    private Unit $unitA;
    private Unit $unitB;
    private Unit $unitC;
    private Kategori $katA;
    private Kategori $katB;
    private Kategori $katC;
    private SubKategori $subB;
    private SubKategori $subC;
    private User $admin;
    private User $userUnitA;
    private User $userUnitC;

    protected function setUp(): void
    {
        parent::setUp();

        DB::statement('PRAGMA foreign_keys = ON');
        $this->createTestSchema();
        $this->seedFixtures();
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
            $table->string('telegram_id')->nullable();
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

        Schema::create('kategori_user', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id');
            $table->unsignedInteger('kategori_id');
        });

        Schema::create('sub_kategori', function (Blueprint $table) {
            $table->increments('id_sub');
            $table->unsignedInteger('kategori_id');
            $table->string('nama_sub');
            $table->unsignedInteger('unit_id')->nullable();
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
        });

        Schema::create('history_laporan', function (Blueprint $table) {
            $table->increments('id_history');
            $table->unsignedInteger('laporan_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('status');
            $table->string('lampiran_file')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('log_status_laporan', function (Blueprint $table) {
            $table->increments('id_log');
            $table->unsignedInteger('history_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('status');
            $table->text('catatan')->nullable();
            $table->timestamps();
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
        });

        Schema::create('pengalihan_laporan', function (Blueprint $table) {
            $table->bigIncrements('id_pengalihan');
            $table->unsignedBigInteger('laporan_id')->index();
            $table->unsignedBigInteger('history_id')->nullable()->index();
            $table->unsignedBigInteger('unit_asal_id')->nullable();
            $table->unsignedBigInteger('kategori_asal_id')->nullable();
            $table->unsignedBigInteger('sub_kategori_asal_id')->nullable();
            $table->unsignedBigInteger('unit_tujuan_id');
            $table->unsignedBigInteger('kategori_tujuan_id');
            $table->unsignedBigInteger('sub_kategori_tujuan_id')->nullable();
            $table->unsignedBigInteger('unit_disetujui_id')->nullable();
            $table->unsignedBigInteger('kategori_disetujui_id')->nullable();
            $table->unsignedBigInteger('sub_kategori_disetujui_id')->nullable();
            $table->unsignedBigInteger('diajukan_oleh');
            $table->text('alasan_pengalihan');
            $table->enum('status', ['pending', 'disetujui', 'ditolak'])->default('pending')->index();
            $table->unsignedBigInteger('diproses_oleh')->nullable();
            $table->text('catatan_admin')->nullable();
            $table->timestamp('diproses_at')->nullable();
            $table->timestamps();
        });
    }

    private function seedFixtures(): void
    {
        $this->unitA = Unit::create(['nama_unit' => 'UNIT A', 'singkatan' => 'UA', 'status' => 'aktif']);
        $this->unitB = Unit::create(['nama_unit' => 'UNIT B', 'singkatan' => 'UB', 'status' => 'aktif']);
        $this->unitC = Unit::create(['nama_unit' => 'UNIT C', 'singkatan' => 'UC', 'status' => 'aktif']);

        $this->katA = Kategori::create(['nama_kategori' => 'Kategori A', 'unit_id' => $this->unitA->id_unit]);
        $this->katB = Kategori::create(['nama_kategori' => 'Kategori B', 'unit_id' => $this->unitB->id_unit]);
        $this->katC = Kategori::create(['nama_kategori' => 'Kategori C', 'unit_id' => $this->unitC->id_unit]);

        $this->subB = SubKategori::create(['kategori_id' => $this->katB->id_kategori, 'nama_sub' => 'Sub B1', 'unit_id' => $this->unitB->id_unit]);
        $this->subC = SubKategori::create(['kategori_id' => $this->katC->id_kategori, 'nama_sub' => 'Sub C1', 'unit_id' => $this->unitC->id_unit]);

        $this->admin = User::create([
            'nama'     => 'Super Admin',
            'username' => 'admin_test',
            'password' => bcrypt('secret'),
            'role'     => 'admin',
        ]);

        $this->userUnitA = User::create([
            'nama'     => 'Petugas A',
            'username' => 'unit_a_user',
            'password' => bcrypt('secret'),
            'role'     => 'unit',
            'unit_id'  => $this->unitA->id_unit,
        ]);
        $this->userUnitA->kategoris()->attach($this->katA->id_kategori);

        $this->userUnitC = User::create([
            'nama'     => 'Petugas C',
            'username' => 'unit_c_user',
            'password' => bcrypt('secret'),
            'role'     => 'unit',
            'unit_id'  => $this->unitC->id_unit,
        ]);
        $this->userUnitC->kategoris()->attach($this->katC->id_kategori);
    }

    private function createLaporan(string $ticket, string $status = 'menunggu'): array
    {
        $laporan = Laporan::create([
            'kode_tiket'        => $ticket,
            'kategori_id'       => $this->katA->id_kategori,
            'sub_kategori_id'   => null,
            'judul_laporan'     => 'Laporan Uji ' . $ticket,
            'tgl_kejadian'      => '2026-12-06 08:00:00',
            'deskripsi_laporan' => 'Deskripsi uji pengalihan',
            'is_anonymous'      => 'y',
            'nama_pelapor'      => 'Anonymous',
            'email_pelapor'     => 'Anonymous',
            'no_telp_pelapor'   => 'Anonymous',
            'status'            => $status,
        ]);
        $laporan->units()->attach($this->unitA->id_unit);

        $history = HistoryLaporan::create([
            'laporan_id' => $laporan->id_laporan,
            'status'     => $status,
        ]);

        return [$laporan, $history];
    }

    public function test_unit_can_request_pengalihan_which_notifies_admin_and_locks_unit_actions(): void
    {
        [$laporan, $history] = $this->createLaporan('UNUJA-ELP-20261206-0001');

        $telegramMock = Mockery::mock(TelegramNotificationService::class);
        $telegramMock->shouldReceive('notifyPengajuanPengalihan')
            ->once()
            ->with(Mockery::type(PengalihanLaporan::class));
        $this->app->instance(TelegramNotificationService::class, $telegramMock);

        $response = $this->actingAs($this->userUnitA)
            ->post(route('unit.history-laporan.pengalihan.store', $history->id_history), [
                'unit_tujuan_id'         => $this->unitB->id_unit,
                'kategori_tujuan_id'     => $this->katB->id_kategori,
                'sub_kategori_tujuan_id' => $this->subB->id_sub,
                'alasan_pengalihan'      => 'Salah pilih unit, ini wewenang Unit B',
            ]);

        $response->assertRedirect(route('unit.history-laporan.edit', $history->id_history));
        $response->assertSessionHas('success');

        // Pengajuan tersimpan pending, laporan belum pindah unit
        $this->assertDatabaseHas('pengalihan_laporan', [
            'laporan_id'             => $laporan->id_laporan,
            'unit_asal_id'           => $this->unitA->id_unit,
            'kategori_asal_id'       => $this->katA->id_kategori,
            'unit_tujuan_id'         => $this->unitB->id_unit,
            'kategori_tujuan_id'     => $this->katB->id_kategori,
            'sub_kategori_tujuan_id' => $this->subB->id_sub,
            'status'                 => 'pending',
        ]);
        $this->assertEquals($this->katA->id_kategori, $laporan->fresh()->kategori_id);
        $this->assertEquals([$this->unitA->id_unit], $laporan->fresh()->units()->pluck('unit.id_unit')->all());

        // Unit diblokir saat mencoba memproses laporan selama pengajuan pending
        $updateResponse = $this->actingAs($this->userUnitA)
            ->put(route('unit.history-laporan.update', $history->id_history), [
                'status'  => 'diproses',
                'catatan' => 'Coba proses paksa',
            ]);
        $updateResponse->assertRedirect(route('unit.history-laporan.edit', $history->id_history));
        $updateResponse->assertSessionHas('failed');
        $this->assertEquals('menunggu', $history->fresh()->status);

        // Balasan Telegram dari Unit juga diblokir saat pending
        TelegramOutboxLaporan::create([
            'outbox_id'  => 'out-lock-1',
            'user_id'    => $this->userUnitA->id,
            'laporan_id' => $laporan->id_laporan,
            'history_id' => $history->id_history,
        ]);

        $teleResponse = $this->postJson(route('api.telegram.callback'), [
            'event'     => 'telegram.message_replied',
            'outbox_id' => 'out-lock-1',
            'sender'    => ['user_id' => $this->userUnitA->username],
            'reply'     => ['text' => 'PROSES: coba via telegram'],
        ]);
        $teleResponse->assertOk()->assertJson(['success' => false]);
        $this->assertEquals('menunggu', $history->fresh()->status);

        // Unit tidak bisa mengajukan duplikat saat masih pending
        $dupResponse = $this->actingAs($this->userUnitA)
            ->postJson(route('unit.history-laporan.pengalihan.store', $history->id_history), [
                'unit_tujuan_id'     => $this->unitC->id_unit,
                'kategori_tujuan_id' => $this->katC->id_kategori,
                'alasan_pengalihan'  => 'Duplikat',
            ]);
        $dupResponse->assertStatus(422);
    }

    public function test_unit_cannot_request_pengalihan_when_status_not_menunggu_or_kategori_mismatch(): void
    {
        [$laporanDiproses, $historyDiproses] = $this->createLaporan('UNUJA-ELP-20261206-0002', 'diproses');

        $this->actingAs($this->userUnitA)
            ->postJson(route('unit.history-laporan.pengalihan.store', $historyDiproses->id_history), [
                'unit_tujuan_id'     => $this->unitB->id_unit,
                'kategori_tujuan_id' => $this->katB->id_kategori,
                'alasan_pengalihan'  => 'Harusnya gagal',
            ])
            ->assertStatus(422);

        [$laporanMenunggu, $historyMenunggu] = $this->createLaporan('UNUJA-ELP-20261206-0003', 'menunggu');

        // Kategori C tidak dimiliki Unit B
        $this->actingAs($this->userUnitA)
            ->postJson(route('unit.history-laporan.pengalihan.store', $historyMenunggu->id_history), [
                'unit_tujuan_id'     => $this->unitB->id_unit,
                'kategori_tujuan_id' => $this->katC->id_kategori,
                'alasan_pengalihan'  => 'Mismatch kategori',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('kategori_tujuan_id');
    }

    public function test_admin_can_reject_pengalihan_and_unlock_unit(): void
    {
        [$laporan, $history] = $this->createLaporan('UNUJA-ELP-20261206-0004');

        $pengalihan = PengalihanLaporan::create([
            'laporan_id'         => $laporan->id_laporan,
            'history_id'         => $history->id_history,
            'unit_asal_id'       => $this->unitA->id_unit,
            'kategori_asal_id'   => $this->katA->id_kategori,
            'unit_tujuan_id'     => $this->unitB->id_unit,
            'kategori_tujuan_id' => $this->katB->id_kategori,
            'diajukan_oleh'      => $this->userUnitA->id,
            'alasan_pengalihan'  => 'Bukan bagian kami',
            'status'             => 'pending',
        ]);

        // Wajib isi catatan saat menolak
        $this->actingAs($this->admin)
            ->postJson(route('admin.pengalihan-laporan.reject', $pengalihan->id_pengalihan), [
                'catatan_admin' => '',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('catatan_admin');

        $rejectRes = $this->actingAs($this->admin)
            ->postJson(route('admin.pengalihan-laporan.reject', $pengalihan->id_pengalihan), [
                'catatan_admin' => 'Tetap menjadi kewenangan Unit A',
            ]);

        $rejectRes->assertOk()->assertJson([
            'status'        => 'success',
            'pending_count' => 0,
        ]);

        $this->assertDatabaseHas('pengalihan_laporan', [
            'id_pengalihan' => $pengalihan->id_pengalihan,
            'status'        => 'ditolak',
            'diproses_oleh' => $this->admin->id,
            'catatan_admin' => 'Tetap menjadi kewenangan Unit A',
        ]);

        // Unit A sekarang bisa memproses laporan lagi
        $this->actingAs($this->userUnitA)
            ->put(route('unit.history-laporan.update', $history->id_history), [
                'status'  => 'diproses',
                'catatan' => 'Diproses oleh Unit A',
            ])
            ->assertRedirect(route('unit.history-laporan.index'));

        $this->assertEquals('diproses', $history->fresh()->status);
    }

    public function test_admin_can_approve_and_override_target_unit_kategori_notifies_new_unit_and_logs_timeline(): void
    {
        [$laporan, $history] = $this->createLaporan('UNUJA-ELP-20261206-0005');

        // Unit A mengusulkan Unit B, namun Admin mengoreksi ke Unit C + Kat C + Sub C
        $pengalihan = PengalihanLaporan::create([
            'laporan_id'         => $laporan->id_laporan,
            'history_id'         => $history->id_history,
            'unit_asal_id'       => $this->unitA->id_unit,
            'kategori_asal_id'   => $this->katA->id_kategori,
            'unit_tujuan_id'     => $this->unitB->id_unit,
            'kategori_tujuan_id' => $this->katB->id_kategori,
            'diajukan_oleh'      => $this->userUnitA->id,
            'alasan_pengalihan'  => 'Sepertinya ke Unit B',
            'status'             => 'pending',
        ]);

        $telegramMock = Mockery::mock(TelegramNotificationService::class);
        $telegramMock->shouldReceive('notifyLaporanDialihkan')
            ->once()
            ->with(Mockery::type(Laporan::class), Mockery::type(PengalihanLaporan::class));
        $this->app->instance(TelegramNotificationService::class, $telegramMock);

        $approveRes = $this->actingAs($this->admin)
            ->postJson(route('admin.pengalihan-laporan.approve', $pengalihan->id_pengalihan), [
                'unit_disetujui_id'         => $this->unitC->id_unit,
                'kategori_disetujui_id'     => $this->katC->id_kategori,
                'sub_kategori_disetujui_id' => $this->subC->id_sub,
                'catatan_admin'             => 'Lebih tepat ditangani Unit C',
            ]);

        $approveRes->assertOk()->assertJson([
            'status'        => 'success',
            'pending_count' => 0,
        ]);

        $freshLaporan = $laporan->fresh();
        $this->assertEquals($this->katC->id_kategori, $freshLaporan->kategori_id);
        $this->assertEquals($this->subC->id_sub, $freshLaporan->sub_kategori_id);
        $this->assertEquals('menunggu', $freshLaporan->status);
        $this->assertEquals([$this->unitC->id_unit], $freshLaporan->units()->pluck('unit.id_unit')->all());

        $this->assertDatabaseHas('pengalihan_laporan', [
            'id_pengalihan'             => $pengalihan->id_pengalihan,
            'status'                    => 'disetujui',
            'unit_disetujui_id'         => $this->unitC->id_unit,
            'kategori_disetujui_id'     => $this->katC->id_kategori,
            'sub_kategori_disetujui_id' => $this->subC->id_sub,
            'diproses_oleh'             => $this->admin->id,
        ]);

        // Log timeline tercatat
        $log = LogStatusLaporan::where('history_id', $history->id_history)->latest('id_log')->first();
        $this->assertNotNull($log);
        $this->assertEquals('menunggu', $log->status);
        $this->assertStringContainsString('UNIT C', $log->catatan);
        $this->assertStringContainsString('Lebih tepat ditangani Unit C', $log->catatan);

        // Unit A tidak lagi bisa mengakses laporan; Unit C bisa mengakses
        $this->actingAs($this->userUnitA)
            ->get(route('unit.history-laporan.edit', $history->id_history))
            ->assertNotFound();

        $this->actingAs($this->userUnitC)
            ->get(route('unit.history-laporan.edit', $history->id_history))
            ->assertOk();

        // Tidak bisa double-approve
        $this->actingAs($this->admin)
            ->postJson(route('admin.pengalihan-laporan.approve', $pengalihan->id_pengalihan), [
                'unit_disetujui_id'     => $this->unitC->id_unit,
                'kategori_disetujui_id' => $this->katC->id_kategori,
            ])
            ->assertStatus(422);
    }

    public function test_admin_can_view_pengalihan_page_and_show_endpoint_and_non_admin_is_blocked(): void
    {
        [$laporan, $history] = $this->createLaporan('UNUJA-ELP-20261206-0006');

        $pengalihan = PengalihanLaporan::create([
            'laporan_id'         => $laporan->id_laporan,
            'history_id'         => $history->id_history,
            'unit_asal_id'       => $this->unitA->id_unit,
            'kategori_asal_id'   => $this->katA->id_kategori,
            'unit_tujuan_id'     => $this->unitB->id_unit,
            'kategori_tujuan_id' => $this->katB->id_kategori,
            'diajukan_oleh'      => $this->userUnitA->id,
            'alasan_pengalihan'  => 'Uji tampil admin',
            'status'             => 'pending',
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.pengalihan-laporan.index'))
            ->assertOk()
            ->assertSee('Pengajuan Pengalihan Unit');

        $this->actingAs($this->admin)
            ->getJson(route('admin.pengalihan-laporan.show', $pengalihan->id_pengalihan))
            ->assertOk()
            ->assertJsonPath('pengalihan.id_pengalihan', $pengalihan->id_pengalihan)
            ->assertJsonPath('pengalihan.unit_tujuan.nama_unit', 'UNIT B');

        // Unit biasa tidak boleh akses halaman & aksi admin pengalihan
        $this->actingAs($this->userUnitA)
            ->get(route('admin.pengalihan-laporan.index'))
            ->assertRedirect(route('beranda'));

        $this->actingAs($this->userUnitA)
            ->postJson(route('admin.pengalihan-laporan.approve', $pengalihan->id_pengalihan), [
                'unit_disetujui_id'     => $this->unitB->id_unit,
                'kategori_disetujui_id' => $this->katB->id_kategori,
            ])
            ->assertRedirect(route('beranda'));
    }
}
