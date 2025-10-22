<?php

namespace Onetoweb\DeliveryMatch\Endpoint\Endpoints;

use Onetoweb\DeliveryMatch\Endpoint\AbstractEndpoint;

/**
 * Shipment Endpoint.
 */
class Shipment extends AbstractEndpoint
{
    /**
     * @param int $id
     * 
     * @return array
     */
    public function getById(int $id): array
    {
        return $this->client->post('/getShipment', [
            'shipment' => [
                'id' => $id
            ]
        ]);
    }
    
    /**
     * @param string $orderNumber
     * 
     * @return array
     */
    public function getByOrderNumber(string $orderNumber): array
    {
        return $this->client->post('/getShipment', [
            'shipment' => [
                'orderNumber' => $orderNumber
            ]
        ]);
    }
    
    /**
     * @param array $data
     * 
     * @return array
     */
    public function list(array $data): array
    {
        return $this->client->post('/getShipments', $data);
    }
    
    /**
     * @param array $data
     * 
     * @return array
     */
    public function create(array $data): array
    {
        return $this->client->post('/insertShipment', $data);
    }
    
    /**
     * @param int $id
     * @param array $data
     * 
     * @return array
     */
    public function update(int $id, array $data): array
    {
        $data['shipment']['id'] = $id;
        
        return $this->client->post('/updateShipment', $data);
    }
    
    /**
     * @param int $id
     * 
     * @return array
     */
    public function status(int $id): array
    {
        return $this->client->post('/getStatus', [
            'shipment' => [
                'id' => $id
            ]
        ]);
    }
    
    /**
     * @param int $shipmentId
     * @param string $methodId
     * 
     * @return array
     */
    public function selectMethod(int $shipmentId, string $methodId): array
    {
        return $this->client->post('/updateShipmentMethod', [
            'shipment' => [
                'id' => $shipmentId
            ],
            'shipmentMethod' => [
                'id' => $methodId
            ]
        ]);
    }
}
