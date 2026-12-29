<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        DB::statement("DROP VIEW IF EXISTS view_resumen_cierre");

        DB::statement("
            CREATE VIEW view_resumen_cierre AS
            
            SELECT 
            c.id AS codigo_caja,
            s.ID AS codigo_sucursal,
            s.Sucursal AS nombre_sucursal,
            c.fecha_apertura AS fecha_apertura, 
            c.fecha_cierre AS fecha_cierre,
            concat(u.name) AS usuario_apertura,
            concat(uc.name) AS usuario_cierre, c.estado AS estado,

            ifnull(sum(case 
                        when d.tipo_movimiento = 'INGRESO' and d.forma_pago = 'EFECTIVO' 
                        then d.monto_sistema else 0 end),0) AS total_efectivo, 
            ifnull(sum(case 
                        when d.tipo_movimiento = 'INGRESO' and d.forma_pago = 'TARJETA' 
                        then d.monto_sistema else 0 end),0) AS total_tarjeta, 
            ifnull(sum(case 
                        when d.tipo_movimiento = 'INGRESO' and d.forma_pago = 'TRANSFERENCIA' 
                        then d.monto_sistema else 0 end),0) AS total_transferencia,
            ifnull(sum(case 
                        when d.tipo_movimiento = 'EGRESO' 
                        then d.monto_sistema else 0 end),0) AS total_egresos,
           -- TOTAL INGRESOS (TODO)
            ifnull(sum(case 
                when d.tipo_movimiento = 'INGRESO'
                then d.monto_sistema else 0 end),0) AS total_ingresos,

            -- TOTAL FISICO (SOLO EFECTIVO - EGRESOS)
            ifnull(sum(case 
                when d.tipo_movimiento = 'INGRESO' AND d.forma_pago = 'EFECTIVO'
                then d.monto_sistema else 0 end),0)
            -
            ifnull(sum(case 
                when d.tipo_movimiento = 'EGRESO'
                then d.monto_sistema else 0 end),0) AS total_fisico,
            
            FROM ((((caja_cabeceras c 
            left join caja_detalles d on(c.id = d.caja_id)) 
            left join sucursal s on(c.sucursal_id = s.ID)) 
            left join users u on(c.usuario_apertura = u.ID)) 
            left join users uc on(c.usuario_cierre = uc.ID))

            GROUP BY 
            c.id,
            s.ID,
            s.Sucursal,
            c.fecha_apertura,
            c.fecha_cierre,
            u.name,
            uc.name,
            c.estado;
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        DB::statement("DROP VIEW IF EXISTS view_resumen_cierre");
    }
};
