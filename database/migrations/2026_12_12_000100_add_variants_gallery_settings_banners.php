<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('size', 20);
            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['product_id', 'size']);
        });

        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow')->nullable();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('button_text')->nullable();
            $table->string('link')->nullable();
            $table->string('image');
            $table->string('theme', 10)->default('dark'); // text colour over the image
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->foreignId('variant_id')->nullable()->after('product_id')->constrained('product_variants')->nullOnDelete();
        });

        // Move the old "sizes" list into real variants, splitting stock across sizes.
        $now = now();
        foreach (DB::table('products')->whereNotNull('sizes')->get(['id', 'sizes', 'stock']) as $product) {
            $sizes = json_decode($product->sizes, true) ?: [];
            if (! $sizes) {
                continue;
            }
            $base = intdiv((int) $product->stock, count($sizes));
            $extra = (int) $product->stock % count($sizes);
            foreach (array_values($sizes) as $i => $size) {
                DB::table('product_variants')->insert([
                    'product_id' => $product->id,
                    'size' => (string) $size,
                    'stock' => $base + ($i < $extra ? 1 : 0),
                    'sort_order' => $i,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // Existing single images become the first gallery image.
        foreach (DB::table('products')->whereNotNull('image')->get(['id', 'image']) as $product) {
            DB::table('product_images')->insert([
                'product_id' => $product->id, 'path' => $product->image, 'sort_order' => 0,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('sizes');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->json('sizes')->nullable();
        });
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('variant_id');
        });
        Schema::dropIfExists('banners');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('product_variants');
    }
};
