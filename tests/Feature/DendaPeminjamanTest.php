<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DendaPeminjamanTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_admin_approval_decrements_stock_and_updates_status_together(): void
    {
        $user = User::factory()->create(['role' => 'pengguna']);
        $buku = $this->createBook();
        $peminjaman = Peminjaman::create([
            'user_id' => $user->id,
            'buku_id' => $buku->id,
            'tanggal_pinjam' => '2026-11-17',
            'tanggal_kembali' => '2026-11-24',
            'status' => 'menunggu',
        ]);

        $this->withSession(['login' => true, 'role' => 'admin'])
            ->put(route('admin.peminjaman.update', $peminjaman->id), [
                'status' => 'dipinjam',
                'respon' => 'Disetujui',
            ])
            ->assertRedirect(route('admin.peminjaman.show', $peminjaman->id));

        $this->assertDatabaseHas('buku', ['id' => $buku->id, 'stok' => 0]);
        $this->assertDatabaseHas('peminjaman', [
            'id' => $peminjaman->id,
            'status' => 'dipinjam',
            'respon' => 'Disetujui',
        ]);
    }

    public function test_admin_cannot_approve_a_loan_when_stock_is_empty(): void
    {
        $user = User::factory()->create(['role' => 'pengguna']);
        $buku = $this->createBook();
        $buku->update(['stok' => 0]);
        $peminjaman = Peminjaman::create([
            'user_id' => $user->id,
            'buku_id' => $buku->id,
            'tanggal_pinjam' => '2026-11-17',
            'tanggal_kembali' => '2026-11-24',
            'status' => 'menunggu',
        ]);

        $this->withSession(['login' => true, 'role' => 'admin'])
            ->from(route('admin.peminjaman.show', $peminjaman->id))
            ->put(route('admin.peminjaman.update', $peminjaman->id), [
                'status' => 'dipinjam',
                'respon' => 'Disetujui',
            ])
            ->assertRedirect(route('admin.peminjaman.show', $peminjaman->id))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('buku', ['id' => $buku->id, 'stok' => 0]);
        $this->assertDatabaseHas('peminjaman', [
            'id' => $peminjaman->id,
            'status' => 'menunggu',
            'respon' => null,
        ]);
    }

    public function test_admin_records_the_fine_when_returning_an_overdue_book(): void
    {
        Carbon::setTestNow('2026-11-17');

        $user = User::factory()->create(['role' => 'pengguna']);
        $buku = $this->createBook();
        $peminjaman = Peminjaman::create([
            'user_id' => $user->id,
            'buku_id' => $buku->id,
            'tanggal_pinjam' => '2026-11-04',
            'tanggal_kembali' => '2026-11-14',
            'status' => 'dipinjam',
        ]);

        $this->withSession(['login' => true, 'role' => 'admin'])
            ->put(route('admin.peminjaman.update', $peminjaman->id), [
                'status' => 'dikembalikan',
            ])
            ->assertRedirect(route('admin.peminjaman.show', $peminjaman->id));

        $peminjaman->refresh();

        $this->assertSame('2026-11-17', $peminjaman->tanggal_dikembalikan->format('Y-m-d'));
        $this->assertSame(3000, (int) $peminjaman->denda);
        $this->assertFalse($peminjaman->denda_lunas);
    }

    public function test_user_with_an_unpaid_fine_cannot_request_another_loan(): void
    {
        Carbon::setTestNow('2026-11-17');

        $user = User::factory()->create(['role' => 'pengguna']);
        $buku = $this->createBook();
        Peminjaman::create([
            'user_id' => $user->id,
            'buku_id' => $buku->id,
            'tanggal_pinjam' => '2026-11-01',
            'tanggal_kembali' => '2026-11-07',
            'tanggal_dikembalikan' => '2026-11-10',
            'status' => 'dikembalikan',
            'denda' => 3000,
            'denda_lunas' => false,
        ]);

        $this->withSession(['login' => true, 'user_id' => $user->id, 'role' => 'pengguna'])
            ->from(route('pengguna.buku.index'))
            ->post(route('pengguna.peminjaman.store'), [
                'buku_id' => $buku->id,
                'tanggal_pinjam' => '2026-11-17',
                'lama_pinjam' => 7,
            ])
            ->assertRedirect(route('pengguna.buku.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('peminjaman', 1);
    }

    public function test_admin_can_review_unpaid_fines(): void
    {
        $user = User::factory()->create(['role' => 'pengguna']);
        $buku = $this->createBook();
        Peminjaman::create([
            'user_id' => $user->id,
            'buku_id' => $buku->id,
            'tanggal_pinjam' => '2026-11-01',
            'tanggal_kembali' => '2026-11-07',
            'tanggal_dikembalikan' => '2026-11-10',
            'status' => 'dikembalikan',
            'denda' => 3000,
            'denda_lunas' => false,
        ]);

        $this->withSession(['login' => true, 'role' => 'admin'])
            ->get(route('admin.denda.index'))
            ->assertOk()
            ->assertSee('Denda Anggota')
            ->assertSee($user->name)
            ->assertSee('Rp 3.000');

        $this->get(route('admin.denda.show', $user->id))
            ->assertOk()
            ->assertSee('Buku Uji')
            ->assertSee('Belum lunas')
            ->assertSee('Lunaskan Semua');
    }

    public function test_admin_can_see_running_fines_for_overdue_loans(): void
    {
        Carbon::setTestNow('2026-11-17');

        $user = User::factory()->create(['role' => 'pengguna']);
        $buku = $this->createBook();
        Peminjaman::create([
            'user_id' => $user->id,
            'buku_id' => $buku->id,
            'tanggal_pinjam' => '2026-11-04',
            'tanggal_kembali' => '2026-11-14',
            'status' => 'dipinjam',
        ]);

        $this->withSession(['login' => true, 'role' => 'admin'])
            ->get(route('admin.denda.index'))
            ->assertOk()
            ->assertSee($user->name)
            ->assertSee('Rp 3.000');

        $this->get(route('admin.denda.show', $user->id))
            ->assertOk()
            ->assertSee('Buku Uji')
            ->assertSee('Perkiraan')
            ->assertSee('Berjalan')
            ->assertSee('Rp 3.000')
            ->assertDontSee('Lunaskan Semua');
    }

    private function createBook(): Buku
    {
        return Buku::create([
            'judul' => 'Buku Uji',
            'penulis' => 'Penulis Uji',
            'kategori' => 'Fiksi',
            'stok' => 1,
        ]);
    }
}
