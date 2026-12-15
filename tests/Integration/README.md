# Adyen PHP API Library Integration Tests (Guzzle)

This directory contains automated integration tests for Guzzle-based Adyen services (Checkout, Document Collector, and Legal Entity Management) targeting the Adyen **TEST** environment.
Default `phpunit.xml` execution runs offline unit tests only and never contacts Adyen.

Legacy cURL-based services (such as Management, Balance Platform, and the Terminal API `PosPayment` service) are out of scope. The legacy POS integration test was removed as part of the move away from legacy client code; coverage returns once those services use Guzzle.

## Prerequisites

- PHP `>= 8.1` with `ext-curl`, `ext-json`, `ext-mbstring`, and `ext-ctype`
- Composer dependencies installed (`composer install`)
- Adyen **TEST** credentials with the required roles:
  - **Checkout (`apiKey`, `merchantAccount`)**: Web service / API user with Checkout API permissions on TEST.
  - **Document Collector (`apiKey`, `merchantAccount`, `pspReference`)**: Reuses the Checkout credential; requires Document Collector API permissions on TEST. `pspReference` must be the PSP reference of an existing TEST payment on that merchant account.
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

Each field is checked only when a test reads it, so you only need the fields for the tests you run (for example, `apiKey` and `merchantAccount` for Checkout). A missing, blank, or non-string field fails with an error naming that field, never its value, before any request is sent. Malformed JSON and LIVE environment settings fail while loading. Unknown fields are ignored.

| Field | Used by |
| --- | --- |
| `company` | Not used yet |
| `merchantAccount` | Checkout, Document Collector |
| `balancePlatform` | Not used yet (Balance Platform) |
| `apiKey` | Checkout, Document Collector |
| `lemApiKey` | Legal Entity Management |
| `bclApiKey` | Not used yet (Balance Platform) |
| `givingCampaignId` | Not used yet (Giving) |
| `legalEntityId` | Legal Entity Management |
| `businessLineId` | Not used yet (Legal Entity Management) |
| `documentId` | Not used yet (Legal Entity Management) |
| `accountHolderId` | Not used yet (Balance Platform) |
| `balanceAccountId` | Not used yet (Balance Platform) |
| `pspReference` | Document Collector |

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
- Uses only the `ADYEN_API_LIBRARIES_INTEGRATION_TEST_CONFIG` secret.
- Uploads JUnit failure reports (`build/integration.xml`) with 7-day retention.

## Side Effects and Cleanup Limits

- Tests create synthetic TEST-environment transactions, payment links, orders, and legal entities using unique references and idempotency keys.
- Document Collector tests upload invoice PDFs for the configured `pspReference`. These uploads cannot be deleted via API.
- Payment-link tests try to expire every link they create, even when the test fails. If expiry fails, the link stays active on TEST until its default expiry.
- Never use real personal data or LIVE credentials.
- Some Adyen TEST resources (such as created legal entities or payment attempts) cannot be hard-deleted via API; tests isolate mutations to test-owned resources and avoid mutating shared fixtures across SDKs.

## Test structure

Shared classes sit at the integration root, tests mirror the production service packages, and JSON resources live in a separate directory:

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

Tests build generated services through the base class's Checkout or LEM configuration helpers. Both configurations always target TEST, with a 30-second request timeout and a 10-second connection timeout.

Offline tests for the configuration loader and base class live in `tests/Unit/IntegrationSupport` and run with the default unit suite.

Failure messages include only safe details: the API name, HTTP status, Adyen error code and type, or a network error category. They never include raw exception messages, request payloads, or credentials.

Extra fields in the config file or secret are ignored.
