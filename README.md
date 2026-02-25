
# Crypto Balance Module

Простой модуль для управления крипто-балансом пользователя (Laravel).

## Функционал

- Зачисление средств (deposit)
- Списание средств (withdraw)
- Учет рисков (проверка баланса, лимиты, логгирование крупных сумм)
- История транзакций

## Установка

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Настрой базу данных в `.env` (по умолчанию SQLite):
```
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

Запусти миграции:
```bash
php artisan migrate
```

## Использование

```php
use App\Services\CryptoBalanceService;

$service = app(CryptoBalanceService::class);

// Зачисление
$result = $service->deposit($user, 1.5, 'txid_blockchain_123');

// Списание
$result = $service->withdraw($user, 0.5, 'payment for order');
```

## Тестирование

```bash
php artisan tinker
>>> $user = App\Models\User::first();
>>> $service = app(App\Services\CryptoBalanceService::class);
>>> $service->deposit($user, 1.5, 'test_tx_123');
```

## Учет рисков

- Проверка `txid` на уникальность (защита от двойного зачисления)
- Проверка достаточности баланса перед списанием
- Лимит на вывод > 50000 (блокируется)
- Логгирование выводов > 10000
- Все операции в транзакциях БД

## Структура

- `app/Services/CryptoBalanceService.php` — основная логика
- `app/Models/CryptoTransaction.php` — модель транзакций
- `database/migrations/` — миграции для баланса и транзакций
