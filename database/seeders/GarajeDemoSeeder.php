<?php

namespace Database\Seeders;

use App\Models\Cubiculo;
use App\Models\Tarifa;
use App\Models\TipoVehiculo;
use Illuminate\Database\Seeder;

class GarajeDemoSeeder extends Seeder
{
    public function run(): void
    {
        $auto   = TipoVehiculo::firstOrCreate(['codigo' => 'AUTO'],   ['nombre' => 'Automóvil',    'activo' => true]);
        $moto   = TipoVehiculo::firstOrCreate(['codigo' => 'MOTO'],   ['nombre' => 'Motocicleta',  'activo' => true]);
        $camion = TipoVehiculo::firstOrCreate(['codigo' => 'CAMION'], ['nombre' => 'Camión',       'activo' => true]);

        for ($i = 1; $i <= 40; $i++) {
            Cubiculo::firstOrCreate(
                ['codigo' => 'A-' . str_pad($i, 2, '0', STR_PAD_LEFT)],
                ['tipo_vehiculo_id' => $auto->id, 'zona' => 'Planta Baja', 'estado' => 'libre']
            );
        }
        for ($i = 1; $i <= 8; $i++) {
            Cubiculo::firstOrCreate(
                ['codigo' => 'M-' . str_pad($i, 2, '0', STR_PAD_LEFT)],
                ['tipo_vehiculo_id' => $moto->id, 'zona' => 'Zona Motos', 'estado' => 'libre']
            );
        }
        for ($i = 1; $i <= 2; $i++) {
            Cubiculo::firstOrCreate(
                ['codigo' => 'C-' . str_pad($i, 2, '0', STR_PAD_LEFT)],
                ['tipo_vehiculo_id' => $camion->id, 'zona' => 'Zona Pesada', 'estado' => 'libre']
            );
        }

        Tarifa::firstOrCreate(['nombre' => 'Auto Diurna'], [
            'tipo_vehiculo_id' => $auto->id, 'valor_hora' => 1.50,
            'minutos_tolerancia' => 10, 'fraccion_minima_horas' => 1,
            'hora_inicio' => null, 'hora_fin' => null, 'prioridad' => 0, 'activa' => true,
        ]);
        Tarifa::firstOrCreate(['nombre' => 'Auto Nocturna'], [
            'tipo_vehiculo_id' => $auto->id, 'valor_hora' => 2.00,
            'minutos_tolerancia' => 5, 'fraccion_minima_horas' => 1,
            'hora_inicio' => '22:00:00', 'hora_fin' => '06:00:00', 'prioridad' => 10, 'activa' => true,
        ]);
        Tarifa::firstOrCreate(['nombre' => 'Moto Diurna'], [
            'tipo_vehiculo_id' => $moto->id, 'valor_hora' => 0.75,
            'minutos_tolerancia' => 10, 'fraccion_minima_horas' => 1,
            'hora_inicio' => null, 'hora_fin' => null, 'prioridad' => 0, 'activa' => true,
        ]);
        Tarifa::firstOrCreate(['nombre' => 'Camión Diurna'], [
            'tipo_vehiculo_id' => $camion->id, 'valor_hora' => 3.00,
            'minutos_tolerancia' => 15, 'fraccion_minima_horas' => 1,
            'hora_inicio' => null, 'hora_fin' => null, 'prioridad' => 0, 'activa' => true,
        ]);

        $this->command->info('Garaje demo creado: 3 tipos, 50 cubículos, 4 tarifas.');
    }
}