<?php
// database/migrations/xxxx_create_cart_items_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCartItemsTable extends Migration
{
    public function up()
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->integer('quantity')->default(1);
            $table->enum('delivery_frequency', ['daily', 'weekly', 'monthly', 'once'])->default('once');
            $table->json('customizations')->nullable(); // For milk: boiled/unboiled, etc.
            $table->decimal('price', 10, 2);
            $table->timestamps();
            
            $table->unique(['user_id', 'product_id', 'delivery_frequency']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('cart_items');
    }
}