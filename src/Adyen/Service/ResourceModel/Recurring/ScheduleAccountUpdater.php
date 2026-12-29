<?php


namespace Adyen\Service\ResourceModel\Recurring;

/**
 * @deprecated Please consider using the model based services instead (suffix -Api.php)
 * @see \Adyen\Service\Recurring\RecurringApi
 */
class ScheduleAccountUpdater extends \Adyen\Service\AbstractResource
{
    /**
     * @var string
     */
    protected $endpoint;
    /**
     * ScheduleAccountUpdater constructor.
     *
     * @param \Adyen\Service $service
     */
    public function __construct($service)
    {
        $this->endpoint = $service->getClient()->getConfig()->get('endpoint') .
            '/pal/servlet/Recurring/' . $service->getClient()->getApiRecurringVersion() . '/scheduleAccountUpdater';
        parent::__construct($service, $this->endpoint);
    }
}
