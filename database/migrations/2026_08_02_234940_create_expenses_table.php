<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // খরচের নাম (যেমন: Facebook Ad, Office Rent)
            $table->string('category'); // মার্কেটিং, প্যাকেজিং, ইউটিলিটি, বেতন, অন্যান্য
            $table->decimal('amount', 10, 2); // খরচের পরিমাণ
            $table->date('expense_date'); // তারিখ
            $table->text('notes')->nullable(); // অতিরিক্ত নোট
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // কে এন্ট্রি করেছে
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('expenses');
    }
};