<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTimezoneToUsersTable extends Migration {
    public function up(){
        Schema::table('users', function(Blueprint $table){
            if (!Schema::hasColumn('users', 'timezone')) {
                $table->string('timezone')->default('UTC')->after('password');
            }
            if (!Schema::hasColumn('users','avatar')) {
                $table->string('avatar')->nullable()->after('timezone');
            }
            if (!Schema::hasColumn('users','is_active')) {
                $table->boolean('is_active')->default(true)->after('avatar');
            }
        });
    }
    public function down(){
        Schema::table('users', function(Blueprint $table){
            $table->dropColumn(['timezone','avatar','is_active']);
        });
    }
}
