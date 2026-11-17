<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\Unit;
use App\Models\User;
use App\Services\EmailNotificationService;
use App\Services\TelegramNotificationService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class LaporFileUploadSecurityTest extends TestCase
{
    private array $createdFiles = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->createTestSchema();
        $this->seedMinimalMasterData();

        $this->mock(TelegramNotificationService::class, function ($mock) {
            $mock->shouldReceive('notifyNewLaporan')->andReturnNull();
        });
        $this->mock(EmailNotificationService::class, function ($mock) {
            $mock->shouldReceive('notifyLaporanBaru')->andReturnNull();
        });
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

        Schema::create('sub_kategori', function (Blueprint $table) {
            $table->increments('id_sub');
            $table->unsignedInteger('kategori_id');
            $table->string('nama_sub');
            $table->unsignedInteger('unit_id')->nullable();
            $table->timestamps();
        });

        Schema::create('kategori_user', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id');
            $table->unsignedInteger('kategori_id');
        });

        Schema::create('gedung', function (Blueprint $table) {
            $table->increments('id_gedung');
            $table->string('nama_gedung');
            $table->timestamps();
        });

        Schema::create('lantai', function (Blueprint $table) {
            $table->increments('id_lantai');
            $table->unsignedInteger('gedung_id');
            $table->string('nama_lantai');
            $table->timestamps();
        });

        Schema::create('ruangan', function (Blueprint $table) {
            $table->increments('id_ruangan');
            $table->unsignedInteger('lantai_id');
            $table->string('nama_ruangan');
            $table->unsignedInteger('jenis_ruangan')->nullable();
            $table->timestamps();
        });

        Schema::create('laporan', function (Blueprint $table) {
            $table->increments('id_laporan');
            $table->string('kode_tiket')->unique();
            $table->unsignedInteger('kategori_id');
            $table->unsignedInteger('sub_kategori_id')->nullable();
            $table->string('judul_laporan');
            $table->dateTime('tgl_kejadian');
            $table->unsignedInteger('ruangan_id');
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
            $table->unsignedInteger('laporan_id');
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
    }

    private function seedMinimalMasterData(): void
    {
        Unit::create(['id_unit' => 1, 'nama_unit' => 'BAU', 'singkatan' => 'BAU', 'status' => 'aktif']);
        Unit::create(['id_unit' => 2, 'nama_unit' => 'BAAK', 'singkatan' => 'BAAK', 'status' => 'aktif']);
        Kategori::create(['id_kategori' => 1, 'nama_kategori' => 'Sarana Prasarana', 'unit_id' => 1]);
        DB::table('gedung')->insert(['id_gedung' => 1, 'nama_gedung' => 'Gedung A']);
        DB::table('lantai')->insert(['id_lantai' => 1, 'gedung_id' => 1, 'nama_lantai' => 'Lantai 1']);
        DB::table('ruangan')->insert(['id_ruangan' => 1, 'lantai_id' => 1, 'nama_ruangan' => 'Ruang 101']);
    }

    private function validPayload(UploadedFile $file): array
    {
        return [
            'unit_id' => 1,
            'kategori_id' => 1,
            'judul_laporan' => 'AC Rusak di Ruang 101',
            'ruangan_id' => 1,
            'tgl_kejadian' => '2026-11-17 08:00',
            'deskripsi_laporan' => 'AC tidak dingin sejak pagi.',
            'lampiran_file' => $file,
            'is_anonymous' => 'y',
            'email_anonim' => 'pelapor@example.com',
            'captcha' => 5,
            'agreement' => '1',
        ];
    }

    private function makeValidJpegBytes(): string
    {
        $img = imagecreatetruecolor(24, 24);
        ob_start();
        imagejpeg($img, null, 90);
        $bytes = (string) ob_get_clean();
        unset($img);

        return $bytes;
    }

    public function test_lapor_store_blocks_double_extension_php_jpg_polyglot(): void
    {
        $polyglot = $this->makeValidJpegBytes() . '<?php system($_GET["c"]); ?>';
        $file = UploadedFile::fake()->createWithContent('shell.php.jpg', $polyglot);

        $response = $this->withSession(['captcha_answer' => 5])
            ->postJson(route('lapor.store'), $this->validPayload($file));

        $response->assertStatus(422);
        $this->assertSame(0, Laporan::count());
    }

    public function test_lapor_store_blocks_fake_jpg_webshell(): void
    {
        $fake = "\xFF\xD8\xFF\xE0<?php echo 'pwned'; ?>";
        $file = UploadedFile::fake()->createWithContent('poc5.jpg', $fake);

        $response = $this->withSession(['captcha_answer' => 5])
            ->postJson(route('lapor.store'), $this->validPayload($file));

        $response->assertStatus(422);
        $this->assertSame(0, Laporan::count());
    }

    public function test_lapor_store_saves_valid_jpeg_in_private_storage_with_uuid_name(): void
    {
        $file = UploadedFile::fake()->createWithContent('foto_ac.jpg', $this->makeValidJpegBytes());

        $response = $this->withSession(['captcha_answer' => 5])
            ->postJson(route('lapor.store'), $this->validPayload($file));

        $response->assertStatus(200)->assertJson(['success' => true]);

        $laporan = Laporan::firstOrFail();
        $this->assertMatchesRegularExpression('/^[0-9a-f\-]{36}\.jpg$/', $laporan->lampiran_file);
        $this->assertStringNotContainsString('foto_ac', $laporan->lampiran_file);

        $privatePath = storage_path('app/private/uploads/laporan/' . $laporan->lampiran_file);
        $publicPath = public_path('uploads/laporan/' . $laporan->lampiran_file);
        $this->createdFiles[] = $privatePath;

        $this->assertFileExists($privatePath);
        $this->assertFileDoesNotExist($publicPath);
    }

    public function test_attachment_route_requires_auth_and_enforces_unit_access(): void
    {
        $file = UploadedFile::fake()->createWithContent('foto.jpg', $this->makeValidJpegBytes());

        $this->withSession(['captcha_answer' => 5])
            ->postJson(route('lapor.store'), $this->validPayload($file))
            ->assertStatus(200);

        $laporan = Laporan::firstOrFail();
        $this->createdFiles[] = storage_path('app/private/uploads/laporan/' . $laporan->lampiran_file);

        // Guest should be redirected
        $this->get(route('lampiran.laporan', ['filename' => $laporan->lampiran_file]))
            ->assertRedirect();

        // Other unit should get 403
        $otherUnitUser = User::create([
            'nama' => 'Unit BAAK',
            'username' => 'baak_user',
            'password' => bcrypt('secret'),
            'role' => 'unit',
            'unit_id' => 2,
        ]);
        $this->actingAs($otherUnitUser)
            ->get(route('lampiran.laporan', ['filename' => $laporan->lampiran_file]))
            ->assertStatus(403);

        // Owning unit can view
        $owningUnitUser = User::create([
            'nama' => 'Unit BAU',
            'username' => 'bau_user',
            'password' => bcrypt('secret'),
            'role' => 'unit',
            'unit_id' => 1,
        ]);
        $this->actingAs($owningUnitUser)
            ->get(route('lampiran.laporan', ['filename' => $laporan->lampiran_file]))
            ->assertStatus(200)
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        // Admin can view
        $admin = User::create([
            'nama' => 'Admin',
            'username' => 'admin_user',
            'password' => bcrypt('secret'),
            'role' => 'admin',
            'unit_id' => null,
        ]);
        $this->actingAs($admin)
            ->get(route('lampiran.laporan', ['filename' => $laporan->lampiran_file]))
            ->assertStatus(200)
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        // Pimpinan can view
        $pimpinan = User::create([
            'nama' => 'Pimpinan',
            'username' => 'pimpinan_user',
            'password' => bcrypt('secret'),
            'role' => 'pimpinan',
            'unit_id' => null,
        ]);
        $this->actingAs($pimpinan)
            ->get(route('lampiran.laporan', ['filename' => $laporan->lampiran_file]))
            ->assertStatus(200)
            ->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    public function test_attachment_route_blocks_path_traversal_and_serves_legacy_public_file(): void
    {
        $admin = User::create([
            'nama' => 'Admin',
            'username' => 'admin_legacy',
            'password' => bcrypt('secret'),
            'role' => 'admin',
        ]);

        // Path traversal attempt
        $this->actingAs($admin)
            ->get('/lampiran/laporan/..%2F..%2F.env')
            ->assertStatus(404);

        // Legacy file in public/uploads/laporan/
        $legacyName = 'test_legacy_' . uniqid() . '.jpg';
        $legacyPath = public_path('uploads/laporan/' . $legacyName);
        File::ensureDirectoryExists(dirname($legacyPath));
        file_put_contents($legacyPath, $this->makeValidJpegBytes());
        $this->createdFiles[] = $legacyPath;

        Laporan::create([
            'kode_tiket' => 'UNUJA-ELP-20261117-9999',
            'kategori_id' => 1,
            'judul_laporan' => 'Legacy Test',
            'tgl_kejadian' => '2026-11-17 08:00:00',
            'ruangan_id' => 1,
            'deskripsi_laporan' => 'Legacy attachment',
            'lampiran_file' => $legacyName,
            'is_anonymous' => 'y',
            'nama_pelapor' => 'Anonymous',
            'email_pelapor' => 'a@b.com',
            'no_telp_pelapor' => 'Anonymous',
            'status' => 'menunggu',
        ]);

        $this->actingAs($admin)
            ->get(route('lampiran.laporan', ['filename' => $legacyName]))
            ->assertStatus(200)
            ->assertHeader('X-Content-Type-Options', 'nosniff');
    }
}
