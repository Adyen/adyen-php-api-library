<?php

namespace Adyen;

use Adyen\Exception\AdyenException;

class Region
{
    /**
     * European Union region
    */
    const EU = "eu";
    
    /**
     * Australia region
     */
    const AU = "au";

    /**
     * United States region
     */
    const US = "us";

    /**
     * India region
     */
    const IN = "in";

    /**
     * Asia-Pacific, South East region
     */
    const APSE = "apse";

    /**
     * North East Asia region
     */
    const NEA = "nea";

    /**
     * Live host templates for APIs that have regional live endpoints.
     * The placeholder is replaced with the API host name, for example softposconfig.
     * @var array<string, string>
     */
    const REGIONAL_LIVE_URL_TEMPLATES = [
        self::EU => 'https://%s-live.adyen.com',
        self::AU => 'https://%s-live-au.adyen.com',
        self::US => 'https://%s-live-us.adyen.com',
        self::APSE => 'https://%s-live-apse.adyen.com',
        self::NEA => 'https://%s-live-nea.adyen.com',
    ];

    /**
     * Maps regions to their respective Terminal API endpoints.
     * @var array<string, string>
     */
    const TERMINAL_API_ENDPOINTS_MAPPING = [
        self::EU => Client::ENDPOINT_TERMINAL_CLOUD_LIVE,
        self::AU => Client::ENDPOINT_TERMINAL_CLOUD_AU_LIVE,
        self::US => Client::ENDPOINT_TERMINAL_CLOUD_US_LIVE,
        self::APSE => Client::ENDPOINT_TERMINAL_CLOUD_APSE_LIVE,
        self::NEA => Client::ENDPOINT_TERMINAL_CLOUD_NEA_LIVE,
    ];

    /**
     * Forms the live URL, without an API path, for an API that supports regional hosts.
     *
     * @param string $apiHostName API host name prefix, such as softposconfig
     * @param string|null $region Target region. Defaults to EU when null.
     * @return string
     * @throws AdyenException when the region has no regional live host
     */
    public static function regionalLiveUrl(string $apiHostName, ?string $region): string
    {
        $effectiveRegion = $region ?? self::EU;
        if (!array_key_exists($effectiveRegion, self::REGIONAL_LIVE_URL_TEMPLATES)) {
            throw new AdyenException(
                "Region $effectiveRegion is not supported for $apiHostName"
            );
        }

        return sprintf(self::REGIONAL_LIVE_URL_TEMPLATES[$effectiveRegion], $apiHostName);
    }
}
