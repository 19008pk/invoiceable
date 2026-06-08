<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::connection('tenant')->create('devices', function (Blueprint $table) {
            $table->id();
            $table->string('device_uid')->unique();
            $table->foreignId('user_id')->index();
            $table->string('name')->nullable();
            $table->string('platform')->nullable();
            $table->string('app_version')->nullable();
            $table->string('sync_cursor')->nullable();
            $table->timestamp('trusted_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();
        });

        Schema::connection('tenant')->create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_user_id')->nullable()->index();
            $table->foreignId('device_id')->nullable()->index();
            $table->string('entity_type')->index();
            $table->string('entity_id')->nullable()->index();
            $table->string('action')->index();
            $table->json('before')->nullable();
            $table->json('after')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('occurred_at')->index();
            $table->timestamps();
        });

        Schema::connection('tenant')->create('sync_operations', function (Blueprint $table) {
            $table->id();
            $table->uuid('operation_id')->unique();
            $table->uuid('idempotency_key')->unique();
            $table->foreignId('device_id')->nullable()->index();
            $table->foreignId('user_id')->index();
            $table->string('entity_type')->index();
            $table->string('entity_id')->nullable()->index();
            $table->string('operation_type');
            $table->unsignedBigInteger('base_version')->nullable();
            $table->json('payload');
            $table->string('status')->default('pending')->index();
            $table->unsignedInteger('retry_count')->default(0);
            $table->text('failure_reason')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->timestamps();

            $table->index(['entity_type', 'entity_id']);
        });
    }

    public function down(): void
    {
        Schema::connection('tenant')->dropIfExists('sync_operations');
        Schema::connection('tenant')->dropIfExists('audit_logs');
        Schema::connection('tenant')->dropIfExists('devices');
    }
};
