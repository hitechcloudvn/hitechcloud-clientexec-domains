<?php

declare(strict_types=1);

namespace HiTechCloud\ClientExec\Plugin\Tests;

use HiTechCloud\ClientExec\Testing\RegistrarPluginTestCase;

final class PluginTest extends RegistrarPluginTestCase
{
    protected function pluginClass(): string
    {
        return \PluginHitechcloud::class;
    }
}
