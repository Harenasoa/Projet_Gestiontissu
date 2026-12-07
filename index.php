<?php

require 'vendor/autoload.php';

Flight::route('/', function() {
    echo 'GestionTissus fonctionne !';
});

Flight::start();