<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('re_account_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->constrained('re_accounts')->cascadeOnDelete();
            $table->string('account_type')->nullable();
            $table->string('sub_type')->nullable();
            $table->string('civilite')->nullable();
            $table->string('birth_place')->nullable();
            $table->string('nationality')->nullable();
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('id_document_type')->nullable();
            $table->string('id_document_recto')->nullable();
            $table->string('id_document_verso')->nullable();
            $table->string('photo_selfie')->nullable();
            $table->text('service_description')->nullable();
            $table->string('legal_form')->nullable();
            $table->string('sector')->nullable();
            $table->string('company_address')->nullable();
            $table->string('company_city')->nullable();
            $table->string('company_phone')->nullable();
            $table->string('company_email')->nullable();
            $table->string('company_website')->nullable();
            $table->string('company_logo')->nullable();
            $table->string('representative_name')->nullable();
            $table->string('representative_function')->nullable();
            $table->string('representative_email')->nullable();
            $table->string('representative_phone')->nullable();
            $table->string('validation_status')->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('re_account_documents');
    }
};
