![php](https://user-images.githubusercontent.com/93914435/232437001-0f773227-f5ad-4495-9e5b-cad819a04fff.png)

# Adyen PHP API Library

[![Packagist version](https://img.shields.io/packagist/v/adyen/php-api-library.svg?color=blue&style=popout)](https://packagist.org/packages/adyen/php-api-library)
[![PHP CI](https://github.com/Adyen/adyen-php-api-library/actions/workflows/main.yml/badge.svg?branch=main)](https://github.com/Adyen/adyen-php-api-library/actions/workflows/main.yml)
[![Integration Tests](https://github.com/Adyen/adyen-php-api-library/actions/workflows/integration-tests.yml/badge.svg?branch=main)](https://github.com/Adyen/adyen-php-api-library/actions/workflows/integration-tests.yml)

This is the officially supported PHP library for using Adyen's APIs.

## Supported API versions

The library supports all APIs under the following services:

| API | Description | Service | Supported version |
|-----|-------------|---------|-------------------|
| [BIN Lookup API](https://docs.adyen.com/api-explorer/BinLookup/54/overview) | Endpoints for retrieving information, such as cost estimates and 3D Secure support, based on a given BIN. | [BinLookup](src/Adyen/Service/BinLookup) | **v54** |
| [Balance Control API](https://docs.adyen.com/api-explorer/BalanceControl/latest/overview) | Transfer funds between merchant accounts that belong to the same legal entity and are under the same company account. | [BalanceControl](src/Adyen/Service/BalanceControl) | **v1** |
| [Capital API](https://docs.adyen.com/api-explorer/capital/1/overview) | Endpoints for embedding Adyen Capital into your marketplace or platform. | [Capital](src/Adyen/Service/Capital) | **v1** |
| [Checkout API](https://docs.adyen.com/api-explorer/Checkout/72/overview) | Our latest integration for accepting online payments. | [Checkout](src/Adyen/Service/Checkout) | **v72** |
| [Configuration API](https://docs.adyen.com/api-explorer/balanceplatform/2/overview) | Create a platform where you can onboard your users as account holders and create balance accounts, cards, and business accounts. | [BalancePlatform](src/Adyen/Service/BalancePlatform) | **v2** |
| [Data Protection API](https://docs.adyen.com/development-resources/data-protection-api) | Process [Subject Erasure Requests](https://gdpr-info.eu/art-17-gdpr/) as mandated in GDPR. | [DataProtection](src/Adyen/Service/DataProtection) | **v1** |
| [Disputes API](https://docs.adyen.com/api-explorer/Disputes/30/overview) | Retrieve defense reasons, supply and delete defense documents, and accept or defend disputes. | [Disputes](src/Adyen/Service/Disputes) | **v30** |
| [Document Collector API](https://docs.adyen.com/api-explorer/Document-Collector/1/overview) | Upload documents required for cross-border invoicing. | [DocumentCollector](src/Adyen/Service/DocumentCollector) | **v1** |
| [Foreign Exchange API](https://docs.adyen.com/api-explorer/foreignexchange/1/overview) | Calculate the amounts and rates required to convert the currency of a transaction. | [ForeignExchange](src/Adyen/Service/ForeignExchange) | **v1** |
| [Legal Entity Management API](https://docs.adyen.com/api-explorer/legalentity/4/overview) | Manage legal entities that contain information required for verification. | [LegalEntityManagement](src/Adyen/Service/LegalEntityManagement) | **v4** |
| [Management API](https://docs.adyen.com/api-explorer/Management/3/overview) | Configure and manage your Adyen company and merchant accounts, stores, and payment terminals. | [Management](src/Adyen/Service/Management) | **v3** |
| [Payments API](https://docs.adyen.com/api-explorer/Payment/68/overview) | Our classic integration for online payments. | [Payments](src/Adyen/Service/Payments) | **v68** |
| [Payments App API](https://docs.adyen.com/api-explorer/payments-app/1/overview) | Board and manage the Adyen Payments App on your Android mobile devices. | [PaymentsApp](src/Adyen/Service/PaymentsApp) | **v1** |
| [Payouts API](https://docs.adyen.com/api-explorer/Payout/68/overview) | Store payout details, and confirm or decline a payout. | [Payout](src/Adyen/Service/Payout) | **v68** |
| [POS Mobile API](https://docs.adyen.com/api-explorer/possdk/68/overview) | Used in the mutual authentication flow between an Adyen Android or iOS [POS Mobile SDK](https://docs.adyen.com/point-of-sale/ipp-mobile/) and the Adyen payments platform. | [PosMobile](src/Adyen/Service/PosMobile) | **v68** |
| [Recurring API](https://docs.adyen.com/api-explorer/Recurring/68/overview) | Manage and remove your tokens or saved payment details. | [Recurring](src/Adyen/Service/Recurring) | **v68** |
| [Session Authentication API](https://docs.adyen.com/api-explorer/sessionauthentication/1/overview) | Create the JSON Web Tokens (JWT) required for Onboarding and Platform Experience components. | [SessionAuthentication](src/Adyen/Service/SessionAuthentication) | **v1** |
| [SoftPOS configuration API](https://docs.adyen.com/api-explorer/softpos-configuration-api/3/overview) | Issue certificates for mutual authentication between the Adyen Mobile SDK and the Adyen payments platform. | [SoftPOSConfiguration](src/Adyen/Service/SoftPOSConfiguration) | **v3** |
| [Stored Value API](https://docs.adyen.com/payment-methods/gift-cards/stored-value-api) | Manage both online and point-of-sale gift cards and other stored-value cards. | [StoredValue](src/Adyen/Service/StoredValue) | **v46** |
| [Transfers API](https://docs.adyen.com/api-explorer/transfers/4/overview) | Get information about your transactions, move funds within your balance platform, or send funds to a transfer instrument. | [Transfers](src/Adyen/Service/Transfers) | **v4** |
| [Terminal API (Cloud communications)](https://docs.adyen.com/api-explorer/terminal-api/latest/overview) | Our point-of-sale integration, using the cloud `/sync` and `/async` endpoints. | [PosPayment](src/Adyen/Service/PosPayment.php) | Cloud-based Terminal API |

Some older services and classes are deprecated. They are marked with `@deprecated` in the code, together with the class to use instead. For breaking changes between major versions, see the [release notes](https://github.com/Adyen/adyen-php-api-library/releases).

## Supported webhook versions

The library supports all webhooks under the following model directories:

| Webhooks | Description | Handler | Supported version |
|----------|-------------|---------|-------------------|
| [Authentication webhooks](https://docs.adyen.com/api-explorer/acs-webhook/1/overview) | Sent when the process of cardholder authentication is finalized, whether it completed successfully, failed, or expired. | [AcsWebhooksHandler](src/Adyen/Model/AcsWebhooks) | **v1** |
| [Balance webhooks](https://docs.adyen.com/api-explorer/balance-webhooks/1/overview) | Inform you of balance changes in your balance platform. | [BalanceWebhooksHandler](src/Adyen/Model/BalanceWebhooks) | **v1** |
| [Configuration webhooks](https://docs.adyen.com/api-explorer/balanceplatform-webhooks/2/overview) | Inform you about changes to account holders, balance accounts, cards and other resources, such as a capability status change. | [ConfigurationWebhooksHandler](src/Adyen/Model/ConfigurationWebhooks) | **v2** |
| [Dispute webhooks](https://docs.adyen.com/api-explorer/dispute-webhooks/latest/overview) | Inform you about disputes raised on your balance platform. | [DisputeWebhooksHandler](src/Adyen/Model/DisputeWebhooks) | **v1** |
| [Management webhooks](https://docs.adyen.com/api-explorer/ManagementNotification/3/overview) | Inform you about events that happen with your Adyen company and merchant accounts, stores, payment terminals, and payment methods. | [ManagementWebhooksHandler](src/Adyen/Model/ManagementWebhooks) | **v3** |
| [Negative balance warning webhooks](https://docs.adyen.com/api-explorer/negative-balance-compensation-warning-webhooks/1/overview) | Inform you about a balance account whose balance has been negative for a given number of days. | [NegativeBalanceWarningWebhooksHandler](src/Adyen/Model/NegativeBalanceWarningWebhooks) | **v1** |
| [Relayed authorization webhooks](https://docs.adyen.com/api-explorer/relayed-authorisation-webhooks/4/overview) | Inform you about events related to transaction authorizations. | [RelayedAuthorizationWebhooksHandler](src/Adyen/Model/RelayedAuthorizationWebhooks) | **v4** |
| [Report webhooks](https://docs.adyen.com/api-explorer/report-webhooks/1/overview) | Inform you when a new report is available in your Balance Platform Customer Area. | [ReportWebhooksHandler](src/Adyen/Model/ReportWebhooks) | **v1** |
| [Tokenization webhooks](https://docs.adyen.com/api-explorer/Tokenization-webhooks/1/overview) | Inform you about the creation of and changes to recurring tokens. | [TokenizationWebhooksHandler](src/Adyen/Model/TokenizationWebhooks) | **v1** |
| [Transaction webhooks](https://docs.adyen.com/api-explorer/transaction-webhooks/4/overview) | Inform you about incoming and outgoing transfers in your platform. | [TransactionWebhooksHandler](src/Adyen/Model/TransactionWebhooks) | **v4** |
| [Transfer webhooks](https://docs.adyen.com/api-explorer/transfer-webhooks/4/overview) | Inform you about transfers, for example to update balances in your own dashboards or track incoming funds. | [TransferWebhooksHandler](src/Adyen/Model/TransferWebhooks) | **v4** |
| [Payment webhooks](https://docs.adyen.com/api-explorer/Webhooks/1/overview) | Inform you about payment status updates, newly available reports, and other events you subscribe to. See [our documentation](https://docs.adyen.com/development-resources/webhooks). | [HmacSignature](src/Adyen/Util/HmacSignature.php) | **v1** |

For more information, refer to our [documentation](https://docs.adyen.com/) or the [API Explorer](https://docs.adyen.com/api-explorer/).

## Prerequisites

- An [Adyen test account](https://docs.adyen.com/get-started-with-adyen).
- An [API key](https://docs.adyen.com/development-resources/api-credentials#generate-api-key). For testing, your API credential needs the [API PCI Payments role](https://docs.adyen.com/development-resources/api-credentials#roles).
- PHP 8.1 or later.
- The PHP extensions ctype, curl, json and mbstring.
- See the [composer require list](composer.json) for the complete list of dependencies. Composer installs [Guzzle 7](https://docs.guzzlephp.org/), which the library uses to send HTTP requests.

### Legacy version support

- For PHP 7.3 to 8.0, use [v30.1.0](https://github.com/Adyen/adyen-php-api-library/releases/tag/v30.1.0).
- For PHP 5.6 to 7.2, use version [10.1.0](https://github.com/Adyen/adyen-php-api-library/releases/tag/10.1.0).
- For PHP 5.3 to 5.5, use version [6.3.0](https://github.com/Adyen/adyen-php-api-library/releases/tag/6.3.0).

## Installation

Install the library with [Composer](https://getcomposer.org/). If you don't have Composer yet, follow the [installation instructions](https://getcomposer.org/doc/00-intro.md).

~~~~ bash
composer require adyen/php-api-library
~~~~

In your PHP script, include the Composer autoloader:

~~~~ php
require __DIR__ . '/vendor/autoload.php';
~~~~

## Using the library

The library has two kinds of services:

- **Generated services**, the `...Api` classes in the folders under `src/Adyen/Service`, such as `Adyen\Service\Checkout\PaymentsApi`. These use `Adyen\Configuration` and send requests with Guzzle. Most of this section is about them.
- **Handwritten services**, such as the Cloud Terminal API service `PosPayment`. These use `Adyen\Client`. See [Handwritten services and `Adyen\Client`](#handwritten-services-and-adyenclient).

### Configuration

Create one `Adyen\Configuration` and reuse it for every generated service. It holds your credentials, the environment and the HTTP settings.

~~~~ php
use Adyen\Configuration;
use Adyen\Environment;

$config = new Configuration();
$config->setAdyenApiKey("YOUR_API_KEY");
$config->setEnvironment(Environment::TEST);
~~~~

You can also pass the options as an array. Most keys match a setter, for example `adyenApiKey` uses `setAdyenApiKey()`. An unknown key throws an `InvalidArgumentException`.

~~~~ php
$config = new Configuration([
    'adyenApiKey' => "YOUR_API_KEY",
    'environment' => Environment::TEST,
    'timeout' => 30,
]);
~~~~

### Making a payment

For every API, one or more service classes live in the folder with the same name. See [Supported API versions](#supported-api-versions). Create a service with your configuration, build the request model, and call the method for the endpoint.

~~~~ php
use Adyen\Model\Checkout\Amount;
use Adyen\Model\Checkout\CardDetails;
use Adyen\Model\Checkout\PaymentRequest;
use Adyen\Service\Checkout\PaymentsApi;

$service = new PaymentsApi($config);

$paymentMethod = new CardDetails();
$paymentMethod
    ->setType("scheme")
    ->setEncryptedCardNumber("test_4111111111111111")
    ->setEncryptedExpiryMonth("test_03")
    ->setEncryptedExpiryYear("test_2030")
    ->setEncryptedSecurityCode("test_737");

$amount = new Amount();
$amount
    ->setValue(1500)
    ->setCurrency("EUR");

$paymentRequest = new PaymentRequest();
$paymentRequest
    ->setMerchantAccount("YOUR_MERCHANT_ACCOUNT")
    ->setPaymentMethod($paymentMethod)
    ->setAmount($amount)
    ->setReference("payment-test")
    ->setReturnUrl("https://your-company.example.com/checkout");

$result = $service->payments($paymentRequest);

echo $result->getResultCode();
~~~~

Path and query parameters are normal method arguments:

~~~~ php
$sessionResult = $service->getResultOfPaymentSession("YOUR_SESSION_ID", "YOUR_SESSION_RESULT");
~~~~

Every method also has a `...WithHttpInfo()` version that returns the model, the HTTP status code and the response headers, and an `...Async()` version that returns a Guzzle promise:

~~~~ php
[$result, $statusCode, $headers] = $service->paymentsWithHttpInfo($paymentRequest);

$result = $service->paymentsAsync($paymentRequest)->wait();
~~~~

### Live environment

For requests to the live environment, set your [live URL prefix](https://docs.adyen.com/development-resources/live-endpoints#live-url-prefix). The Checkout, POS Mobile and classic (`pal`) APIs need it.

~~~~ php
$config = new Configuration();
$config->setAdyenApiKey("YOUR_API_KEY");
$config->setEnvironment(Environment::LIVE);
$config->setLiveEndpointUrlPrefix("YOUR_LIVE_URL_PREFIX");
~~~~

### Regional live endpoints

Some APIs, such as the SoftPOS configuration API, have a separate live host per region. Set the region to send live requests to the host closest to you. If you don't set a region, the EU host is used. The test environment always uses a single host.

~~~~ php
$config = new Configuration();
$config->setAdyenApiKey("YOUR_API_KEY");
$config->setEnvironment(Environment::LIVE);
$config->setRegion(\Adyen\Region::AU); // EU, AU, US, APSE or NEA
~~~~

### Basic authentication

~~~~ php
$config = new Configuration();
$config->setUsername("YOUR_USERNAME");
$config->setPassword("YOUR_PASSWORD");
$config->setEnvironment(Environment::TEST);
~~~~

### Idempotency key and additional headers

Pass an `Adyen\RequestOptions` object as the last argument of a service method to add an [idempotency key](https://docs.adyen.com/development-resources/api-idempotency) or extra headers.

~~~~ php
use Adyen\RequestOptions;

$requestOptions = (new RequestOptions())
    ->idempotencyKey("YOUR_IDEMPOTENCY_KEY") // for example, a UUID
    ->additionalHeaders(["X-Custom-Header" => "custom-value"]);

$result = $service->payments($paymentRequest, $requestOptions);
~~~~

### Creating request models from arrays

The preferred approach is to build models with their setters. You can also pass an associative array to the model constructor. Models also support array access.

~~~~ php
use Adyen\Model\Checkout\PaymentLinkRequest;
use Adyen\Service\Checkout\PaymentLinksApi;

$service = new PaymentLinksApi($config);

$paymentLinkRequest = new PaymentLinkRequest([
    'merchantAccount' => "YOUR_MERCHANT_ACCOUNT",
    'reference' => "12345",
    'amount' => ['currency' => "BRL", 'value' => 1250],
    'countryCode' => "BR",
    'shopperReference' => "YOUR_UNIQUE_SHOPPER_ID",
    'shopperEmail' => "test@email.com",
    'shopperLocale' => "pt_BR",
]);

$result = $service->paymentLinks($paymentLinkRequest);

$paymentLink = $result->getUrl(); // or $result['url']
~~~~

To turn a model into a plain array, call `toArray()`. To get JSON, use `json_encode($model)`.

### Working with `oneOf` types (payment methods, actions, and other unions)

Some fields accept one of several models, picked by a discriminator field such as `type`. Examples are `CheckoutPaymentMethod`, `PaymentResponseAction`, and `DonationPaymentMethod`. These types are PHP interfaces, so you can't create them directly.

In requests, create the concrete model for the variant you need:

~~~~ php
// CardDetails implements CheckoutPaymentMethod
$paymentMethod = new \Adyen\Model\Checkout\CardDetails();
$paymentMethod
    ->setType("scheme")
    ->setEncryptedCardNumber("test_4111111111111111");

$paymentRequest->setPaymentMethod($paymentMethod);
~~~~

In responses, the library uses the discriminator to return the matching concrete model. Use `instanceof` to check which variant you received:

~~~~ php
$action = $result->getAction();

if ($action instanceof \Adyen\Model\Checkout\CheckoutRedirectAction) {
    $redirectUrl = $action->getUrl();
} elseif ($action instanceof \Adyen\Model\Checkout\CheckoutThreeDS2Action) {
    $token = $action->getToken();
}
~~~~

If Adyen returns a variant that your library version doesn't know yet, the library logs a warning with `error_log` and returns the raw data as an associative array. It doesn't throw. Code that handles these fields should expect either a model or an array. Array access works for both:

~~~~ php
$type = $action['type'] ?? null; // works for models and for raw arrays
~~~~

### Unknown enum values

When a response contains an enum value that your library version doesn't know yet, the library keeps the value and logs a warning with `error_log`. It doesn't throw, so your integration keeps working when Adyen adds new values.

### Error handling

Generated services throw `Adyen\Exception\AdyenException` when a request fails. For API errors, the exception contains the HTTP status code and the parsed error response.

~~~~ php
use Adyen\Exception\AdyenException;

try {
    $result = $service->payments($paymentRequest);
} catch (AdyenException $e) {
    $statusCode = $e->getStatusCode();
    $responseBody = $e->getResponseBody();

    $error = $e->getError(); // Adyen\Model\ApiError, or null if the body is empty or not JSON
    if ($error !== null) {
        $errorCode = $error->getErrorCode();
        $invalidFields = $error->getInvalidFields();
    }
}
~~~~

Connection problems, such as a timeout, also throw an `AdyenException`. In that case `getError()` returns `null` and `getPrevious()` returns the original Guzzle exception.

### Timeouts

The total request timeout and the connection timeout both default to 60 seconds. Set lower values for production.

~~~~ php
$config->setTimeout(30);           // seconds to wait for the whole request
$config->setConnectionTimeout(10); // seconds to wait for the connection
~~~~

### Custom HTTP client and proxy

The library sends requests with [Guzzle](https://docs.guzzlephp.org/). To use a proxy, custom middleware or other Guzzle options, pass your own client as the second argument of the service. A custom client keeps its own timeout settings; the timeouts on `Configuration` only apply to the client that the library creates.

~~~~ php
$httpClient = new \GuzzleHttp\Client([
    'proxy' => 'http://proxy.example.com:8080',
    'timeout' => 30,
    'connect_timeout' => 10,
]);

$service = new PaymentsApi($config, $httpClient);
~~~~

### Client certificate authentication

To use mutual TLS, set the paths to your client certificate and private key:

~~~~ php
$config->setCertFile("/path/to/client-certificate.pem");
$config->setKeyFile("/path/to/client-key.pem");
~~~~

### Debugging

To log the raw HTTP traffic, turn on debug mode and write the output to a file. By default it goes to `php://output`, which in a web app prints it into the HTTP response.

~~~~ php
$config->setDebug(true);
$config->setDebugFile("/path/to/adyen-debug.log");
~~~~

Don't turn on debug mode in production. The output includes your API key (or basic auth credentials) and payment data.

### Using webhooks

Always check that a webhook comes from Adyen before you process it.

For balance platform and Management webhooks, Adyen sends the HMAC signature in the `HmacSignature` HTTP header and calculates it over the whole payload. Validate it, then use the handler for that webhook type to get a model:

~~~~ php
use Adyen\Model\ConfigurationWebhooks\AccountHolderNotificationRequest;
use Adyen\Model\ConfigurationWebhooks\ConfigurationWebhooksHandler;
use Adyen\Util\HmacSignature;

$payload = file_get_contents('php://input');
$hmacSignature = $_SERVER['HTTP_HMACSIGNATURE'] ?? '';

$hmac = new HmacSignature();
if (!$hmac->validateHMACSignature("YOUR_HMAC_KEY", $hmacSignature, $payload)) {
    throw new \RuntimeException("Invalid HMAC signature");
}

$handler = new ConfigurationWebhooksHandler($payload);

// Get the model for whichever event type the payload contains
$webhook = $handler->getGenericWebhook();

if ($webhook instanceof AccountHolderNotificationRequest) {
    $accountHolderId = $webhook->getData()->getAccountHolder()->getId();
}

// Or ask for a specific event type. This returns null for other event types.
$accountHolderWebhook = $handler->getAccountHolderNotificationRequest();
~~~~

Every webhook type has its own handler, for example `ManagementWebhooksHandler` or `TransferWebhooksHandler`. See [Supported webhook versions](#supported-webhook-versions). If the payload isn't valid JSON or has an unknown `type`, the handler logs a warning with `error_log` and returns `null`.

For payment webhooks, Adyen sends the HMAC signature in `additionalData.hmacSignature` of each notification item:

~~~~ php
use Adyen\Util\HmacSignature;

$payload = json_decode(file_get_contents('php://input'), true);
$hmac = new HmacSignature();

foreach ($payload['notificationItems'] as $notificationItem) {
    $item = $notificationItem['NotificationRequestItem'];

    if (!$hmac->isValidNotificationHMAC("YOUR_HMAC_KEY", $item)) {
        continue; // ignore items with an invalid signature
    }

    $eventCode = $item['eventCode'];
    $pspReference = $item['pspReference'];
}
~~~~

### Handwritten services and `Adyen\Client`

Some services are written by hand instead of generated, for example the Cloud Terminal API service `PosPayment`. These services use `Adyen\Client` for their configuration and its built-in cURL HTTP client, instead of `Adyen\Configuration` and Guzzle. Create one client and reuse it for these services.

~~~~ php
$client = new \Adyen\Client();
$client->setXApiKey("YOUR_API_KEY");
$client->setEnvironment(\Adyen\Environment::TEST);
$client->setTimeout(30);
~~~~

The Cloud Terminal API service needs an API key. Older handwritten services also accept basic authentication with `setUsername()` and `setPassword()`. For the live environment, pass your [live URL prefix](https://docs.adyen.com/development-resources/live-endpoints#live-url-prefix) as the second argument:

~~~~ php
$client->setEnvironment(\Adyen\Environment::LIVE, "YOUR_LIVE_URL_PREFIX");
~~~~

To send requests through a proxy, call `$client->setHttpProxy("http://proxy.example.com:8080")`.

These services throw `Adyen\AdyenException` for API errors and `Adyen\ConnectionException` for connection problems.

#### Using the Cloud Terminal API

~~~~ php
$service = new \Adyen\Service\PosPayment($client);

$result = $service->runTenderSync($terminalApiRequest); // the Terminal API request as an array
~~~~

For live requests, call `$client->setRegion()` with an `Adyen\Region` constant before you create the service, to use the Terminal API endpoint for your region.

## Example integration

For a closer look at how our PHP library works, clone our [Laravel example integration](https://github.com/adyen-examples/adyen-php-online-payments). It includes commented code that highlights key features and concepts, and examples of API calls that you can make with the library.

## Running the tests

Run the unit tests with:

~~~~ bash
composer install
vendor/bin/phpunit --testsuite unit
~~~~

The integration tests call the Adyen test environment. They read a JSON configuration from the `ADYEN_API_LIBRARIES_INTEGRATION_TEST_CONFIG` environment variable, or from `tests/Integration/resources/test-config.json`:

~~~~ bash
vendor/bin/phpunit -c phpunit.integration.xml --testsuite integration
~~~~

## Feedback

We value your input! Help us enhance our API Libraries and improve the integration experience by providing your feedback. Please take a moment to fill out [our feedback form](https://forms.gle/A4EERrR6CWgKWe5r9) to share your thoughts, suggestions or ideas.

## Contributing

We encourage you to contribute to this repository, so everyone can benefit from new features, bug fixes, and any other improvements.
Have a look at our [contributing guidelines](https://github.com/Adyen/adyen-php-api-library/blob/main/CONTRIBUTING.md) to find out how to raise a pull request.

## Support

If you have a feature request, or spotted a bug or a technical problem, [create an issue here](https://github.com/Adyen/adyen-php-api-library/issues/new/choose).

For other questions, [contact our Support Team](https://www.adyen.help/hc/en-us/requests/new?ticket_form_id=360000705420).

## Licence

This repository is available under the [MIT license](https://github.com/Adyen/adyen-php-api-library/blob/main/LICENSE).

## See also

* [Example integration](https://github.com/adyen-examples/adyen-php-online-payments)
* [Adyen docs](https://docs.adyen.com/)
* [API Explorer](https://docs.adyen.com/api-explorer/)
