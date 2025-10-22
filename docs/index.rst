.. title:: Index

Index
=====

.. contents::
    :local:

===========
Basic Usage
===========

Setup

.. code-block:: php
    
    require 'vendor/autoload.php';
    
    use Onetoweb\DeliveryMatch\Client;
    
    // param
    $apiKey = 'api_key';
    $clientId = 42;
    $testModus = true;
    
    // setup client
    $client = new Client($apiKey, $clientId, $testModus);


========
Examples
========

* `Shipment <shipment.rst>`_
* `Me <me.rst>`_
