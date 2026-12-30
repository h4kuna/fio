# Fio

### v 4.0

The library has a new internal structure: [ApiClient](src/ApiClient.php) with one method for each endpoint of the bank.

**Do you use only `FioFactory`, `FioRead` and `FioPay` like in the readme?** Check only these changes:

- **BC break:** 64-bit PHP 8.3 is required
- **BC break:** `TransactionList::getInfo()` returns [Info](src/Read/Info.php) instead of `stdClass`, the names of the properties are the same, `openingBalance` and `closingBalance` are always `float`
- **BC break:** removed deprecated `Transaction::$volume`, use `$amount`
- **BC break:** `Transaction` is final and readonly, if you extend it or change its values, use your [own transaction class](README.md#own-transaction-class)
- **BC break:** the property `$original` of your own transaction class is not filled, override `TransactionFactory::create()` and set `$source` there
- **BC break:** `TransactionList` serialized by v3 can not be unserialized, `InvalidStateException` is thrown
- **BC break:** `FioRead::setLastId()` and `FioRead::setLastDate()` do not return the response
- `ServiceUnavailableException` is thrown for every unexpected response, also for HTTP status 3xx and 4xx, the message contains the beginning of the response
- the built-in Guzzle client has a timeout: 5 seconds for the connection and 60 seconds for the whole request, your own client keeps its settings
- **BC break:** `Exception\LogicException` is thrown for mistakes in the code or the configuration, it replaces `MissingDependency`, and `InvalidStateException` if no account or no payment is defined
- exceptions are renamed, e.g. `Exceptions\ServiceUnavailable` to `Exception\ServiceUnavailableException`, the old names are deprecated and still work, see [alias.php](src/alias.php)
- all exceptions to catch have the parent `Exception\RuntimeException`
- an invalid date in a parameter throws `InvalidArgumentException`
- requests with different short tokens do not wait for each other

**Do you extend the classes or create them yourself?**

| v 3 | v 4 |
|---|---|
| own subclass of `FioFactory` | `FioFactory` is final, use the parameters of the constructor |
| `createReader()` with own `TransactionFactory` | `new FioFactory(..., transactionFactory: new MyTransactionFactory())` |
| `createRequestBlockingService()` | `new FioFactory($accounts, new MyBlockingService())` |
| `Utils\Queue` | [Http\FioClient](src/Http/FioClient.php), the number of attempts is always 3 |
| own subclass of a payment, `Account\FioAccount` or `Account\Bank` | the classes are final, own payment implements the interface `Pay\Payment\Property` |
| `Pay\Payment\Property` and `Pay\Payment\Foreign` as abstract classes | interfaces, `Property` extends `IteratorAggregate` instead of `Iterator` |
| `Read\Reader`, `Read\Json` | `TransactionList::fromJson()` |
| `TransactionFactory::backCompatibility()` | removed |
| `Utils\Fio::getContents()`, `Utils\Fio::is32bitOS()` | removed |
| `new ServiceUnavailable()` and other exceptions | named constructors, e.g. `ServiceUnavailableException::forStatusCode()` |

**Nette:** the extension from `h4kuna/fio-nette` is a part of this package, see [how to upgrade](src/Nette/README.md#upgrade-from-h4kunafio-nette).

### v 3.1.3
- fix `TypeError` if the response of the bank does not contain an account statement, `ServiceUnavailable` is thrown (#61)
- `ServiceUnavailable` is thrown if the response to a payment is not a valid XML, it was `Exception`

### v 3.0
- PHP 8.0+ let's use version 3.0+
- PSR-7, PRS-17, PSR-18
- FioRead and FioPay keep API
- remove log, use the logging provided by the library for request / response
- xml file does not save to file system, only to memory, if you need content:
```php
/** @var h4kuna\Fio\FioPay $fioPay  */    
$fioPay->createEuro();
$fioPay->createEuro();

$xml = $fioPay->getXml();

$fioPay->send($xml);
```
- created payments are automatic added to xml
```php
/** @var h4kuna\Fio\FioPay $fioPay  */  
// old behavior
$fioPay->addPayment($fioPay->createEuro());
$fioPay->addPayment($fioPay->createEuro());
$fioPay->send();

// new only
$fioPay->createEuro();
$fioPay->createEuro();
$fioPay->send();
```
- variable, constant and specific symbols are type string, integer is deprecated 

### v 2.0
- support only php 7.1+
- add type hint for methods and parameters
- add to files declare(strict_types=1)
- change interface API `h4kuna\Fio\Response\Pay\IResponse` remove prefix `get` 
- add `Log` for request pay xml 

### v 1.0
- PHP 5.5 - 7.0 let's use stable [version 1.3.5](https://github.com/h4kuna/fio/releases/tag/v1.3.5).
- PHP 5.3 - 5.4 let's use stable [version 1.2.1](https://github.com/h4kuna/fio/releases/tag/v1.2.1).
