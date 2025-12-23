# Mercury Laravel Package

Un paquete de Laravel para integrar con la API de Mercury.

## Instalación

```bash
composer require rigolt91/mercury-laravel
```

## Configuración

Publica el archivo de configuración:

```bash
php artisan vendor:publish --tag=mercury-config
```

Agrega tus credenciales en el archivo `.env`:

```env
MERCURY_API_KEY=tu_api_key
MERCURY_BASE_URL=https://api.mercury.com
```

## Uso

### Usando el Facade

```php
use Rigolt91\MercuryLaravel\Facades\Mercury;

// Obtener todas las cuentas
$accounts = Mercury::accounts()->all();

// Obtener una cuenta específica
$account = Mercury::accounts()->find('account_id');

// Obtener transacciones de una cuenta
$transactions = Mercury::accounts()->transactions('account_id');

// Crear una transacción
$transaction = Mercury::accounts()->createTransaction('account_id', [
    'amount' => 100.00,
    'counterpartyId' => 'counterparty_id',
    'description' => 'Payment for services'
]);
```

### Usando inyección de dependencias

```php
use Rigolt91\MercuryLaravel\MercuryClient;

class YourController extends Controller
{
    public function __construct(private MercuryClient $mercury)
    {
        // ...
    }

    public function getAccounts()
    {
        return $this->mercury->accounts()->all();
    }
}
```

## Recursos disponibles

### Accounts
- `all()` - Obtener todas las cuentas
- `find($accountId)` - Obtener una cuenta específica
- `cards($accountId)` - Obtener tarjetas de una cuenta
- `statements($accountId)` - Obtener estados de cuenta
- `transactions($accountId, $params)` - Obtener transacciones
- `createTransaction($accountId, $data)` - Crear transacción
- `createInternalTransfer($data)` - Crear transferencia interna
- `requestSendMoney($accountId, $data)` - Solicitar envío de dinero

### Transactions
- `all($params)` - Obtener todas las transacciones
- `find($transactionId)` - Obtener una transacción específica
- `updateMetadata($transactionId, $metadata)` - Actualizar metadatos

### Recipients
- `all()` - Obtener todos los destinatarios
- `find($recipientId)` - Obtener un destinatario específico
- `create($data)` - Crear un destinatario
- `update($recipientId, $data)` - Actualizar un destinatario

### Organization
- `get()` - Obtener información de la organización

## Manejo de errores

El paquete lanza excepciones cuando la API responde con errores:

```php
use Rigolt91\MercuryLaravel\Exceptions\MercuryException;

try {
    $account = Mercury::accounts()->find('invalid_id');
} catch (MercuryException $e) {
    echo $e->getMessage();
    echo $e->getCode();
    print_r($e->getResponse());
}
```

## Pruebas

```bash
composer test
```