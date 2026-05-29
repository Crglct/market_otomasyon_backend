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

            CREATE OR REPLACE PROCEDURE complete_order(
                order_id INT
            )

            LANGUAGE plpgsql

            AS \$\$

            BEGIN

                UPDATE orders

                SET status = 'completed'

                WHERE id = order_id;

            END;

            \$\$;

        ");




        DB::unprepared("

            CREATE OR REPLACE PROCEDURE approve_order(
                order_id INT
            )

            LANGUAGE plpgsql

            AS \$\$

            BEGIN

                UPDATE orders

                SET status = 'approved'

                WHERE id = order_id;

            END;

            \$\$;

        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

        DB::unprepared("

            DROP PROCEDURE IF EXISTS
            complete_order;

        ");




        DB::unprepared("

            DROP PROCEDURE IF EXISTS
            approve_order;

        ");
    }
};