<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('last_name_change')->nullable()->after('ban_reason');
            $table->boolean('notify_on_name_change')->default(true)->after('last_name_change');
            $table->boolean('show_old_name_in_posts')->default(false)->after('notify_on_name_change');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['last_name_change', 'notify_on_name_change', 'show_old_name_in_posts']);
        });
    }
};