<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

// Load the module under test. bd.php only defines constants and functions on
// include, so it is safe to pull in here for the whole test suite.
require_once __DIR__ . '/../Ejemplo_login/bd.php';
