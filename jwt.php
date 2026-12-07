<?php

define("JWT_CONFIG", [
    'secret'      => '690da0b77123bce51871f66de96b6d40ad3c9163c0c13920346b7318bd9b7704d6065272f3c7901fa591c8b682f947049e63988bf884cf99d9c73c33f03fd13e',
    'issuer'      => BASE_URI,
    'access_ttl'  => 900,    // 15 minutos
    'refresh_ttl' => 604800, // 7 dias
]);
