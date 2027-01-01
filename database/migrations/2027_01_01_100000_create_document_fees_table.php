<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('document_fees', function (Blueprint $table) {
            $table->id();
            $table->string('type')->unique();
            $table->decimal('amount', 8, 2);
            $table->timestamps();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('alter table document_fees enable row level security');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('document_fees');
    }
};
