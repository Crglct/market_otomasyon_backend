<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {

        DB::unprepared("

            CREATE OR REPLACE FUNCTION generate_order_number()

            RETURNS TRIGGER AS \$\$

            BEGIN

                NEW.order_number :=

                    'ORD-' ||

                    TO_CHAR(NOW(), 'YYYY') ||

                    '-' ||

                    LPAD(nextval('orders_id_seq')::TEXT, 5, '0');

                RETURN NEW;

            END;

            \$\$ LANGUAGE plpgsql;

        ");




        DB::unprepared("

            CREATE TRIGGER order_number_trigger

            BEFORE INSERT ON orders

            FOR EACH ROW

            EXECUTE FUNCTION generate_order_number();

        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

        DB::unprepared("

            DROP TRIGGER IF EXISTS
            order_number_trigger
            ON orders;

        ");




        DB::unprepared("

            DROP FUNCTION IF EXISTS
            generate_order_number;

        ");
    }
};