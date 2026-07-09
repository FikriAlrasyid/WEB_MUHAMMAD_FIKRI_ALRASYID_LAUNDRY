<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transaction_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->onDelete('cascade');
            $table->foreignId('service_id')->constrained('services')->onDelete('restrict');
            $table->decimal('qty', 10, 2);
            $table->decimal('price', 10, 2);
            $table->decimal('subtotal', 10, 2);
            $table->timestamps();
        });

        // Migrate existing data (for UJIKOM/Existing system)
        $transactions = \Illuminate\Support\Facades\DB::table('transactions')->get();
        foreach ($transactions as $t) {
            $service = \Illuminate\Support\Facades\DB::table('services')->where('id', $t->service_id)->first();
            if ($service) {
                \Illuminate\Support\Facades\DB::table('transaction_details')->insert([
                    'transaction_id' => $t->id,
                    'service_id' => $t->service_id,
                    'qty' => $t->qty,
                    'price' => $service->price,
                    'subtotal' => $t->qty * $service->price,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Drop columns from transactions
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
            $table->dropColumn(['service_id', 'qty']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->foreignId('service_id')->nullable()->constrained('services')->onDelete('cascade');
            $table->decimal('qty', 10, 2)->nullable();
        });

        // Restore data
        $details = \Illuminate\Support\Facades\DB::table('transaction_details')->get();
        $restored = [];
        foreach ($details as $d) {
            if (!in_array($d->transaction_id, $restored)) {
                \Illuminate\Support\Facades\DB::table('transactions')
                    ->where('id', $d->transaction_id)
                    ->update([
                        'service_id' => $d->service_id,
                        'qty' => $d->qty
                    ]);
                $restored[] = $d->transaction_id;
            }
        }

        Schema::dropIfExists('transaction_details');
    }
};
