<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\AccountType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tipos = AccountType::pluck('id', 'code');

        $plan = [

            [
                'code' => '1',
                'name' => 'ACTIVO',
                'type' => 'ACT',
                'children' => [

                    [
                        'code' => '1.01',
                        'name' => 'Activo Corriente',
                        'children' => [

                            ['code'=>'1.01.01','name'=>'Caja','allows_entries'=>true],
                            ['code'=>'1.01.02','name'=>'Bancos','allows_entries'=>true],
                            ['code'=>'1.01.03','name'=>'Clientes','allows_entries'=>true],
                            ['code'=>'1.01.04','name'=>'Inventarios','allows_entries'=>true],
                            ['code'=>'1.01.05','name'=>'IVA Crédito Tributario','allows_entries'=>true],

                        ]
                    ],

                    [
                        'code'=>'1.02',
                        'name'=>'Activo No Corriente',
                        'children'=>[

                            [
                                'code'=>'1.02.01',
                                'name'=>'Propiedad Planta y Equipo',
                                'allows_entries'=>true
                            ]

                        ]
                    ]

                ]
            ],

            [
                'code'=>'2',
                'name'=>'PASIVO',
                'type'=>'PAS',
                'children'=>[

                    [
                        'code'=>'2.01',
                        'name'=>'Pasivo Corriente',
                        'children'=>[

                            [
                                'code'=>'2.01.01',
                                'name'=>'Proveedores',
                                'allows_entries'=>true
                            ],

                            [
                                'code'=>'2.01.02',
                                'name'=>'IVA por Pagar',
                                'allows_entries'=>true
                            ]

                        ]
                    ]

                ]
            ],

            [
                'code'=>'3',
                'name'=>'PATRIMONIO',
                'type'=>'PAT',
                'children'=>[

                    [
                        'code'=>'3.01',
                        'name'=>'Capital',
                        'allows_entries'=>true
                    ]

                ]
            ],

            [
                'code'=>'4',
                'name'=>'INGRESOS',
                'type'=>'ING',
                'children'=>[

                    [
                        'code'=>'4.01',
                        'name'=>'Ventas',
                        'allows_entries'=>true
                    ],

                    [
                        'code'=>'4.02',
                        'name'=>'Otros Ingresos',
                        'allows_entries'=>true
                    ]

                ]
            ],

            [
                'code'=>'5',
                'name'=>'GASTOS',
                'type'=>'GAS',
                'children'=>[

                    [
                        'code'=>'5.01',
                        'name'=>'Costo de Ventas',
                        'allows_entries'=>true
                    ],

                    [
                        'code'=>'5.02',
                        'name'=>'Gastos Administrativos',
                        'allows_entries'=>true
                    ],

                    [
                        'code'=>'5.03',
                        'name'=>'Gastos de Ventas',
                        'allows_entries'=>true
                    ]

                ]
            ]

        ];

        foreach ($plan as $cuenta) {
            $this->crearCuenta($cuenta, null, 1, $tipos);
        }
    }

    /**
     * Crear cuentas recursivamente.
     */
    private function crearCuenta(array $data, ?int $parentId, int $level, $tipos): void
    {
        $account = Account::create([

            'parent_id' => $parentId,

            'account_type_id' => $tipos[$data['type']],

            'code' => $data['code'],

            'name' => $data['name'],

            'description' => null,

            'level' => $level,

            'allows_entries' => $data['allows_entries'] ?? false,

            'requires_cost_center' => false,

            'is_system' => true,

            'status' => true,

        ]);

        foreach ($data['children'] ?? [] as $child) {

            if (!isset($child['type'])) {
                $child['type'] = $data['type'];
            }

            $this->crearCuenta(
                $child,
                $account->id,
                $level + 1,
                $tipos
            );
        }
    }
}