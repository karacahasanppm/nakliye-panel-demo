# Nakliye Panel — ön muhasebe demo

Küçük ve orta ölçekli nakliye / konteyner taşıma firmaları için hazırlanmış bir ön muhasebe paneli demosu.
**Laravel 11 + Filament 3** ile yazıldı; SQLite kullandığı için ek bir veritabanı kurulumu gerektirmez.

> Demo verisi tamamen kurgusaldır (Mersin limanı çıkışlı 5 araçlık örnek bir filo, 6 aylık hareket).

![Genel bakış](docs/screenshots/genel-bakis.jpg)

| | |
|---|---|
| ![Grafikler](docs/screenshots/grafikler.jpg) | ![Cari hareketleri](docs/screenshots/cari-hareketleri.jpg) |
| ![Gelir & gider](docs/screenshots/gelir-gider.jpg) | ![Mazot](docs/screenshots/mazot.jpg) |

## Özellikler

- **Genel bakış:** aylık gelir, gider, net kâr ve kâr marjı; son 6 ay gelir/gider grafiği, gider dağılımı, araç bazında kârlılık, en yüksek alacaklar
- **Cari hesaplar:** müşteri ve tedarikçi kartları, cari hareketleri (taşıma bedeli, tahsilat, alım, ödeme), otomatik bakiye
- **Gelir & gider:** kategori, araç ve cari bazında kayıt; filtreler
- **Filo:** araçlar, mazot kayıtları (litre × birim fiyat otomatik hesap, toplamlar), bakım & onarım geçmişi
- **Personel:** şoförler, zimmetli araç, maaş / prim / avans ödemeleri

## Çalıştırma (Docker)

```bash
docker compose up --build
```

Ardından tarayıcıda <http://localhost:8080> adresini açın.

| E-posta | Şifre |
|---|---|
| demo@nakliye.test | demo1234 |

Veritabanı ilk açılışta oluşturulur ve demo verisi yüklenir. Sıfırlamak için:

```bash
docker compose exec app php artisan migrate:fresh --seed --force
```

## Docker olmadan

PHP 8.2+ (intl, zip, pdo_sqlite) ve Composer gerekir.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

## Yapı

```
app/Models                      Vehicle, Driver, Account, AccountTransaction, FinanceEntry, FuelEntry, MaintenanceRecord, DriverPayment
app/Filament/Resources          Her modül için liste / form ekranları
app/Filament/Widgets            Panel özet kartları, grafikler ve tablolar
app/Support/Metrics.php         Gelir, gider ve bakiye hesapları
database/seeders                Demo verisi
```

## Uyarlama

Bu demo bir başlangıç noktasıdır. Gerçek bir firmaya uyarlanırken genelde şunlar eklenir:
e-fatura / e-arşiv entegrasyonu, çok kullanıcılı yetkilendirme, Excel/PDF rapor çıktıları, banka ekstresi içe aktarma, sefer planlama ve araç takip (GPS) entegrasyonu.
