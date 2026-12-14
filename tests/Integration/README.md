# Adyen PHP API Library Integration Tests (Guzzle)

This directory contains unattended integration tests for Guzzle-based Adyen services (Checkout, Document Collector, and Legal Entity Management) targeting the Adyen **TEST** environment.
Default `phpunit.xml` execution runs offline unit tests only and never contacts Adyen.

Legacy cURL-based services (such as Management, Balance Platform, and the Terminal API `PosPayment` service) are out of scope. The legacy POS integration test was removed as part of the move away from legacy client code; coverage returns once those services use Guzzle.

## Prerequisites

- PHP `>= 8.1` with `ext-curl`, `ext-json`, `ext-mbstring`, and `ext-ctype`
- Composer dependencies installed (`composer install`)
- Adyen **TEST** credentials with the required roles:
  - **Checkout (`apiKey`, `merchantAccount`)**: Web service / API user with Checkout API permissions on TEST.
  - **Document Collector (`apiKey`, `merchantAccount`)**: Reuses the Checkout credential; requires Document Collector API permissions on TEST.
  - **Legal Entity Management (`lemApiKey`, `legalEntityId`)**: LEM API credential with read/create/update permissions on TEST.
  - **Giving**: The Checkout merchant must have access to donation campaigns; no separate donation-account field is used.

The harness always uses `Environment::TEST` and the generated service endpoints. Explicit LIVE environment settings and nonblank `liveEndpointUrlPrefix` are rejected. Endpoint fields in shared configuration are ignored, never applied. Use TEST credentials only.

## Configuration

Configuration is loaded by `Adyen\Tests\Integration\IntegrationTestConfiguration` in this order:

1. `ADYEN_API_LIBRARIES_INTEGRATION_TEST_CONFIG` environment variable containing raw JSON (used in CI).
   If this variable is set and non-blank, malformed JSON fails immediately and does not fall back to a local file.
2. Local fallback file `tests/Integration/resources/test-config.json` (git-ignored).

To run locally, copy the example file and fill in your TEST values:

```sh
cp tests/Integration/resources/test-config.example.json tests/Integration/resources/test-config.json
```

Like the Java library, all twelve fields are required and validated once during each test class's startup. Missing, blank, or non-string fields fail before any test in that class executes. The error lists all invalid field names, never their values. Unknown fields are ignored.

| Field | Used by |
| --- | --- |
| `company` | Reserved for future tests |
| `merchantAccount` | Checkout, Document Collector |
| `balancePlatform` | Reserved for Balance Platform |
| `apiKey` | Checkout, Document Collector |
| `lemApiKey` | Legal Entity Management |
| `bclApiKey` | Reserved for Balance Platform |
| `givingCampaignId` | Reserved for Giving |
| `legalEntityId` | Legal Entity Management |
| `businessLineId` | Reserved for Legal Entity Management |
| `documentId` | Reserved for Legal Entity Management |
| `accountHolderId` | Reserved for Balance Platform |
| `balanceAccountId` | Reserved for Balance Platform |

## Commands

### Offline unit tests (default)

```sh
vendor/bin/phpunit
vendor/bin/phpunit --testsuite unit
vendor/bin/phpcs --exclude=Generic.Files.LineLength
```

### Automated Guzzle TEST integration tests (Checkout, Document Collector & LEM)

```sh
vendor/bin/phpunit -c phpunit.integration.xml --testsuite integration --no-coverage --log-junit build/integration.xml
vendor/bin/phpunit -c phpunit.integration.xml --testsuite integration --filter PaymentsApiTest --no-coverage
```

### Migration from removed `phpunit.xml` selectors

`phpunit.xml` previously defined `integration` and `all` suites. Both have been removed so bare `vendor/bin/phpunit` is strictly offline-safe:

- Replaced `vendor/bin/phpunit --testsuite integration` -> `vendor/bin/phpunit -c phpunit.integration.xml --testsuite integration --no-coverage`.
- Replaced `vendor/bin/phpunit --testsuite all` -> run offline unit tests with `vendor/bin/phpunit --testsuite unit`, and invoke external suites explicitly with `-c phpunit.integration.xml`.

## CI Execution

Automated integration tests run in `.github/workflows/integration-tests.yml`:

- Triggered automatically on pushes to `main` and via manual `workflow_dispatch`. Does not run on pull requests.
- Protected by the `integration-tests` GitHub environment with read-only repository permissions.
- Serialized via workflow concurrency with a 20-minute timeout.
- Uses only the `ADYEN_API_LIBRARIES_INTEGRATION_TEST_CONFIG` secret, like the Java library.
- Uploads JUnit failure reports (`build/integration.xml`) with 7-day retention.

## Side Effects and Cleanup Limits

- Tests create synthetic TEST-environment transactions, payment links, orders, and legal entities using unique references and idempotency keys.
- Document Collector tests upload invoice PDFs to the fixed TEST PSP reference `8816080397613514`, because Adyen TEST only accepts files named after an existing payment (`{pspReference}.pdf`). These uploads cannot be deleted via API and accumulate on that reference across runs.
- Never use real personal data or LIVE credentials.
- Some Adyen TEST resources (such as created legal entities or payment attempts) cannot be hard-deleted via API; tests isolate mutations to test-owned resources and avoid mutating shared fixtures across SDKs.

## Test structure

The layout follows the [Java integration tests](https://github.com/Adyen/adyen-java-api-library/tree/main/src/integration-test), with shared classes at the integration root, tests mirroring production service packages, and JSON resources in a separate directory:

```text
tests/Integration/
├── BaseIntegrationTestCase.php
├── IntegrationTestConfiguration.php
├── README.md
├── Service/
│   ├── Checkout/*ApiTest.php
│   ├── DocumentCollector/*ApiTest.php
│   └── LegalEntityManagement/*ApiTest.php
└── resources/
    ├── test-config.example.json
    └── test-config.json (ignored)
```

Tests construct generated services directly using the base class's Checkout or LEM configuration accessor. Configuration loads once per test class. Each test caches one SDK `Configuration` per credential and clears the cache in teardown, matching Java's credential-scoped client lifecycle without inventing a client-close operation for PHP's Guzzle services. Both configurations force TEST with a 30-second request timeout and a 10-second connection timeout. Shared card-payment fixtures remain in `BaseIntegrationTestCase`.

Offline configuration and base-class tests remain under `tests/Unit/IntegrationSupport` so the default PHPUnit suite always validates them. The separate `phpunit.integration.xml` is PHP's equivalent of Java's opt-in Maven profiles. Existing PHP test scenarios are unchanged.

Payment-link tests attempt expiration whenever creation returns a valid ID, including when retrieval or assertions fail. Cleanup failures do not replace an earlier failure. A failed expiration can still leave a TEST link active until its default expiry.

Diagnostics include safe API identifiers and transport categories (DNS, connection, timeout, or TLS), never raw exception messages or request payloads. Offline regression tests under `tests/Unit/IntegrationSupport` cover configuration loading and base-class helpers with synthetic data, without invoking external setup.

The example uses the same twelve field names as Java. Extra fields from other SDKs can remain in the shared secret.
