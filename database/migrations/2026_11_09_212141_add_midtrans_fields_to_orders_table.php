
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('midtrans_order_id')
                ->nullable()
                ->unique();

            $table->text('snap_token')->nullable();

            $table->string('transaction_status')->nullable();

            $table->string('payment_type')->nullable();

            $table->timestamp('paid_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropUnique(['midtrans_order_id']);

            $table->dropColumn([
                'user_id',
                'midtrans_order_id',
                'snap_token',
                'transaction_status',
                'payment_type',
                'paid_at',
            ]);
        });
    }
};
