<?php

namespace Tests\Feature\Concerns;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

trait CreatesCatalogSchema
{
    protected function createCatalogTables(): void
    {
        Schema::create('categories', function (Blueprint $table): void {
            $table->bigIncrements('id_categories');
            $table->string('category_name', 100);
            $table->text('description')->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();
        });

        Schema::create('books', function (Blueprint $table): void {
            $table->bigIncrements('id_books');
            $table->unsignedBigInteger('id_categories');
            $table->string('title', 200);
            $table->string('author', 150);
            $table->string('publisher', 150)->nullable();
            $table->string('isbn', 30)->nullable()->unique();
            $table->decimal('price', 12, 2);
            $table->integer('stock')->nullable()->default(0);
            $table->text('description')->nullable();
            $table->string('cover_image', 255)->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->foreign('id_categories')
                ->references('id_categories')
                ->on('categories');
        });
    }

    protected function createBookReferenceTables(): void
    {
        foreach (['cart_details', 'order_details', 'reviews', 'wishlists'] as $tableName) {
            Schema::create($tableName, function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('id_books');
            });
        }
    }

    protected function createBookInteractionTables(): void
    {
        Schema::create('carts', function (Blueprint $table): void {
            $table->bigIncrements('id_carts');
            $table->unsignedBigInteger('id_users');
            $table->timestamp('created_at')->nullable();
            $table->foreign('id_users')->references('id_users')->on('users');
        });

        Schema::create('cart_details', function (Blueprint $table): void {
            $table->bigIncrements('id_cart_details');
            $table->unsignedBigInteger('id_carts');
            $table->unsignedBigInteger('id_books');
            $table->integer('quantity')->default(1);
            $table->unique(['id_carts', 'id_books']);
            $table->foreign('id_carts')->references('id_carts')->on('carts');
            $table->foreign('id_books')->references('id_books')->on('books');
        });

        Schema::create('wishlists', function (Blueprint $table): void {
            $table->bigIncrements('id_wishlists');
            $table->unsignedBigInteger('id_users');
            $table->unsignedBigInteger('id_books');
            $table->timestamp('created_at')->nullable();
            $table->unique(['id_users', 'id_books']);
            $table->foreign('id_users')->references('id_users')->on('users');
            $table->foreign('id_books')->references('id_books')->on('books');
        });
    }
}
