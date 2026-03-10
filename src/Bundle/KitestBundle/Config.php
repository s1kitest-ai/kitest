<?php

namespace Kitest\Bundle\KitestBundle;

use Pimcore\Model\Tool\SettingsStore;

class Config
{
    public static function getConfig()
    {
        return [
            'modules' => [
                'kitest' => [
                    'enabled' => true,
                    'version' => '1.0.0'
                ]
            ]
        ];
    }
}