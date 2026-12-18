<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_books', function (Blueprint $table) {

            // Customized Book Information
            $table->string('custom_title')->nullable();
            $table->string('custom_author')->nullable();
            $table->text('custom_description')->nullable();
            $table->string('custom_cover_url', 2048)->nullable();
            $table->unsignedSmallInteger('custom_publication_year')->nullable();
            $table->unsignedInteger('custom_total_pages')->nullable();
            $table->string('custom_genre')->nullable();

            // Edition Information
            $table->string('edition')->nullable();
            $table->string('publisher')->nullable();
            $table->string('isbn', 20)->nullable();

            // Personal Collection Information
            $table->string('book_format', 30)->nullable();
            $table->unsignedInteger('quantity')->default(1);
            $table->string('acquisition_type', 30)->nullable();

            // Purchase Information
            $table->date('purchase_date')->nullable();
            $table->decimal('purchase_price', 12, 2)->nullable();
            $table->string('purchased_from')->nullable();

            // Personal Notes
            $table->text('personal_notes')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('user_books', function (Blueprint $table) {

            $table->dropColumn([
                'custom_title',
                'custom_author',
                'custom_description',
                'custom_cover_url',
                'custom_publication_year',
                'custom_total_pages',
                'custom_genre',
                'edition',
                'publisher',
                'isbn',
                'book_format',
                'quantity',
                'acquisition_type',
                'purchase_date',
                'purchase_price',
                'purchased_from',
                'personal_notes',
            ]);

        });
    }
};