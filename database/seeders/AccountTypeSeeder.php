<?php

namespace Database\Seeders;

use App\Models\AccountType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AccountTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $types = [

            [
                'code'   => 'ACT',
                'name'   => 'Activo',
                'nature' => 'D',
                'order'  => 1,
            ],

            [
                'code'   => 'PAS',
                'name'   => 'Pasivo',
                'nature' => 'H',
                'order'  => 2,
            ],

            [
                'code'   => 'PAT',
                'name'   => 'Patrimonio',
                'nature' => 'H',
                'order'  => 3,
            ],

            [
                'code'   => 'ING',
                'name'   => 'Ingreso',
                'nature' => 'H',
                'order'  => 4,
            ],

            [
                'code'   => 'COS',
                'name'   => 'Costo',
                'nature' => 'D',
                'order'  => 5,
            ],

            [
                'code'   => 'GAS',
                'name'   => 'Gasto',
                'nature' => 'D',
                'order'  => 6,
            ],

            [
                'code'   => 'ORD',
                'name'   => 'Orden',
                'nature' => 'D',
                'order'  => 7,
            ],

        ];

        foreach ($types as $type) {

            AccountType::updateOrCreate(

                ['code' => $type['code']],

                $type

            );

        }
    }
}