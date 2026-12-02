<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * missions.illustration: the optional picture of a mission (D-64), a path on the public
 * disk such as "missions/illustrations/abc.png". Gandhi's Mission Management saves it
 * (Admin\MissionController) and his Misi page shows it (MissionProgressController).
 * Empty = no picture; the Misi page then shows its "Belum ada gambar ilustrasi" box.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('missions', function (Blueprint $table) {
            $table->string('illustration', 255)->nullable()->after('mission_text');
        });
    }

    public function down(): void
    {
        Schema::table('missions', function (Blueprint $table) {
            $table->dropColumn('illustration');
        });
    }
};
