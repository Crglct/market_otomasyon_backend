<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {

        DB::unprepared("

            CREATE INDEX products_slug_index

            ON products(slug);

        ");




        DB::unprepared("

            CREATE INDEX orders_order_number_index

            ON orders(order_number);

        ");
    }

    public function down(): void
    {

        DB::unprepared("

            DROP INDEX IF EXISTS
            products_slug_index;

        ");




        DB::unprepared("

            DROP INDEX IF EXISTS
            orders_order_number_index;

        ");
    }
};