    <?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration
    {
        /**
         * Jalankan migrasi.
         */
        public function up(): void
        {
            Schema::table('portofolios', function (Blueprint $table) {
                // Tambahkan kolom user_id setelah kolom id dan buat sebagai foreign key
                $table->foreignId('user_id')->after('id')->constrained()->onDelete('cascade');
            });
        }

        /**
         * Batalkan migrasi.
         */
        public function down(): void
        {
            Schema::table('portofolios', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            });
        }
    };
    
