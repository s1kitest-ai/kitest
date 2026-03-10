<?php

namespace Kitest\Bundle\KitestBundle;

use Pimcore\Bundle\KernelBundle\Bundle;

class KitestBundle extends Bundle
{
    public function getPath(): string
    {
        return \dirname(__FILE__);
    }
}