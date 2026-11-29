<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\AccountTransaction;
use App\Models\Driver;
use App\Models\DriverPayment;
use App\Models\FinanceEntry;
use App\Models\FuelEntry;
use App\Models\MaintenanceRecord;
use App\Models\User;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Demo verisi — tüm firma ve kişi adları kurgusaldır.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(3310);

        User::create([
            'name' => 'Demo Kullanıcı',
            'email' => 'demo@nakliye.test',
            'password' => bcrypt('demo1234'),
        ]);

        $vehicles = collect([
            ['33 ANK 412', 'Mercedes-Benz Actros 1845', 'cekici', 2019],
            ['33 BRT 087', 'Ford F-MAX 500', 'cekici', 2021],
            ['33 DMR 261', 'Renault Trucks T 480', 'cekici', 2018],
            ['33 KZL 930', 'Volvo FH 460', 'cekici', 2020],
            ['33 TSU 154', 'MAN TGS 18.420', 'kamyon', 2017],
        ])->map(fn ($v) => Vehicle::create([
            'plate' => $v[0], 'brand_model' => $v[1], 'type' => $v[2], 'model_year' => $v[3], 'is_active' => true,
        ]));

        $driverData = [
            ['Mehmet Yalçınkaya', 0, 52000], ['Ali Rıza Demirtaş', 1, 50000], ['Serkan Öztürkmen', 2, 50000],
            ['Hüseyin Kocabaş', 3, 51000], ['Emre Tanrıverdi', 4, 47000], ['Yusuf Karakuş', null, 45000],
        ];
        $drivers = collect($driverData)->map(fn ($d, $i) => Driver::create([
            'name' => $d[0],
            'phone' => '05'.mt_rand(30, 55).' '.mt_rand(100, 999).' '.mt_rand(10, 99).' '.mt_rand(10, 99),
            'vehicle_id' => $d[1] !== null ? $vehicles[$d[1]]->id : null,
            'base_salary' => $d[2],
            'started_at' => Carbon::create(2021 + $i % 4, mt_rand(1, 12), mt_rand(1, 28)),
            'is_active' => true,
        ]));

        $customers = collect([
            ['Akdeniz Konteyner Lojistik', 'Mersin', 'Burak Şen'],
            ['Liman Hattı Taşımacılık', 'Mersin', 'Gülşen Aydın'],
            ['Tarsus Narenciye İhracat', 'Tarsus', 'Kemal Uçar'],
            ['Çukurova Tekstil San.', 'Adana', 'Selin Koç'],
            ['Kuzey Ege Forwarding', 'İzmir', 'Okan Bilgin'],
            ['Toros Gıda Dış Ticaret', 'Mersin', 'Derya Alp'],
            ['Seyhan Plastik A.Ş.', 'Adana', 'Murat Erdem'],
            ['Anamur Tarım Ürünleri', 'Anamur', 'Zeynep Arslan'],
        ])->map(fn ($c) => Account::create([
            'name' => $c[0], 'type' => 'musteri', 'city' => $c[1], 'contact_person' => $c[2],
            'phone' => '0324 '.mt_rand(200, 999).' '.mt_rand(10, 99).' '.mt_rand(10, 99),
        ]));
        // müşteri ağırlıkları (büyük müşteriler daha çok iş verir)
        $weights = [24, 20, 12, 10, 8, 12, 9, 5];

        $suppliers = [
            'akaryakit' => Account::create(['name' => 'Yenitaşkent Petrol (filo kartı)', 'type' => 'tedarikci', 'city' => 'Mersin', 'contact_person' => 'Filo satış']),
            'lastik' => Account::create(['name' => 'Kılıç Lastik Merkezi', 'type' => 'tedarikci', 'city' => 'Mersin', 'contact_person' => 'Ramazan Kılıç']),
            'servis' => Account::create(['name' => 'Usta Ağır Vasıta Servisi', 'type' => 'tedarikci', 'city' => 'Mersin', 'contact_person' => 'Cengiz Usta']),
            'sigorta' => Account::create(['name' => 'Güvence Sigorta Acentesi', 'type' => 'tedarikci', 'city' => 'Mersin', 'contact_person' => 'Elif Tunç']),
            'yedek' => Account::create(['name' => 'Mersin Yedek Parça Ltd.', 'type' => 'tedarikci', 'city' => 'Mersin', 'contact_person' => 'Hakan Yurt']),
        ];

        $routes = [
            ['Mersin Limanı → Adana OSB', 'Konteyner taşıma', 10500, 13500],
            ['Mersin Limanı → Tarsus OSB', 'Konteyner taşıma', 6500, 9000],
            ['Mersin Limanı → Gaziantep', 'Konteyner taşıma', 14000, 17500],
            ['Mersin Limanı → Kayseri', 'Konteyner taşıma', 22000, 28000],
            ['Liman içi aktarma', 'Liman içi taşıma', 2500, 4000],
            ['Mersin Serbest Bölge → Liman', 'Liman içi taşıma', 3000, 4500],
            ['Mersin Limanı → Osmaniye', 'Konteyner taşıma', 14000, 17500],
        ];

        $start = now()->subMonthsNoOverflow(5)->startOfMonth();
        $today = now()->startOfDay();
        $fuelPrice = 51.40;
        $km = [412300, 268900, 534100, 377800, 611200];

        $pickCustomer = function () use ($customers, $weights) {
            $r = mt_rand(1, array_sum($weights));
            foreach ($weights as $i => $w) {
                if (($r -= $w) <= 0) {
                    return $customers[$i];
                }
            }

            return $customers[0];
        };

        DB::transaction(function () use ($vehicles, $drivers, $routes, $start, $today, &$fuelPrice, &$km, $pickCustomer, $suppliers) {
            for ($day = $start->copy(); $day->lte($today); $day->addDay()) {
                if ($day->isSunday()) {
                    continue;
                }
                $fuelPrice = round(min(max($fuelPrice + (mt_rand(-30, 40) / 100), 49), 60), 2);

                foreach ($vehicles as $vi => $vehicle) {
                    // araç bazen serviste / boşta
                    if (mt_rand(1, 100) <= 18) {
                        continue;
                    }
                    $driver = $drivers->firstWhere('vehicle_id', $vehicle->id);
                    $trips = 1;
                    $dayKm = 0;
                    for ($t = 0; $t < $trips; $t++) {
                        $route = $routes[mt_rand(0, count($routes) - 1)];
                        // kısa işlerde aynı gün ikinci sefer yapılabilir
                        if ($t === 0 && $route[3] <= 9000 && mt_rand(1, 100) <= 45) {
                            $trips = 2;
                        }
                        $amount = round(mt_rand($route[2], $route[3]) / 50) * 50;
                        $customer = $pickCustomer();
                        $containerNo = ['MSCU', 'MAEU', 'CMAU', 'HLXU', 'TGHU'][mt_rand(0, 4)].mt_rand(100000, 999999);
                        $desc = $route[0].' · '.$containerNo;

                        FinanceEntry::create([
                            'date' => $day, 'kind' => 'gelir', 'category' => $route[1], 'vehicle_id' => $vehicle->id,
                            'account_id' => $customer->id, 'amount' => $amount, 'description' => $desc,
                        ]);
                        AccountTransaction::create([
                            'account_id' => $customer->id, 'date' => $day, 'type' => 'hizmet', 'amount' => $amount, 'description' => $desc,
                        ]);

                        if (mt_rand(1, 100) <= 10) {
                            $wait = mt_rand(3, 8) * 500;
                            FinanceEntry::create([
                                'date' => $day, 'kind' => 'gelir', 'category' => 'Bekleme ücreti', 'vehicle_id' => $vehicle->id,
                                'account_id' => $customer->id, 'amount' => $wait, 'description' => 'Gümrük bekleme · '.$containerNo,
                            ]);
                            AccountTransaction::create([
                                'account_id' => $customer->id, 'date' => $day, 'type' => 'hizmet', 'amount' => $wait, 'description' => 'Bekleme ücreti · '.$containerNo,
                            ]);
                        }

                        $dayKm += match (true) {
                            str_contains($route[0], 'Kayseri') => 640,
                            str_contains($route[0], 'Gaziantep') => 560,
                            str_contains($route[0], 'Osmaniye') => 330,
                            str_contains($route[0], 'Adana') => 160,
                            str_contains($route[0], 'Tarsus') => 70,
                            default => 25,
                        };
                    }
                    $km[$vi] += $dayKm;

                    if (mt_rand(1, 100) <= 33) {
                        $liters = round(mt_rand(180, 420) + mt_rand(0, 99) / 100, 2);
                        FuelEntry::create([
                            'date' => $day, 'vehicle_id' => $vehicle->id, 'driver_id' => $driver?->id,
                            'liters' => $liters, 'unit_price' => $fuelPrice, 'odometer_km' => $km[$vi],
                            'station' => ['Yenitaşkent', 'Mezitli', 'Tarsus Gişeler', 'Adana Hacı Sabancı OSB'][mt_rand(0, 3)],
                        ]);
                        AccountTransaction::create([
                            'account_id' => $suppliers['akaryakit']->id, 'date' => $day, 'type' => 'alim',
                            'amount' => round($liters * $fuelPrice, 2), 'description' => $vehicle->plate.' · '.number_format($liters, 0).' L motorin',
                        ]);
                    }

                    if (mt_rand(1, 100) <= 30) {
                        FinanceEntry::create([
                            'date' => $day, 'kind' => 'gider', 'category' => mt_rand(0, 1) ? 'Otoyol / köprü' : 'Liman giriş',
                            'vehicle_id' => $vehicle->id, 'amount' => mt_rand(4, 22) * 50, 'description' => $vehicle->plate.' HGS / liman giriş',
                        ]);
                    }

                    if (mt_rand(1, 1000) <= 22) {
                        $types = \App\Models\MaintenanceRecord::TYPES;
                        $type = $types[mt_rand(0, count($types) - 1)];
                        $cost = match ($type) {
                            'Lastik' => mt_rand(18, 52) * 1000,
                            'Periyodik bakım' => mt_rand(14, 26) * 1000,
                            'Fren' => mt_rand(8, 19) * 1000,
                            'Muayene hazırlığı' => mt_rand(4, 9) * 1000,
                            default => mt_rand(6, 45) * 1000,
                        };
                        $supplier = $type === 'Lastik' ? $suppliers['lastik'] : (mt_rand(0, 3) ? $suppliers['servis'] : $suppliers['yedek']);
                        MaintenanceRecord::create([
                            'date' => $day, 'vehicle_id' => $vehicle->id, 'type' => $type, 'cost' => $cost,
                            'odometer_km' => $km[$vi], 'workshop' => $supplier->name,
                        ]);
                        AccountTransaction::create([
                            'account_id' => $supplier->id, 'date' => $day, 'type' => 'alim', 'amount' => $cost,
                            'description' => $vehicle->plate.' · '.$type,
                        ]);
                    }
                }
            }

            // Aylık sabitler: maaş, prim, avans, sigorta, ofis; tahsilat ve tedarikçi ödemeleri
            for ($m = $start->copy(); $m->lte($today); $m->addMonthNoOverflow()) {
                $payday = $m->copy()->day(5);
                foreach ($drivers as $driver) {
                    if ($payday->lte($today)) {
                        DriverPayment::create(['date' => $payday, 'driver_id' => $driver->id, 'type' => 'maas',
                            'amount' => $driver->base_salary, 'description' => $m->copy()->subMonthNoOverflow()->translatedFormat('F Y').' maaşı']);
                    }
                    if ($driver->vehicle_id && $m->copy()->day(15)->lte($today)) {
                        DriverPayment::create(['date' => $m->copy()->day(15), 'driver_id' => $driver->id, 'type' => 'prim',
                            'amount' => mt_rand(6, 16) * 500, 'description' => 'Sefer primi']);
                    }
                    if (mt_rand(1, 100) <= 40 && $m->copy()->day(20)->lte($today)) {
                        DriverPayment::create(['date' => $m->copy()->day(20), 'driver_id' => $driver->id, 'type' => 'avans',
                            'amount' => mt_rand(2, 8) * 1000, 'description' => 'Ara avans']);
                    }
                }

                $fixed = [
                    [3, 'Sigorta', 38500, 'Filo kasko + trafik taksidi', $suppliers['sigorta']],
                    [1, 'Ofis', 22000, 'Ofis kirası', null],
                    [10, 'Ofis', 6800, 'Muhasebe + yazılım', null],
                ];
                foreach ($fixed as [$d, $cat, $amt, $desc, $sup]) {
                    $date = $m->copy()->day($d);
                    if ($date->gt($today)) {
                        continue;
                    }
                    FinanceEntry::create(['date' => $date, 'kind' => 'gider', 'category' => $cat, 'amount' => $amt, 'description' => $desc, 'account_id' => $sup?->id]);
                    if ($sup) {
                        AccountTransaction::create(['account_id' => $sup->id, 'date' => $date, 'type' => 'alim', 'amount' => $amt, 'description' => $desc]);
                    }
                }
            }
        });

        // Tahsilatlar: hizmetlerin vadesi ~30-60 gün; eski aylar büyük ölçüde kapanmış, son aylar açık
        foreach (Account::where('type', 'musteri')->get() as $customer) {
            $byMonth = $customer->transactions()->where('type', 'hizmet')->get()
                ->groupBy(fn ($t) => $t->date->format('Y-m'));
            foreach ($byMonth as $ym => $items) {
                $monthStart = Carbon::createFromFormat('Y-m-d', $ym.'-01')->startOfDay();
                $age = (int) $monthStart->diffInMonths(now()->startOfMonth());
                $ratio = match (true) { $age >= 3 => 1.0, $age === 2 => 0.85, $age === 1 => 0.45, default => 0.0 };
                if ($customer->name === 'Anamur Tarım Ürünleri') {
                    $ratio *= 0.6; // geç ödeyen müşteri
                }
                $total = $items->sum('amount') * $ratio;
                if ($total <= 0) {
                    continue;
                }
                $parts = mt_rand(1, 3);
                for ($p = 0; $p < $parts; $p++) {
                    $date = $monthStart->copy()->addDays(mt_rand(30, 58));
                    if ($date->gt(now())) {
                        $date = now()->copy()->subDays(mt_rand(0, 6));
                    }
                    AccountTransaction::create([
                        'account_id' => $customer->id, 'date' => $date, 'type' => 'tahsilat',
                        'amount' => round($total / $parts, 2), 'description' => $monthStart->translatedFormat('F').' faturaları · EFT',
                    ]);
                }
            }
        }

        // Tedarikçi ödemeleri
        foreach (Account::where('type', 'tedarikci')->get() as $supplier) {
            $byMonth = $supplier->transactions()->where('type', 'alim')->get()->groupBy(fn ($t) => $t->date->format('Y-m'));
            foreach ($byMonth as $ym => $items) {
                $monthStart = Carbon::createFromFormat('Y-m-d', $ym.'-01')->startOfDay();
                $age = (int) $monthStart->diffInMonths(now()->startOfMonth());
                $ratio = $age >= 1 ? 1.0 : 0.0;
                if ($age === 1 && $supplier->name === 'Yenitaşkent Petrol (filo kartı)') {
                    $ratio = 0.6;
                }
                $total = round($items->sum('amount') * $ratio, 2);
                if ($total <= 0) {
                    continue;
                }
                $date = $monthStart->copy()->addMonthNoOverflow()->day(mt_rand(8, 20));
                if ($date->gt(now())) {
                    $date = now()->copy()->subDays(2);
                }
                AccountTransaction::create(['account_id' => $supplier->id, 'date' => $date, 'type' => 'odeme', 'amount' => $total,
                    'description' => $monthStart->translatedFormat('F').' ekstresi ödemesi']);
            }
        }
    }
}
