<?php

use Composer\Autoload\ClassLoader;

/**
 * @var ClassLoader $loader
 */
$loader = require __DIR__ . '/vendor/autoload.php';

// Load the bundle namespace
$loader->addPsr4('Kitest\\', __DIR__ . '/src/Bundle/KitestBundle/');