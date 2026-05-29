<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::unprepared("

            CREATE VIEW order_summary_view AS

            SELECT

                orders.id,
                orders.order_number,
                users.email AS user_email,
                orders.total_price,
                orders.status,
                orders.payment_status,
                orders.created_at

            FROM orders

            JOIN users
            ON users.id = orders.user_id

        ");
    }

    public function down(): void
    {
        DB::unprepared("

            DROP VIEW IF EXISTS order_summary_view

        ");
    }
};