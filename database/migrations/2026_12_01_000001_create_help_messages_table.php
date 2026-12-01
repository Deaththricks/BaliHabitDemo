<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * help_messages: what parents send from "Bantuan Ayah & Bunda" (D-50), one row per
 * message, so admins can read them (before, they only stayed in the parent's browser).
 * - name and email are kept as typed in the form.
 * - user_id is the parent who sent it. If that account is ever removed (e.g. the demo
 *   data remover), the message stays and user_id becomes empty.
 * - read_at / done_at: when an admin opened it / marked it handled (empty = not yet).
 * Times are Bali time, like the other tables (D-06).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('help_messages', function (Blueprint $table) {
            $table->bigInteger('help_message_id', true);
            $table->bigInteger('user_id')->nullable();
            $table->string('name', 100);
            $table->string('email', 150);
            $table->string('category', 50);
            $table->text('message');
            $table->dateTime('read_at')->nullable();
            $table->dateTime('done_at')->nullable();
            $table->dateTime('created_at');
            $table->dateTime('updated_at');

            $table->foreign('user_id')->references('user_id')->on('users')->nullOnDelete();
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('help_messages');
    }
};
