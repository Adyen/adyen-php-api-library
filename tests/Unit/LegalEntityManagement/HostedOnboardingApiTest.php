<?php

namespace Adyen\Tests\Unit\LegalEntityManagement;

use Adyen\Exception\AdyenException;
use Adyen\Model\LegalEntityManagement\OnboardingLink;
use Adyen\Model\LegalEntityManagement\OnboardingLinkInfo;
use Adyen\Model\LegalEntityManagement\OnboardingTheme;
use Adyen\Model\LegalEntityManagement\OnboardingThemes;
use Adyen\Service\LegalEntityManagement\HostedOnboardingApi;
use Adyen\Tests\Unit\BaseTest;
use DateTime;
use GuzzleHttp\Promise\PromiseInterface;

class HostedOnboardingApiTest extends BaseTest
{
    /**
     * @dataProvider successGetLinkToAdyenhostedOnboardingPageProvider
     */
    public function testGetLinkToAdyenhostedOnboardingPageSendsExpectedUrlOnTest(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new HostedOnboardingApi($this->createConfiguration(), $client);

        $service->getLinkToAdyenhostedOnboardingPage(
            'LE123',
            new OnboardingLinkInfo($this->getLinkToAdyenhostedOnboardingPageRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/legalEntities/LE123/onboardingLinks',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetLinkToAdyenhostedOnboardingPageProvider
     */
    public function testGetLinkToAdyenhostedOnboardingPageSendsExpectedUrlOnLive(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new HostedOnboardingApi($this->createLiveConfiguration(), $client);

        $service->getLinkToAdyenhostedOnboardingPage(
            'LE123',
            new OnboardingLinkInfo($this->getLinkToAdyenhostedOnboardingPageRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/legalEntities/LE123/onboardingLinks',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetLinkToAdyenhostedOnboardingPageProvider
     */
    public function testGetLinkToAdyenhostedOnboardingPageSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new HostedOnboardingApi($this->createConfiguration(), $client);

        $request = (new OnboardingLinkInfo())
            ->setLocale('en-US')
            ->setRedirectUrl('https://merchant.example.com/return');

        $response = $service->getLinkToAdyenhostedOnboardingPage('LE123', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->getLinkToAdyenhostedOnboardingPageRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertOnboardingLinkResponse($response);
    }

    /**
     * @dataProvider successGetLinkToAdyenhostedOnboardingPageProvider
     */
    public function testGetLinkToAdyenhostedOnboardingPageSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new HostedOnboardingApi($this->createConfiguration(), $client);

        $params = $this->getLinkToAdyenhostedOnboardingPageRequestData();
        $response = $service->getLinkToAdyenhostedOnboardingPage('LE123', new OnboardingLinkInfo($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->getLinkToAdyenhostedOnboardingPageRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertOnboardingLinkArray($response);
    }

    /**
     * @dataProvider successGetLinkToAdyenhostedOnboardingPageProvider
     */
    public function testGetLinkToAdyenhostedOnboardingPageSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new HostedOnboardingApi($this->createConfiguration(), $client);

        $response = $service->getLinkToAdyenhostedOnboardingPage(
            'LE123',
            new OnboardingLinkInfo($this->getLinkToAdyenhostedOnboardingPageRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertOnboardingLinkArray($resultArray);
    }

    /**
     * @dataProvider successGetLinkToAdyenhostedOnboardingPageProvider
     */
    public function testGetLinkToAdyenhostedOnboardingPageSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new HostedOnboardingApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getLinkToAdyenhostedOnboardingPageWithHttpInfo(
            'LE123',
            new OnboardingLinkInfo($this->getLinkToAdyenhostedOnboardingPageRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertOnboardingLinkResponse($response);
    }

    /**
     * @dataProvider successGetLinkToAdyenhostedOnboardingPageProvider
     */
    public function testGetLinkToAdyenhostedOnboardingPageAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new HostedOnboardingApi($this->createConfiguration(), $client);

        $promise = $service->getLinkToAdyenhostedOnboardingPageAsync(
            'LE123',
            new OnboardingLinkInfo($this->getLinkToAdyenhostedOnboardingPageRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertOnboardingLinkResponse($response);
    }

    /**
     * @dataProvider successGetLinkToAdyenhostedOnboardingPageProvider
     */
    public function testGetLinkToAdyenhostedOnboardingPageAsyncSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new HostedOnboardingApi($this->createConfiguration(), $client);

        $promise = $service->getLinkToAdyenhostedOnboardingPageAsyncWithHttpInfo(
            'LE123',
            new OnboardingLinkInfo($this->getLinkToAdyenhostedOnboardingPageRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertOnboardingLinkResponse($response);
    }

    public function testGetLinkToAdyenhostedOnboardingPageOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new HostedOnboardingApi($this->createConfiguration(), $client);

        try {
            $service->getLinkToAdyenhostedOnboardingPage(
                'LE123',
                new OnboardingLinkInfo($this->getLinkToAdyenhostedOnboardingPageRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetLinkToAdyenhostedOnboardingPageAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new HostedOnboardingApi($this->createConfiguration(), $client);

        try {
            $service->getLinkToAdyenhostedOnboardingPageAsync(
                'LE123',
                new OnboardingLinkInfo($this->getLinkToAdyenhostedOnboardingPageRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetLinkToAdyenhostedOnboardingPageProvider(): array
    {
        return [
            ['tests/Resources/LegalEntityManagement/onboarding-link-success.json', 200],
        ];
    }

    private function getLinkToAdyenhostedOnboardingPageRequestData(): array
    {
        return [
            'locale' => 'en-US',
            'redirectUrl' => 'https://merchant.example.com/return',
        ];
    }

    /**
     * @dataProvider successGetOnboardingLinkThemeProvider
     */
    public function testGetOnboardingLinkThemeSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new HostedOnboardingApi($this->createConfiguration(), $client);

        $service->getOnboardingLinkTheme('LE123');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/themes/LE123',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetOnboardingLinkThemeProvider
     */
    public function testGetOnboardingLinkThemeSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new HostedOnboardingApi($this->createLiveConfiguration(), $client);

        $service->getOnboardingLinkTheme('LE123');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/themes/LE123',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetOnboardingLinkThemeProvider
     */
    public function testGetOnboardingLinkThemeSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new HostedOnboardingApi($this->createConfiguration(), $client);

        $response = $service->getOnboardingLinkTheme('LE123');
        $this->assertOnboardingThemeResponse($response);
        $this->assertOnboardingThemeArray($response);
    }

    /**
     * @dataProvider successGetOnboardingLinkThemeProvider
     */
    public function testGetOnboardingLinkThemeSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new HostedOnboardingApi($this->createConfiguration(), $client);

        $response = $service->getOnboardingLinkTheme('LE123');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertOnboardingThemeArray($resultArray);
    }

    /**
     * @dataProvider successGetOnboardingLinkThemeProvider
     */
    public function testGetOnboardingLinkThemeSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new HostedOnboardingApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getOnboardingLinkThemeWithHttpInfo('LE123');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertOnboardingThemeResponse($response);
    }

    /**
     * @dataProvider successGetOnboardingLinkThemeProvider
     */
    public function testGetOnboardingLinkThemeAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new HostedOnboardingApi($this->createConfiguration(), $client);

        $promise = $service->getOnboardingLinkThemeAsync('LE123');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertOnboardingThemeResponse($response);
    }

    public function testGetOnboardingLinkThemeOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new HostedOnboardingApi($this->createConfiguration(), $client);

        try {
            $service->getOnboardingLinkTheme('LE123');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetOnboardingLinkThemeAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new HostedOnboardingApi($this->createConfiguration(), $client);

        try {
            $service->getOnboardingLinkThemeAsync('LE123')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetOnboardingLinkThemeProvider(): array
    {
        return [
            ['tests/Resources/LegalEntityManagement/onboarding-theme-success.json', 200],
        ];
    }

    /**
     * @dataProvider successListHostedOnboardingPageThemesProvider
     */
    public function testListHostedOnboardingPageThemesSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new HostedOnboardingApi($this->createConfiguration(), $client);

        $service->listHostedOnboardingPageThemes();

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/themes',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListHostedOnboardingPageThemesProvider
     */
    public function testListHostedOnboardingPageThemesSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new HostedOnboardingApi($this->createLiveConfiguration(), $client);

        $service->listHostedOnboardingPageThemes();

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/themes',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListHostedOnboardingPageThemesProvider
     */
    public function testListHostedOnboardingPageThemesSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new HostedOnboardingApi($this->createConfiguration(), $client);

        $response = $service->listHostedOnboardingPageThemes();
        $this->assertOnboardingThemesResponse($response);
        $this->assertOnboardingThemesArray($response);
    }

    /**
     * @dataProvider successListHostedOnboardingPageThemesProvider
     */
    public function testListHostedOnboardingPageThemesSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new HostedOnboardingApi($this->createConfiguration(), $client);

        $response = $service->listHostedOnboardingPageThemes();

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertOnboardingThemesArray($resultArray);
    }

    /**
     * @dataProvider successListHostedOnboardingPageThemesProvider
     */
    public function testListHostedOnboardingPageThemesSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new HostedOnboardingApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->listHostedOnboardingPageThemesWithHttpInfo();

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertOnboardingThemesResponse($response);
    }

    /**
     * @dataProvider successListHostedOnboardingPageThemesProvider
     */
    public function testListHostedOnboardingPageThemesAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new HostedOnboardingApi($this->createConfiguration(), $client);

        $promise = $service->listHostedOnboardingPageThemesAsync();

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertOnboardingThemesResponse($response);
    }

    public function testListHostedOnboardingPageThemesOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new HostedOnboardingApi($this->createConfiguration(), $client);

        try {
            $service->listHostedOnboardingPageThemes();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testListHostedOnboardingPageThemesAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new HostedOnboardingApi($this->createConfiguration(), $client);

        try {
            $service->listHostedOnboardingPageThemesAsync()->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successListHostedOnboardingPageThemesProvider(): array
    {
        return [
            ['tests/Resources/LegalEntityManagement/onboarding-themes-success.json', 200],
        ];
    }

    private function assertOnboardingLinkResponse(OnboardingLink $response): void
    {
        self::assertInstanceOf(OnboardingLink::class, $response);
        self::assertSame('https://onboarding.example.com/session', $response->getUrl());
    }

    private function assertOnboardingLinkArray(array|OnboardingLink $response): void
    {
        self::assertSame('https://onboarding.example.com/session', $response['url']);
    }

    private function assertOnboardingThemeResponse(OnboardingTheme $response): void
    {
        self::assertInstanceOf(OnboardingTheme::class, $response);
        self::assertSame('THEME_01', $response->getId());
        self::assertSame('Merchant onboarding', $response->getDescription());
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $response->getCreatedAt());
        self::assertEquals(new DateTime('2026-01-25T14:59:11+01:00'), $response->getUpdatedAt());
        $properties = $response->getProperties();
        self::assertCount(2, $properties);
        self::assertSame('#ffffff', $properties['backgroundColor']);
        self::assertSame('#000000', $properties['textColor']);
    }

    private function assertOnboardingThemeArray(array|OnboardingTheme $response): void
    {
        self::assertSame('THEME_01', $response['id']);
        self::assertSame('Merchant onboarding', $response['description']);
        $properties = $response['properties'];
        self::assertCount(2, $properties);
        self::assertSame('#ffffff', $properties['backgroundColor']);
        self::assertSame('#000000', $properties['textColor']);

        if (is_array($response)) {
            self::assertSame('2026-01-24T14:59:11+01:00', $response['createdAt']);
            self::assertSame('2026-01-25T14:59:11+01:00', $response['updatedAt']);
        } else {
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $response['createdAt']);
            self::assertEquals(new DateTime('2026-01-25T14:59:11+01:00'), $response['updatedAt']);
        }
    }

    private function assertOnboardingThemesResponse(OnboardingThemes $response): void
    {
        self::assertInstanceOf(OnboardingThemes::class, $response);
        $themes = $response->getThemes();
        self::assertCount(1, $themes);
        $theme = $themes[0];
        self::assertInstanceOf(OnboardingTheme::class, $theme);
        self::assertSame('THEME_01', $theme->getId());
        self::assertSame('Merchant onboarding', $theme->getDescription());
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $theme->getCreatedAt());
        self::assertEquals(new DateTime('2026-01-25T14:59:11+01:00'), $theme->getUpdatedAt());
        $properties = $theme->getProperties();
        self::assertCount(2, $properties);
        self::assertSame('#ffffff', $properties['backgroundColor']);
        self::assertSame('#000000', $properties['textColor']);
        self::assertSame('https://kyc-test.adyen.com/lem/v4/themes?cursor=next', $response->getNext());
        self::assertSame('https://kyc-test.adyen.com/lem/v4/themes?cursor=previous', $response->getPrevious());
    }

    private function assertOnboardingThemesArray(array|OnboardingThemes $response): void
    {
        $themes = $response['themes'];
        self::assertCount(1, $themes);
        $theme = $themes[0];
        self::assertSame('THEME_01', $theme['id']);
        self::assertSame('Merchant onboarding', $theme['description']);
        $properties = $theme['properties'];
        self::assertCount(2, $properties);
        self::assertSame('#ffffff', $properties['backgroundColor']);
        self::assertSame('#000000', $properties['textColor']);
        self::assertSame('https://kyc-test.adyen.com/lem/v4/themes?cursor=next', $response['next']);
        self::assertSame('https://kyc-test.adyen.com/lem/v4/themes?cursor=previous', $response['previous']);

        if (is_array($response)) {
            self::assertSame('2026-01-24T14:59:11+01:00', $theme['createdAt']);
            self::assertSame('2026-01-25T14:59:11+01:00', $theme['updatedAt']);
        } else {
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $theme['createdAt']);
            self::assertEquals(new DateTime('2026-01-25T14:59:11+01:00'), $theme['updatedAt']);
        }
    }

    private function assertForbiddenException(AdyenException $exception): void
    {
        self::assertSame(403, $exception->getStatusCode());
        self::assertSame('Forbidden: Insufficient permissions', $exception->getMessage());
        self::assertNotNull($exception->getError());
        self::assertSame('010', $exception->getError()->getErrorCode());
        self::assertSame('https://docs.adyen.com/errors/forbidden', $exception->getError()->getErrorType());
    }
}
