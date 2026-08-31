<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Migration des données existantes (commande à produit unique) vers order_items,
        // avant de retirer les colonnes product_id / quantite / forfait de la table orders.
        if (Schema::hasColumn('orders', 'product_id')) {
            DB::table('orders')->orderBy('id')->chunk(100, function ($orders) {
                foreach ($orders as $order) {
                    $product = DB::table('products')->find($order->product_id);
                    if (! $product) {
                        continue;
                    }

                    DB::table('order_items')->insert([
                        'order_id' => $order->id,
                        'product_id' => $order->product_id,
                        'quantite' => $order->quantite,
                        'forfait' => $order->forfait,
                        'prix_unitaire' => $product->prix_unitaire,
                        'prix_installation' => $order->forfait === 'achat_installation' ? $product->prix_installation : 0,
                        'sous_total' => $order->montant_total,
                        'created_at' => $order->created_at,
                        'updated_at' => $order->updated_at,
                    ]);
                }
            });
        }

        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'product_id')) {
                $table->dropForeign(['product_id']);
                $table->dropColumn(['product_id', 'quantite', 'forfait']);
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('product_id')->nullable()->after('user_id')->constrained();
            $table->unsignedInteger('quantite')->default(1)->after('product_id');
            $table->enum('forfait', ['achat', 'achat_installation'])->default('achat')->after('quantite');
        });
    }
};
