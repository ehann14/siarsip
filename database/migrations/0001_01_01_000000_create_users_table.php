<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $t) {
            $t->id();
            $t->string('name', 30)->unique();
        });
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->foreignId('role_id')->constrained()->restrictOnDelete();
            $t->string('name');
            $t->string('username', 50)->unique();
            $t->string('password');
            $t->boolean('is_active')->default(true);
            $t->rememberToken();
            $t->timestamps();
        });
        Schema::create('sessions', function (Blueprint $t) {
            $t->string('id')->primary();
            $t->foreignId('user_id')->nullable()->index();
            $t->string('ip_address', 45)->nullable();
            $t->text('user_agent')->nullable();
            $t->longText('payload');
            $t->integer('last_activity')->index();
        });
        Schema::create('letter_types', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
            $t->timestamps();
        });
        Schema::create('archives', function (Blueprint $t) {
            $t->id();
            $t->string('letter_number', 100)->index();
            $t->string('registration_number', 100)->index();
            $t->foreignId('letter_type_id')->constrained()->restrictOnDelete();
            $t->string('applicant_name')->index();
            $t->date('letter_date')->index();
            $t->text('description');
            $t->string('file_path');
            $t->foreignId('uploaded_by')->constrained('users')->restrictOnDelete();
            $t->timestamps(); // created_at = tanggal pengarsipan
            $t->softDeletes();
            $t->unique(['letter_number', 'registration_number']);
        });
        Schema::create('archive_activity_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('archive_id')->nullable()->constrained()->nullOnDelete();
            $t->string('action', 50);
            $t->timestamp('created_at')->useCurrent()->index();
        });
        Schema::create('system_settings', function (Blueprint $t) {
            $t->string('key')->primary();
            $t->text('value')->nullable();
        });
    }

    public function down(): void
    {
        foreach (['system_settings','archive_activity_logs','archives','letter_types','sessions','users','roles'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};