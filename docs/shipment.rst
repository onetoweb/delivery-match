.. _top:
.. title:: Shipment

`Back to index <index.rst>`_

========
Shipment
========

.. contents::
    :local:


Get shipment by id
``````````````````

.. code-block:: php
    
    $id = 42;
    $result = $client->shipment->getById($id);


Get shipment by id
``````````````````

.. code-block:: php
    
    $orderNumber = '42';
    $result = $client->shipment->getByOrderNumber($orderNumber);


List shipments
``````````````

.. code-block:: php
    
    $query = [
        'dateFrom' => '20-10-2025',
        'dateTo' => '30-10-2025',
        'status' => 'new',
        'channel' => ''
    ];
    $result = $client->shipment->list($query);


Creat shipment
``````````````

.. code-block:: php
    
    $result = $client->shipment->create([
        'client' => [
            'id' => 42,
            'action' => 'save',
            'method' => 'lowprice',
            'filter' => false,
            'transportlabel' => false,
            'copy' => false,
        ],
        'sender' => [
            'address' => [
                'address1' => 'Address 13',
                'postcode' => '1111AA',
                'city' => 'Amsterdam',
                'country' => 'NL'
            ]
        ],
        'customer' => [
            'address' => [
                'address1' => 'Address 13',
                'postcode' => '1111AA',
                'city' => 'Amsterdam',
                'country' => 'NL'
            ]
        ],
        'shipment' => [
            'status' => 'new',
            'orderNumber' => 'order 42',
            'reference' => 'reference',
            'language' => 'nl',
            'currency' => 'EUR',
            'deliveryDate' => '2025-10-22',
            'deliveryTimeFrom' => '13:11',
            'deliveryTimeTo' => '13:11',
            'inbound' => false,
        ],
        'packages' => [
            'package' => [
                [
                    'weight' => 10,
                    'width' => 10,
                    'length' => 10,
                    'height' => 10,
                    'packageNum' => 1,
                    'description' => 'description',
                ]
            ]
        ],
        'quote' => [
            'product' => [[
                'quantity' => 1,
                'value' => 121,
                'weight' => 10,
                'length' => 10,
                'width' => 10,
                'height' => 10,
                'description' => 'description',
                'packageNum' => 1,
                
            ]]
        ],
        'fragileGoods' => false,
        'dangerousGoods' => false,
        'priceIncl' => 121,
        'priceExcl' => 100,
        'weight' => 10,
    ]);


Update shipment
```````````````

.. code-block:: php
    
    $id = 42;
    $result = $client->shipment->update($id, [
        'client' => [
            'id' => 42,
            'action' => 'save',
            'method' => 'lowprice',
            'filter' => false,
            'transportlabel' => false,
            'copy' => false,
        ],
        'sender' => [
            'address' => [
                'address1' => 'Address 13',
                'postcode' => '1111AA',
                'city' => 'Amsterdam',
                'country' => 'NL'
            ]
        ],
        'customer' => [
            'address' => [
                'address1' => 'Address 13',
                'postcode' => '1111AA',
                'city' => 'Amsterdam',
                'country' => 'NL'
            ]
        ],
        'shipment' => [
            'status' => 'new',
            'orderNumber' => 'order 42',
            'reference' => 'reference',
            'language' => 'nl',
            'currency' => 'EUR',
            'deliveryDate' => '2025-10-22',
            'deliveryTimeFrom' => '13:11',
            'deliveryTimeTo' => '13:11',
            'inbound' => false,
        ],
        'packages' => [
            'package' => [
                [
                    'weight' => 10,
                    'width' => 10,
                    'length' => 10,
                    'height' => 10,
                    'packageNum' => 1,
                    'description' => 'description',
                ]
            ]
        ],
        'quote' => [
            'product' => [[
                'quantity' => 1,
                'value' => 121,
                'weight' => 10,
                'length' => 10,
                'width' => 10,
                'height' => 10,
                'description' => 'description',
                'packageNum' => 1,
                
            ]]
        ],
        'fragileGoods' => false,
        'dangerousGoods' => false,
        'priceIncl' => 121,
        'priceExcl' => 100,
        'weight' => 10,
    ]);


Create shipment example with all possible values
````````````````````````````````````````````````

.. code-block:: php
    
    $result = $client->shipment->create([
        'client' => [
            'id' => 42,
            'channel' => null,
            'callback' => null,
            'action' => 'save',
            'method' => 'lowprice',
            'filter' => false,
            'transportlabel' => false,
            'copy' => false
        ],
        'sender' => [
            'address' => [
                'address1' => 'Address 13',
                'postcode' => '1111AA',
                'city' => 'Amsterdam',
                'country' => 'NL',
                'companyName' => null,
                'street' => null,
                'houseNo' => null,
                'state' => null,
                'zone' => null,
                'name' => null,
                'address2' => null,
                'houseNoExt' => null
            ],
            'contact' => [
                'phoneNumber' => null,
                'email' => null
            ]
        ],
        'customer' => [
            'address' => [
                'address1' => 'Address 1',
                'postcode' => '1111AA',
                'city' => 'Amsterdam',
                'country' => 'NL',
                'companyName' => null,
                'street' => null,
                'houseNo' => null,
                'state' => null,
                'zone' => null,
                'name' => null,
                'address2' => null,
                'houseNoExt' => null
            ],
            'id' => null,
            'billingAddress' => [
                'address1' => 'Address 1',
                'postcode' => '1111AA',
                'city' => 'Amsterdam',
                'country' => 'NL',
                'companyName' => null,
                'street' => null,
                'houseNo' => null,
                'state' => null,
                'zone' => null,
                'name' => null,
                'address2' => null,
                'houseNoExt' => null
            ],
            'contact' => [
                'phoneNumber' => null,
                'email' => null
            ]
        ],
        'shipment' => [
            'id' => null,
            'status' => 'new',
            'orderNumber' => null,
            'reference' => null,
            'language' => 'nl',
            'currency' => 'EUR',
            'firstPickupDate' => '2025-10-21',
            'firstPickupDateTime' => '2025-10-21 13:11',
            'carrier' => null,
            'dropoffId' => null,
            'service' => null,
            'deliveryDate' => '2025-10-21',
            'deliveryTimeFrom' => '13:11',
            'deliveryTimeTo' => '13:11',
            'inbound' => false,
            'incoterm' => null,
            'note' => null,
            'getdiscounts' => false,
            'instructions' => null,
            'printerchannel' => null,
            'labelSequence' => null,
            'endOfShipment' => false,
            'batch' => null,
            'config' => null
        ],
        'packages' => [
            'package' => [
                [
                    'weight' => 100,
                    'width' => 100,
                    'length' => 100,
                    'height' => 100,
                    'packageNum' => 1,
                    'description' => 'description',
                    'warehouse' => 1,
                    'type' => null
                ]
            ]
        ],
        'quote' => [
            'product' => [
                [
                    'quantity' => 1,
                    'value' => 3.14,
                    'weight' => 100,
                    'length' => 100,
                    'width' => 100,
                    'height' => 100,
                    'description' => 'description',
                    'id' => null,
                    'packageNum' => null,
                    'warehouse' => 1,
                    'transportlabel' => false,
                    'location' => null,
                    'content' => null,
                    'SKU' => null,
                    'EAN' => null,
                    'hsCode' => null,
                    'volume' => null,
                    'stock' => true,
                    'stockdate' => '2025-10-21 13:11:24',
                    'countryOfOrigin' => null,
                    'itemGroup' => null,
                    'amountPerPackage' => null,
                    'custom1' => null,
                    'custom2' => null,
                    'custom3' => null,
                    'custom4' => null,
                    'custom5' => null,
                    'custom6' => null,
                    'custom7' => null,
                    'custom8' => null,
                    'custom9' => null,
                    'warehouses' => [
                        [
                            'id' => null,
                            'stockdate' => null
                        ]
                    ],
                    'dangerousGoods' => [
                        'technicalName' => null,
                        'shippingName' => null,
                        'mainDanger' => null,
                        'class' => null,
                        'subclass' => null,
                        'packingGroup' => null,
                        'UN' => null,
                        'UNP' => null,
                        'grossMass' => null,
                        'netMass' => null,
                        'massUnit' => null,
                        'LQ' => null,
                        'NOS' => null,
                        'environmentHazzard' => null,
                        'tunnelCode' => null,
                        'classificationCode' => null,
                        'packingType' => null,
                        'propperties' => null,
                        'labels' => null,
                        'transportCategory' => null
                    ]
                ]
            ]
        ],
        'fragileGoods' => false,
        'dangerousGoods' => false,
        'priceIncl' => 3.14,
        'priceExcl' => 3.14,
        'weight' => 100
    ]);


Get status
``````````

.. code-block:: php
    
    $id = 42;
    $result = $client->shipment->status($id);


Select method
`````````````

.. code-block:: php
    
    $shipmentId = 42;
    $methodId = '42';
    $result = $client->shipment->update($shipmentId, $methodId);


`Back to top <#top>`_