<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->unique();
            $table->foreignId('order_type_id')->constrained()->cascadeOnDelete();
            $table->foreignId('unit_id')->constrained()->cascadeOnDelete();
            $table->foreignId('manager_id')->constrained()->cascadeOnDelete();
            $table->foreignId('assigned_to_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('created_by_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('order_status_id')->constrained('order_statuses')->cascadeOnDelete();
            $table->date('date_downloaded');
            $table->decimal('order_value', 12, 2)->default(0);
            $table->string('customer_reference')->nullable();
            $table->string('pdf_path')->nullable();
            $table->longText('notes')->nullable();
            $table->foreignId('paused_reason_id')->nullable()->constrained('pause_reasons')->nullOnDelete();
            $table->longText('paused_notes')->nullable();
            $table->timestamp('paused_at')->nullable();
            $table->foreignId('paused_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('cancelled_reason')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->foreignId('cancelled_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('dispatched_at')->nullable();
            $table->timestamps();

            $table->index(['order_status_id', 'unit_id']);
            $table->index(['manager_id', 'assigned_to_user_id']);
            $table->index(['date_downloaded']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
