<?php

namespace Onetoweb\DeliveryMatch\Endpoint\Endpoints;

use Onetoweb\DeliveryMatch\Endpoint\AbstractEndpoint;

/**
 * Me Endpoint.
 */
class Me extends AbstractEndpoint
{
    /**
     * @return array
     */
    public function isAuthenticated(): array
    {
        return $this->client->post('/me');
    }
}
