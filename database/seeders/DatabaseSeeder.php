<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Perfis e permissões primeiro, para poderem ser atribuídos aos utilizadores.
        $this->call(RolesAndPermissionsSeeder::class);

        $this->call([
            CountrySeeder::class,
        ]);

        DB::transaction(function () {
            $now = now();

            /*
            |--------------------------------------------------------------------------
            | Helper para criar ou atualizar registos
            |--------------------------------------------------------------------------
            */

            $upsert = function (string $table, array $keys, array $values) use ($now) {
                DB::table($table)->updateOrInsert(
                    $keys,
                    array_merge($values, [
                        'updated_at' => $now,
                    ])
                );

                return DB::table($table)->where($keys)->first();
            };

            /*
            |--------------------------------------------------------------------------
            | País
            |--------------------------------------------------------------------------
            */

            $angola = $upsert('countries', [
                'iso2' => 'AO',
            ], [
                'name' => 'Angola',
                'iso3' => 'AGO',
                'phone_code' => '+244',
                'currency_code' => 'AOA',
                'currency_name' => 'Kwanza angolano',
                'currency_symbol' => 'Kz',
                'currency_decimal_places' => 2,
                'is_active' => true,
                'created_at' => $now,
            ]);

            /*
            |--------------------------------------------------------------------------
            | Utilizadores
            |--------------------------------------------------------------------------
            | Palavra-passe inicial: password
            | Altera estas credenciais antes de disponibilizar o sistema.
            |--------------------------------------------------------------------------
            */

            $users = [
                [
                    'name' => 'Administrador Codorna',
                    'email' => 'admin@codorna.ao',
                    'password' => env('CODORNA_ADMIN_PASSWORD', 'password'),
                ],
                [
                    'name' => 'João Manuel',
                    'email' => 'joao@codorna.ao',
                    'password' => env('CODORNA_MANAGER_PASSWORD', 'password'),
                ],
                [
                    'name' => 'Maria António',
                    'email' => 'maria@codorna.ao',
                    'password' => env('CODORNA_MANAGER_PASSWORD', 'password'),
                ],
            ];

            $createdUsers = [];

            foreach ($users as $data) {
                DB::table('users')->updateOrInsert(
                    ['email' => $data['email']],
                    [
                        'name' => $data['name'],
                        'password' => Hash::make($data['password']),
                        'email_verified_at' => $now,
                        'updated_at' => $now,
                        'created_at' => $now,
                    ]
                );

                $createdUsers[$data['email']] = DB::table('users')
                    ->where('email', $data['email'])
                    ->first();
            }

            $admin = $createdUsers['admin@codorna.ao'];
            $managerOne = $createdUsers['joao@codorna.ao'];
            $managerTwo = $createdUsers['maria@codorna.ao'];

            /*
            |--------------------------------------------------------------------------
            | Perfis dos utilizadores (Spatie Permission)
            |--------------------------------------------------------------------------
            | syncRoles garante que re-executar o seeder não duplica perfis.
            | Requer o trait HasRoles no model App\Models\User.
            |--------------------------------------------------------------------------
            */

            $roleByEmail = [
                'admin@codorna.ao' => 'admin',
                'joao@codorna.ao'  => 'gestor',
                'maria@codorna.ao' => 'gestor',
            ];

            foreach ($roleByEmail as $email => $roleName) {
                User::findOrFail($createdUsers[$email]->id)->syncRoles($roleName);
            }

            /*
            |--------------------------------------------------------------------------
            | Tipos de aves
            |--------------------------------------------------------------------------
            | Catálogo global partilhado pelas explorações.
            |--------------------------------------------------------------------------
            */

            $birdTypesData = [
                [
                    'name' => 'Codorna',
                    'scientific_name' => 'Coturnix japonica',
                    'description' => 'Ave criada principalmente para produção de ovos e carne.',
                ],
                [
                    'name' => 'Galinha poedeira',
                    'scientific_name' => 'Gallus gallus domesticus',
                    'description' => 'Ave destinada à produção comercial de ovos.',
                ],
                [
                    'name' => 'Frango de corte',
                    'scientific_name' => 'Gallus gallus domesticus',
                    'description' => 'Ave criada para produção de carne.',
                ],
                [
                    'name' => 'Pato',
                    'scientific_name' => 'Anas platyrhynchos domesticus',
                    'description' => 'Ave criada para produção de carne e ovos.',
                ],
                [
                    'name' => 'Peru',
                    'scientific_name' => 'Meleagris gallopavo',
                    'description' => 'Ave criada principalmente para produção de carne.',
                ],
                [
                    'name' => 'Ganso',
                    'scientific_name' => 'Anser anser domesticus',
                    'description' => 'Ave doméstica criada para carne e reprodução.',
                ],
            ];

            $birdTypes = [];

            foreach ($birdTypesData as $data) {
                $bird = $upsert('bird_types', [
                    'name' => $data['name'],
                ], [
                    'scientific_name' => $data['scientific_name'],
                    'description' => $data['description'],
                    'is_active' => true,
                    'created_at' => $now,
                ]);

                $birdTypes[$data['name']] = $bird;
            }

            /*
            |--------------------------------------------------------------------------
            | Tipos de ração
            |--------------------------------------------------------------------------
            */

            $feedTypesData = [
                'Ração inicial',
                'Ração crescimento',
                'Ração engorda',
                'Ração postura',
                'Ração reprodução',
            ];

            $feedTypes = [];

            foreach ($feedTypesData as $name) {
                $feedType = $upsert('feed_types', [
                    'name' => $name,
                ], [
                    'description' => $name . ' para aves.',
                    'is_active' => true,
                    'created_at' => $now,
                ]);

                $feedTypes[$name] = $feedType;
            }

            /*
            |--------------------------------------------------------------------------
            | Vacinas
            |--------------------------------------------------------------------------
            */

            $vaccinesData = [
                [
                    'name' => 'Vacina Newcastle',
                    'manufacturer' => 'Laboratório Avícola',
                    'disease_prevented' => 'Doença de Newcastle',
                    'administration_method' => 'Água de bebida',
                    'recommended_dosage' => 'Conforme indicação do fabricante e orientação veterinária.',
                ],
                [
                    'name' => 'Vacina Gumboro',
                    'manufacturer' => 'Laboratório Avícola',
                    'disease_prevented' => 'Doença de Gumboro',
                    'administration_method' => 'Água de bebida',
                    'recommended_dosage' => 'Conforme indicação do fabricante e orientação veterinária.',
                ],
                [
                    'name' => 'Vacina Bronquite Infecciosa',
                    'manufacturer' => 'Laboratório Avícola',
                    'disease_prevented' => 'Bronquite infecciosa',
                    'administration_method' => 'Spray ou água de bebida',
                    'recommended_dosage' => 'Conforme indicação do fabricante e orientação veterinária.',
                ],
            ];

            $vaccines = [];

            foreach ($vaccinesData as $data) {
                $vaccine = $upsert('vaccines', [
                    'name' => $data['name'],
                ], array_merge($data, [
                    'description' => 'Vacina de demonstração. A aplicação deve seguir orientação veterinária.',
                    'is_active' => true,
                    'created_at' => $now,
                ]));

                $vaccines[$data['name']] = $vaccine;
            }

            /*
            |--------------------------------------------------------------------------
            | Explorações
            |--------------------------------------------------------------------------
            */

            $farmsData = [
                [
                    'name' => 'Quinta Avícola João',
                    'type' => 'individual',
                    'email' => 'quinta.joao@codorna.ao',
                    'phone' => '+244923000001',
                    'tax_number' => '500000001',
                    'address' => 'Lobito, Benguela, Angola',
                    'description' => 'Exploração avícola de demonstração do gestor João.',
                    'manager' => $managerOne,
                    'flocks' => [
                        ['bird' => 'Codorna', 'quantity' => 1200, 'purpose' => 'eggs', 'sex' => 'mixed'],
                        ['bird' => 'Galinha poedeira', 'quantity' => 800, 'purpose' => 'eggs', 'sex' => 'female'],
                        ['bird' => 'Frango de corte', 'quantity' => 1500, 'purpose' => 'meat', 'sex' => 'mixed'],
                        ['bird' => 'Pato', 'quantity' => 200, 'purpose' => 'meat', 'sex' => 'mixed'],
                        ['bird' => 'Peru', 'quantity' => 100, 'purpose' => 'breeding', 'sex' => 'mixed'],
                    ],
                ],
                [
                    'name' => 'Agropecuária Maria',
                    'type' => 'organization',
                    'email' => 'agro.maria@codorna.ao',
                    'phone' => '+244923000002',
                    'tax_number' => '500000002',
                    'address' => 'Catumbela, Benguela, Angola',
                    'description' => 'Exploração avícola de demonstração da gestora Maria.',
                    'manager' => $managerTwo,
                    'flocks' => [
                        ['bird' => 'Codorna', 'quantity' => 2000, 'purpose' => 'eggs', 'sex' => 'mixed'],
                        ['bird' => 'Galinha poedeira', 'quantity' => 1200, 'purpose' => 'eggs', 'sex' => 'female'],
                        ['bird' => 'Frango de corte', 'quantity' => 2500, 'purpose' => 'meat', 'sex' => 'mixed'],
                        ['bird' => 'Pato', 'quantity' => 350, 'purpose' => 'meat', 'sex' => 'mixed'],
                        ['bird' => 'Ganso', 'quantity' => 120, 'purpose' => 'breeding', 'sex' => 'mixed'],
                    ],
                ],
            ];

            foreach ($farmsData as $farmIndex => $farmData) {
                $manager = $farmData['manager'];

                $farm = $upsert('farms', [
                    'name' => $farmData['name'],
                ], [
                    'country_id' => $angola->id,
                    'owner_id' => $manager->id,
                    'type' => $farmData['type'],
                    'email' => $farmData['email'],
                    'phone' => $farmData['phone'],
                    'tax_number' => $farmData['tax_number'],
                    'address' => $farmData['address'],
                    'description' => $farmData['description'],
                    'status' => 'active',
                    'created_at' => $now,
                ]);

                /*
                |--------------------------------------------------------------------------
                | Associar gestor à exploração
                |--------------------------------------------------------------------------
                */

                $upsert('farm_users', [
                    'farm_id' => $farm->id,
                    'user_id' => $manager->id,
                ], [
                    'role' => 'manager',
                    'is_active' => true,
                    'created_at' => $now,
                ]);

                /*
                |--------------------------------------------------------------------------
                | Catálogo de rações por exploração
                |--------------------------------------------------------------------------
                */

                $farmFeeds = [];

                foreach (
                    [
                        ['name' => 'Ração inicial', 'protein' => 22, 'price' => 850],
                        ['name' => 'Ração crescimento', 'protein' => 20, 'price' => 780],
                        ['name' => 'Ração engorda', 'protein' => 18, 'price' => 750],
                        ['name' => 'Ração postura', 'protein' => 17, 'price' => 820],
                        ['name' => 'Ração reprodução', 'protein' => 19, 'price' => 900],
                    ] as $feedData
                ) {
                    $feedType = $feedTypes[$feedData['name']];

                    $feed = $upsert('feeds', [
                        'farm_id' => $farm->id,
                        'name' => $feedData['name'],
                    ], [
                        'feed_type_id' => $feedType->id,
                        'manufacturer' => 'Fornecedor Avícola Angola',
                        'protein_percentage' => $feedData['protein'],
                        'unit_price_per_kg' => $feedData['price'],
                        'composition' => 'Mistura de cereais, proteínas, vitaminas e minerais.',
                        'description' => 'Ração de demonstração.',
                        'is_active' => true,
                        'created_by' => $manager->id,
                        'created_at' => $now,
                    ]);

                    $farmFeeds[$feedData['name']] = $feed;

                    $upsert('feed_stocks', [
                        'farm_id' => $farm->id,
                        'feed_id' => $feed->id,
                    ], [
                        'quantity_kg' => 500 + ($farmIndex * 100),
                        'minimum_quantity_kg' => 100,
                        'created_at' => $now,
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | Lotes de aves e dados operacionais
                |--------------------------------------------------------------------------
                */

                $farmFlocks = [];

                foreach ($farmData['flocks'] as $flockIndex => $flockData) {
                    $birdType = $birdTypes[$flockData['bird']];

                    $code = 'F' . ($farmIndex + 1) . '-' . str_pad(
                        (string) ($flockIndex + 1),
                        3,
                        '0',
                        STR_PAD_LEFT
                    );

                    $flock = $upsert('flocks', [
                        'farm_id' => $farm->id,
                        'code' => $code,
                    ], [
                        'bird_type_id' => $birdType->id,
                        'name' => $flockData['bird'] . ' - Lote ' . ($flockIndex + 1),
                        'production_purpose' => $flockData['purpose'],
                        'sex' => $flockData['sex'],
                        'arrival_date' => now()->subDays(45)->toDateString(),
                        'birth_date' => now()->subDays(75)->toDateString(),
                        'initial_quantity' => $flockData['quantity'],
                        'current_quantity' => $flockData['quantity'],
                        'unit_purchase_price' => 150,
                        'expected_sale_date' => now()->addDays(60)->toDateString(),
                        'status' => 'active',
                        'notes' => 'Lote inicial criado pelo seeder.',
                        'created_by' => $manager->id,
                        'created_at' => $now,
                    ]);

                    $farmFlocks[] = $flock;

                    /*
                    | Movimento inicial
                    */

                    $upsert('flock_movements', [
                        'farm_id' => $farm->id,
                        'flock_id' => $flock->id,
                        'movement_type' => 'entry',
                        'reason' => 'Entrada inicial do lote',
                    ], [
                        'quantity' => $flockData['quantity'],
                        'movement_at' => now()->subDays(45),
                        'notes' => 'Registo inicial de entrada das aves.',
                        'created_by' => $manager->id,
                        'created_at' => $now,
                    ]);

                    /*
                    | Registo diário
                    */

                    $upsert('flock_daily_records', [
                        'flock_id' => $flock->id,
                        'record_date' => today()->toDateString(),
                    ], [
                        'farm_id' => $farm->id,
                        'quantity_alive' => $flockData['quantity'],
                        'water_consumed_liters' => max(10, $flockData['quantity'] * 0.025),
                        'average_weight_kg' => 0.35,
                        'temperature_celsius' => 27.5,
                        'notes' => 'Registo diário de demonstração.',
                        'created_by' => $manager->id,
                        'created_at' => $now,
                    ]);

                    /*
                    | Escolher ração de acordo com a finalidade
                    */

                    $feedName = match ($flockData['purpose']) {
                        'eggs' => 'Ração postura',
                        'meat' => 'Ração engorda',
                        'breeding' => 'Ração reprodução',
                        default => 'Ração crescimento',
                    };

                    $feed = $farmFeeds[$feedName];

                    /*
                    | Horário de alimentação
                    */

                    $feedingSchedule = $upsert('feeding_schedules', [
                        'farm_id' => $farm->id,
                        'flock_id' => $flock->id,
                        'feed_id' => $feed->id,
                        'feeding_time' => '08:00:00',
                    ], [
                        'name' => 'Alimentação da manhã',
                        'planned_quantity_kg' => max(1, $flockData['quantity'] * 0.025),
                        'frequency' => 'daily',
                        'days_of_week' => null,
                        'starts_on' => today()->toDateString(),
                        'ends_on' => null,
                        'is_active' => true,
                        'created_by' => $manager->id,
                        'created_at' => $now,
                    ]);

                    /*
                    | Registo de refeição
                    */

                    $feedingQuantity = max(1, $flockData['quantity'] * 0.025);

                    $upsert('feeding_records', [
                        'farm_id' => $farm->id,
                        'flock_id' => $flock->id,
                        'feeding_schedule_id' => $feedingSchedule->id,
                        'fed_at' => today()->setTime(8, 0),
                    ], [
                        'feed_id' => $feed->id,
                        'quantity_kg' => $feedingQuantity,
                        'notes' => 'Refeição de demonstração.',
                        'created_by' => $manager->id,
                        'created_at' => $now,
                    ]);

                    /*
                    | Tarefa de recolha de ovos
                    */

                    if ($flockData['purpose'] === 'eggs') {
                        $upsert('farm_schedules', [
                            'farm_id' => $farm->id,
                            'title' => 'Recolha de ovos - ' . $flock->name,
                            'starts_at' => today()->setTime(16, 0),
                        ], [
                            'category' => 'egg_collection',
                            'description' => 'Recolher e registar os ovos produzidos.',
                            'ends_at' => today()->setTime(17, 0),
                            'status' => 'pending',
                            'assigned_to' => $manager->id,
                            'created_by' => $manager->id,
                            'created_at' => $now,
                        ]);

                        /*
                        | Produção de ovos
                        */

                        $eggsCollected = max(20, (int) ($flockData['quantity'] * 0.55));

                        $upsert('egg_production_records', [
                            'flock_id' => $flock->id,
                            'production_date' => today()->toDateString(),
                        ], [
                            'farm_id' => $farm->id,
                            'eggs_collected' => $eggsCollected,
                            'broken_eggs' => 5,
                            'rejected_eggs' => 3,
                            'notes' => 'Produção diária de demonstração.',
                            'created_by' => $manager->id,
                            'created_at' => $now,
                        ]);
                    }

                    /*
                    | Horário de vacinação
                    */

                    $vaccine = $vaccines['Vacina Newcastle'];

                    $vaccinationSchedule = $upsert('vaccination_schedules', [
                        'farm_id' => $farm->id,
                        'flock_id' => $flock->id,
                        'vaccine_id' => $vaccine->id,
                        'scheduled_date' => now()->addDays(7)->toDateString(),
                    ], [
                        'planned_quantity' => $flockData['quantity'],
                        'planned_dosage' => 'Conforme orientação veterinária.',
                        'status' => 'pending',
                        'notes' => 'Vacinação programada para demonstração.',
                        'created_by' => $manager->id,
                        'created_at' => $now,
                    ]);

                    /*
                    | Registo de vacinação anterior
                    */

                    $upsert('vaccination_records', [
                        'farm_id' => $farm->id,
                        'flock_id' => $flock->id,
                        'vaccine_id' => $vaccine->id,
                        'administered_at' => now()->subDays(20),
                    ], [
                        'vaccination_schedule_id' => null,
                        'quantity_vaccinated' => $flockData['quantity'],
                        'dosage' => 'Conforme orientação veterinária.',
                        'next_vaccination_date' => now()->addDays(7)->toDateString(),
                        'administered_by' => 'Técnico veterinário',
                        'notes' => 'Registo de vacinação de demonstração.',
                        'created_by' => $manager->id,
                        'created_at' => $now,
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | Venda de ovos e movimento financeiro
                |--------------------------------------------------------------------------
                */

                $sale = $upsert('egg_sales', [
                    'farm_id' => $farm->id,
                    'sale_number' => 'OVO-' . ($farmIndex + 1) . '-0001',
                ], [
                    'customer_name' => 'Cliente de demonstração',
                    'sale_date' => now()->subDay(),
                    'quantity_sold' => 200,
                    'unit_price' => 100,
                    'discount' => 0,
                    'total_amount' => 20000,
                    'payment_status' => 'paid',
                    'notes' => 'Venda de demonstração.',
                    'created_by' => $manager->id,
                    'created_at' => $now,
                ]);

                $upsert('farm_transactions', [
                    'farm_id' => $farm->id,
                    'egg_sale_id' => $sale->id,
                    'type' => 'income',
                    'category' => 'Venda de ovos',
                ], [
                    'description' => 'Recebimento da venda ' . $sale->sale_number,
                    'amount' => 20000,
                    'transaction_at' => now()->subDay(),
                    'payment_method' => 'cash',
                    'status' => 'paid',
                    'notes' => 'Recebimento de demonstração.',
                    'created_by' => $manager->id,
                    'created_at' => $now,
                ]);

                $upsert('farm_transactions', [
                    'farm_id' => $farm->id,
                    'egg_sale_id' => null,
                    'type' => 'expense',
                    'category' => 'Compra de ração',
                ], [
                    'description' => 'Compra de ração para a exploração.',
                    'amount' => 15000,
                    'transaction_at' => now()->subDays(2),
                    'payment_method' => 'cash',
                    'status' => 'paid',
                    'notes' => 'Despesa de demonstração.',
                    'created_by' => $manager->id,
                    'created_at' => $now,
                ]);

                /*
                |--------------------------------------------------------------------------
                | Câmaras
                |--------------------------------------------------------------------------
                */

                $camera = $upsert('farm_cameras', [
                    'farm_id' => $farm->id,
                    'name' => 'Câmara principal',
                ], [
                    'location' => 'Capoeira principal',
                    'connection_reference' => null,
                    'connection_type' => 'rtsp',
                    'status' => 'active',
                    'notes' => 'Câmara de demonstração. Configurar ligação real posteriormente.',
                    'created_at' => $now,
                ]);

                /*
                |--------------------------------------------------------------------------
                | Regras de inteligência artificial
                |--------------------------------------------------------------------------
                */

                $detectionTypes = [
                    'fighting' => 'Deteção de brigas',
                    'abnormal_behavior' => 'Comportamento anormal',
                    'suspected_illness' => 'Suspeita de doença',
                    'dirtiness' => 'Deteção de sujidade',
                    'intrusion' => 'Deteção de intrusos',
                    'possible_mortality' => 'Possível mortalidade',
                    'overcrowding' => 'Deteção de excesso de aves',
                ];

                foreach ($detectionTypes as $type => $name) {
                    $upsert('ai_detection_rules', [
                        'farm_id' => $farm->id,
                        'detection_type' => $type,
                    ], [
                        'name' => $name,
                        'is_enabled' => true,
                        'confidence_threshold' => 75,
                        'cooldown_minutes' => 10,
                        'configuration' => null,
                        'created_at' => $now,
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | Configuração de notificações
                |--------------------------------------------------------------------------
                */

                $upsert('notification_settings', [
                    'farm_id' => $farm->id,
                    'user_id' => $manager->id,
                ], [
                    'sms_enabled' => false,
                    'email_enabled' => true,
                    'whatsapp_enabled' => false,
                    'phone_number' => $farmData['phone'],
                    'email_address' => $manager->email,
                    'enabled_events' => json_encode([
                        'fighting',
                        'abnormal_behavior',
                        'suspected_illness',
                        'dirtiness',
                        'intrusion',
                        'possible_mortality',
                        'overcrowding',
                    ]),
                    'created_at' => $now,
                ]);
            }
        });
    }
}
