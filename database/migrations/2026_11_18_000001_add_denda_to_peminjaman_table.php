<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            if (! Schema::hasColumn('peminjaman', 'tanggal_dikembalikan')) {
                $table->date('tanggal_dikembalikan')->nullable()->after('tanggal_kembali');
            }
            if (! Schema::hasColumn('peminjaman', 'denda')) {
                $table->unsignedInteger('denda')->default(0)->after('respon');
            }
            if (! Schema::hasColumn('peminjaman', 'denda_lunas')) {
                $table->boolean('denda_lunas')->default(false)->after('denda');
            }
        });
    }

    public function down(): void
    {
        $columns = array_values(array_filter(
            ['tanggal_dikembalikan', 'denda', 'denda_lunas'],
            fn (string $column): bool => Schema::hasColumn('peminjaman', $column)
        ));

        if ($columns !== []) {
            Schema::table('peminjaman', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};
