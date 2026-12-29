<?php

namespace Adyen\Service\ResourceModel\DisputeService;

use Adyen\Service\AbstractResource;

/**
 * @deprecated Please consider using the model based services instead (suffix -Api.php)
 * @see \Adyen\Service\Disputes\DisputesApi
 */
class DeleteDisputeDefenseDocument extends AbstractResource
{
    /**
     * DeleteDisputeDefenseDocument constructor.
     *
     * @param \Adyen\Service\DisputeService $service
     */
    public function __construct($service)
    {
        parent::__construct($service, $service->getResourceURL('deleteDisputeDefenseDocument'));
    }
}
