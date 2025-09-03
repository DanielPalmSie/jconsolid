<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Service Authentication Token
    |--------------------------------------------------------------------------
    |
    | This token is used for service-to-service authentication between backoffice and microservices.
    |
    */

    'service_token' => env('SERVICE_TOKEN', 'default-local-token'),

];
