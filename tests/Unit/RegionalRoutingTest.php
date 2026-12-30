<?php

namespace Adyen\Tests\Unit;

use Adyen\BaseService;
use Adyen\Configuration;
use Adyen\Environment;
use Adyen\Exception\AdyenException;
use Adyen\Region;
use PHPUnit\Framework\TestCase;

class RegionalRoutingTest extends TestCase
{
    private const SOFTPOS_TEST_URL = 'https://softposconfig-test.adyen.com/softposconfig/v3';

    public static function regionProvider(): array
    {
        return [
            'no region' => [null, ''],
            'EU' => [Region::EU, ''],
            'AU' => [Region::AU, '-au'],
            'US' => [Region::US, '-us'],
            'APSE' => [Region::APSE, '-apse'],
            'NEA' => [Region::NEA, '-nea'],
        ];
    }

    /**
     * @dataProvider regionProvider
     */
    public function testRegionalLiveUrlFormatsHostForRegion(?string $region, string $suffix): void
    {
        self::assertSame(
            "https://softposconfig-live$suffix.adyen.com",
            Region::regionalLiveUrl('softposconfig', $region)
        );
    }

    public function testRegionalLiveUrlRejectsRegionWithoutRegionalHost(): void
    {
        $this->expectException(AdyenException::class);
        $this->expectExceptionMessage('Region in is not supported for softposconfig');

        Region::regionalLiveUrl('softposconfig', Region::IN);
    }

    /**
     * @dataProvider regionProvider
     */
    public function testLiveSoftPosUrlUsesConfiguredRegion(?string $region, string $suffix): void
    {
        $service = $this->createService(Environment::LIVE, $region);

        self::assertSame(
            "https://softposconfig-live$suffix.adyen.com/softposconfig/v3",
            $service->createBaseUrl(self::SOFTPOS_TEST_URL)
        );
        self::assertSame(
            "https://softposconfig-live$suffix.adyen.com",
            $service->createBaseUrl('https://softposconfig-test.adyen.com')
        );
    }

    /**
     * @dataProvider regionProvider
     */
    public function testTestSoftPosUrlIgnoresRegion(?string $region): void
    {
        $service = $this->createService(Environment::TEST, $region);

        self::assertSame(self::SOFTPOS_TEST_URL, $service->createBaseUrl(self::SOFTPOS_TEST_URL));
    }

    public function testRegionCanBeSetThroughConfigurationConstructor(): void
    {
        $config = new Configuration(['region' => Region::NEA]);

        self::assertSame(Region::NEA, $config->getRegion());
    }

    public function testConfigurationRejectsRegionWithoutRegionalHost(): void
    {
        $this->expectException(AdyenException::class);
        $this->expectExceptionMessage('Unsupported region: in');

        (new Configuration())->setRegion(Region::IN);
    }

    public function testConfigurationRejectsUnknownRegion(): void
    {
        $this->expectException(AdyenException::class);

        (new Configuration())->setRegion('INVALID');
    }

    public static function softPosHostProvider(): array
    {
        return [
            'test host' => ['https://softposconfig-test.adyen.com/softposconfig/v3'],
            'live host listed first in the specification' => ['https://softposconfig-live.adyen.com/softposconfig/v3'],
            'regional live host' => ['https://softposconfig-live-au.adyen.com/softposconfig/v3'],
        ];
    }

    /**
     * @dataProvider softPosHostProvider
     */
    public function testSoftPosHostMapsToTestHostInTest(string $url): void
    {
        $service = $this->createService(Environment::TEST, Region::US);

        self::assertSame(self::SOFTPOS_TEST_URL, $service->createBaseUrl($url));
    }

    /**
     * @dataProvider softPosHostProvider
     */
    public function testSoftPosHostMapsToRegionalHostInLive(string $url): void
    {
        $service = $this->createService(Environment::LIVE, Region::US);

        self::assertSame(
            'https://softposconfig-live-us.adyen.com/softposconfig/v3',
            $service->createBaseUrl($url)
        );
    }

    public static function softPosUrlSuffixProvider(): array
    {
        return [
            'port' => [':443/softposconfig/v3'],
            'query' => ['?foo=bar'],
            'fragment' => ['#section'],
        ];
    }

    /**
     * @dataProvider softPosUrlSuffixProvider
     */
    public function testSoftPosHostKeepsUrlSuffix(string $suffix): void
    {
        $service = $this->createService(Environment::LIVE, Region::NEA);

        self::assertSame(
            'https://softposconfig-live-nea.adyen.com' . $suffix,
            $service->createBaseUrl('https://softposconfig-test.adyen.com' . $suffix)
        );
    }

    public static function nonRegionalUrlProvider(): array
    {
        return [
            'management' => [
                'https://management-test.adyen.com/v3',
                'https://management-live.adyen.com/v3',
            ],
            'foreign exchange' => [
                'https://balanceplatform-api-test.adyen.com/fx/api/v1',
                'https://balanceplatform-api-live.adyen.com/fx/api/v1',
            ],
            'softposconfig as a subdomain of another host' => [
                'https://softposconfig-test.adyen.com.example.com/v3',
                'https://softposconfig-live.adyen.com.example.com/v3',
            ],
            'softposconfig with a suffix in the host name' => [
                'https://softposconfig-test.adyen.community/v3',
                'https://softposconfig-live.adyen.community/v3',
            ],
            'softposconfig in a path' => [
                'https://proxy-test.example.com/softposconfig/v3',
                'https://proxy-live.example.com/softposconfig/v3',
            ],
        ];
    }

    /**
     * @dataProvider nonRegionalUrlProvider
     */
    public function testNonRegionalLiveUrlsIgnoreRegion(string $url, string $expected): void
    {
        $service = $this->createService(Environment::LIVE, Region::US);

        self::assertSame($expected, $service->createBaseUrl($url));
    }

    private function createService(string $environment, ?string $region): BaseService
    {
        $config = new Configuration();
        $config->setAdyenApiKey('MockAPIKey');
        $config->setEnvironment($environment);
        $config->setRegion($region);

        return new BaseService($config);
    }
}
