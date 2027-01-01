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
        Schema::create('landing_page_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('landing_page_id')->constrained('landing_pages')->cascadeOnDelete();
            $table->date('view_date'); // শুধুমাত্র তারিখ সেভ হবে
            $table->unsignedInteger('views')->default(0); // ভিউ কাউন্ট হবে
            $table->timestamps();

            // একই দিনে একই পেজের জন্য যেন ডাবল এন্ট্রি না হয়
            $table->unique(['landing_page_id', 'view_date']); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('landing_page_views');
    }
};
