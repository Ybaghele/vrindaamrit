<?php
// database/migrations/xxxx_add_is_admin_to_users_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsAdminToUsersTable extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Change user_type to include admin
            $table->enum('user_type', ['customer', 'farmer', 'admin'])->default('customer')->change();
            
            // Add admin-specific fields
            $table->string('role')->nullable(); // super_admin, admin, manager
            $table->json('permissions')->nullable();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('user_type', ['customer', 'farmer'])->default('customer')->change();
            $table->dropColumn(['role', 'permissions']);
        });
    }
}