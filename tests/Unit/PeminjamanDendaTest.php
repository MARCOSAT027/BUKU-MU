<?php

namespace Tests\Unit;

use App\Models\Peminjaman;
use Carbon\Carbon;
use Tests\TestCase;

class PeminjamanDendaTest extends TestCase
{
    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_it_calculates_running_fines_only_for_overdue_loans(): void
    {
        Carbon::setTestNow('2026-11-17');

        $overdue = new Peminjaman([
            'status' => 'dipinjam',
            'tanggal_kembali' => '2026-11-14',
        ]);
        $dueToday = new Peminjaman([
            'status' => 'dipinjam',
            'tanggal_kembali' => '2026-11-17',
        ]);

        $this->assertSame(3, $overdue->hariTerlambat());
        $this->assertSame(3000, $overdue->dendaBerjalan());
        $this->assertSame(0, $dueToday->dendaBerjalan());
    }

    public function test_it_uses_the_return_date_for_final_fines(): void
    {
        $peminjaman = new Peminjaman([
            'status' => 'dikembalikan',
            'tanggal_kembali' => '2026-11-14',
            'tanggal_dikembalikan' => '2026-11-17',
            'denda' => 3000,
            'denda_lunas' => false,
        ]);

        $this->assertSame(3, $peminjaman->hariTerlambat());
        $this->assertTrue($peminjaman->punyaDendaBelumLunas());
        $this->assertSame('Rp 3.000', Peminjaman::rupiah($peminjaman->denda));
    }
}
