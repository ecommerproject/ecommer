<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            if (! Schema::hasColumn('orders', 'khqr_payload')) {
                $table->text('khqr_payload')->nullable()->after('transaction_ref');
            }
            if (! Schema::hasColumn('orders', 'khqr_md5')) {
                $table->string('khqr_md5', 32)->nullable()->after('khqr_payload');
            }
            if (! Schema::hasColumn('orders', 'khqr_generated_at')) {
                $table->timestamp('khqr_generated_at')->nullable()->after('khqr_md5');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropColumn(['khqr_payload', 'khqr_md5', 'khqr_generated_at']);
        });
    }
};
