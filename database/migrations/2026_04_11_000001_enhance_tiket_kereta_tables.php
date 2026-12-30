<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('keretas', function (Blueprint $table) {
            if (! Schema::hasColumn('keretas', 'kode_kereta')) {
                $table->string('kode_kereta', 20)->nullable()->unique()->after('id');
            }
            if (! Schema::hasColumn('keretas', 'kapasitas_kursi')) {
                $table->unsignedInteger('kapasitas_kursi')->default(40)->after('kelas');
            }
            if (! Schema::hasColumn('keretas', 'fasilitas')) {
                $table->string('fasilitas')->nullable()->after('kapasitas_kursi');
            }
        });

        Schema::table('jadwals', function (Blueprint $table) {
            if (! Schema::hasColumn('jadwals', 'jam_tiba')) {
                $table->time('jam_tiba')->nullable()->after('jam_berangkat');
            }
            if (! Schema::hasColumn('jadwals', 'estimasi')) {
                $table->string('estimasi', 50)->nullable()->after('jam_tiba');
            }
            if (! Schema::hasColumn('jadwals', 'status')) {
                $table->string('status', 20)->default('Aktif')->after('harga');
            }
        });

        Schema::table('pemesanans', function (Blueprint $table) {
            if (! Schema::hasColumn('pemesanans', 'kode_booking')) {
                $table->string('kode_booking', 30)->nullable()->unique()->after('id');
            }
            if (! Schema::hasColumn('pemesanans', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('kode_booking')->constrained('users')->nullOnDelete();
            }
        });

        Schema::table('kursis', function (Blueprint $table) {
            if (! Schema::hasColumn('kursis', 'pemesanan_id')) {
                $table->foreignId('pemesanan_id')->nullable()->after('jadwal_id')->constrained('pemesanans')->nullOnDelete();
            }
        });

        Schema::table('pembayarans', function (Blueprint $table) {
            if (! Schema::hasColumn('pembayarans', 'kode_pembayaran')) {
                $table->string('kode_pembayaran', 30)->nullable()->unique()->after('id');
            }
            if (! Schema::hasColumn('pembayarans', 'dibayar_pada')) {
                $table->timestamp('dibayar_pada')->nullable()->after('status');
            }
        });

        // Allow 'Dibatalkan' status on MySQL; SQLite ignores enum enforcement or uses CHECK
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE pemesanans MODIFY status ENUM('Pending','Lunas','Dibatalkan') NOT NULL DEFAULT 'Pending'");
            DB::statement("ALTER TABLE pembayarans MODIFY status ENUM('Pending','Lunas','Dibatalkan') NOT NULL DEFAULT 'Pending'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE pemesanans MODIFY status ENUM('Pending','Lunas') NOT NULL DEFAULT 'Pending'");
            DB::statement("ALTER TABLE pembayarans MODIFY status ENUM('Pending','Lunas') NOT NULL DEFAULT 'Pending'");
        }

        Schema::table('pembayarans', function (Blueprint $table) {
            if (Schema::hasColumn('pembayarans', 'kode_pembayaran')) {
                $table->dropColumn('kode_pembayaran');
            }
            if (Schema::hasColumn('pembayarans', 'dibayar_pada')) {
                $table->dropColumn('dibayar_pada');
            }
        });

        Schema::table('kursis', function (Blueprint $table) {
            if (Schema::hasColumn('kursis', 'pemesanan_id')) {
                $table->dropConstrainedForeignId('pemesanan_id');
            }
        });

        Schema::table('pemesanans', function (Blueprint $table) {
            if (Schema::hasColumn('pemesanans', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }
            if (Schema::hasColumn('pemesanans', 'kode_booking')) {
                $table->dropColumn('kode_booking');
            }
        });

        Schema::table('jadwals', function (Blueprint $table) {
            $cols = array_filter(['jam_tiba', 'estimasi', 'status'], fn ($c) => Schema::hasColumn('jadwals', $c));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('keretas', function (Blueprint $table) {
            $cols = array_filter(['kode_kereta', 'kapasitas_kursi', 'fasilitas'], fn ($c) => Schema::hasColumn('keretas', $c));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });
    }
};
