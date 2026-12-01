<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * users.gender (D-59): a parent picks "Ayah" (male) or "Ibu" (female) when signing up,
 * and the dashboard greets them "Halo Ayah!" / "Halo Ibu!". Same values as
 * children.gender. Empty for admins and for accounts made before this column.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('gender', ['male', 'female'])->nullable()->after('pekerjaan');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('gender');
        });
    }
};
