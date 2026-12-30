## Overview

This is the Adyen PHP API Library, providing PHP developers with an easy way to interact with the Adyen API. Most services and models are generated from Adyen's OpenAPI specifications; a few older services are handwritten.

## Code Generation

- **Engine**: We use [OpenAPI Generator](https://openapi-generator.tech/) with custom [Mustache](https://mustache.github.io/) templates and a custom generator class (`com.adyen.sdk.AdyenPhpCodegen` in the automation repository) to convert Adyen's OpenAPI specifications into PHP code.
- **Templates**: The generator uses the templates in `/templates-v7`. `/templates-old` and `/templates-v7-old` are older copies that the generator does not use; don't edit them.
- **Generated output**:
    - Services: `src/Adyen/Service/<Package>/*Api.php` (for example `Service/Checkout/PaymentsApi.php`).
    - Models: `src/Adyen/Model/<Package>/`. Each package has its own `ObjectSerializer.php` and `ModelInterface.php`.
    - Webhooks: each webhook package also gets a `<Package>Handler.php` (for example `Model/ConfigurationWebhooks/ConfigurationWebhooksHandler.php`), generated from `templates-v7/webhook_handler.mustache`.
- **Don't edit generated files by hand.** Generation deletes and recreates `src/Adyen/Service/<Package>` and `src/Adyen/Model/<Package>`, so manual changes are lost. Change the templates (or the generator) and regenerate instead.
- **Automation**:
    - **Centralized**: The primary generation process is managed in a separate repository, [`adyen-sdk-automation`](https://github.com/Adyen/adyen-sdk-automation). Changes to the OpenAPI specs trigger a GitHub workflow in that repository, which generates the code and opens Pull Requests in this library.
    - **Local**: For development and testing, you must use the [`adyen-sdk-automation`](https://github.com/Adyen/adyen-sdk-automation) repository. Its `php/build.gradle.kts` sets the template directory and copies the generated files into this repository.

### Local Code Generation

To test new features or changes to the templates, you must run the generation process from a local clone of the `adyen-sdk-automation` repository.

1.  **Clone the automation repository**:
    ```bash
    git clone https://github.com/Adyen/adyen-sdk-automation.git
    ```

2.  **Link this library**: The automation project needs to target your local clone of `adyen-php-api-library`. From inside the `adyen-sdk-automation` directory, run the following commands. This will replace the `php/repo` directory with a symlink to your local project. For example, if you cloned both repositories in the same parent directory:
    ```bash
    rm -rf php/repo
    ln -s ../../adyen-php-api-library php/repo
    ```

3.  **Run the generator**: You can now run the Gradle commands to generate code.
    - **To generate all services for the PHP library**:
      ```bash
      ./gradlew :php:services
      ```
    - **To generate a single service (e.g., Checkout)**:
      ```bash
      ./gradlew :php:checkout
      ```
    - **To clean the repository before generating**:
      ```bash
      ./gradlew :php:cleanRepo :php:checkout
      ```

## Core Components

### Adyen\Configuration-based services

- **`Adyen\Configuration`**: Holds the settings for generated services (API key or basic auth, environment, live URL prefix, timeouts, debug).
- **Guzzle**: Generated services send requests with `GuzzleHttp\Client`. Callers can pass their own Guzzle client as the second constructor argument.
- **`Adyen\BaseService`** and **`Adyen\HeaderSelector`**: Shared base class and header handling for generated services.
- **`Adyen\Exception\AdyenException`**: Thrown by these services for API and connection errors. `getError()` returns the parsed `Adyen\Model\ApiError`, when available.

### Adyen\Client-based services

- **`Adyen\Client`**: Configuration for legacy services, including the handwritten Cloud Terminal API service `Adyen\Service\PosPayment` and older generated services.
- **`Adyen\HttpClient\ClientInterface`** and **`Adyen\HttpClient\CurlClient`**: The HTTP client interface and default cURL implementation used by `Adyen\Client`.
- **Legacy exceptions**: The default cURL client throws `Adyen\AdyenException` for API errors and `Adyen\ConnectionException` for connection failures. Neither is caught by a handler for `Adyen\Exception\AdyenException`.
- Several top-level service classes (for example `Service\BalanceControlApi.php` and `Service\DisputeService.php`) are deprecated in favour of the generated classes in `Service/<Package>/`.

## Development Workflow

This project uses [Composer](https://getcomposer.org/) for dependency management and [PHPUnit](https://phpunit.de/) for testing.

### Setup

To install the library and its development dependencies, run:
```bash
composer install
```

### Running Tests

Run the unit tests (offline, defined in `phpunit.xml`):
```bash
vendor/bin/phpunit --testsuite unit
```

Unit tests for generated services live in `tests/Unit/<Package>/*ApiTest.php`, with JSON fixtures in `tests/Resources/<Package>/`.
Webhook handler tests live in `tests/Unit/Webhooks/`, with JSON fixtures in `tests/Resources/Webhooks/`.

Run the code style check that CI uses:
```bash
vendor/bin/phpcs --exclude=Generic.Files.LineLength
```

The integration tests call the Adyen TEST environment and use `phpunit.integration.xml`. Copy `tests/Integration/resources/test-config.example.json` to `tests/Integration/resources/test-config.json` and fill in TEST credentials, or set the `ADYEN_API_LIBRARIES_INTEGRATION_TEST_CONFIG` environment variable. See `tests/Integration/README.md` for details.
```bash
vendor/bin/phpunit -c phpunit.integration.xml --testsuite integration --no-coverage
```

## Release Process

The release process is automated via GitHub Actions (`.github/workflows/release.yml`). When a release is triggered:
1.  A script determines the next version number (major, minor, or patch).
2.  The version is updated in `VERSION` and `src/Adyen/Configuration.php`. `Client::LIB_VERSION` refers to `Configuration::LIB_VERSION`, so don't edit either by hand.
3.  A pull request is created with the version bump for review.
4.  Once merged, a GitHub release is created, and the new version is published to [Packagist](https://packagist.org/packages/adyen/php-api-library).
