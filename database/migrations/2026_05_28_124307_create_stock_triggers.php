<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {

        DB::unprepared("

            CREATE OR REPLACE FUNCTION decrease_stock_function()

            RETURNS TRIGGER AS \$\$

            BEGIN

                UPDATE products

                SET stock = stock - NEW.quantity

                WHERE id = NEW.product_id;

                RETURN NEW;

            END;

            \$\$ LANGUAGE plpgsql;

        ");


        DB::unprepared("

            CREATE TRIGGER decrease_stock_trigger

            AFTER INSERT ON order_items

            FOR EACH ROW

            EXECUTE FUNCTION decrease_stock_function();

        ");


        DB::unprepared("

            CREATE OR REPLACE FUNCTION restore_stock_function()

            RETURNS TRIGGER AS \$\$

            BEGIN

                IF NEW.status = 'cancelled'
                AND OLD.status != 'cancelled' THEN

                    UPDATE products p

                    SET stock = p.stock + oi.quantity

                    FROM order_items oi

                    WHERE oi.product_id = p.id
                    AND oi.order_id = NEW.id;

                END IF;

                RETURN NEW;

            END;

            \$\$ LANGUAGE plpgsql;

        ");



        DB::unprepared("

            CREATE TRIGGER restore_stock_trigger

            AFTER UPDATE ON orders

            FOR EACH ROW

            EXECUTE FUNCTION restore_stock_function();

        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

        DB::unprepared("

            DROP TRIGGER IF EXISTS decrease_stock_trigger
            ON order_items;

        ");




        DB::unprepared("

            DROP FUNCTION IF EXISTS decrease_stock_function;

        ");




        DB::unprepared("

            DROP TRIGGER IF EXISTS restore_stock_trigger
            ON orders;

        ");




        DB::unprepared("

            DROP FUNCTION IF EXISTS restore_stock_function;

        ");
    }
};