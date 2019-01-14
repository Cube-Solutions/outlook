<?php

namespace Oro\Bundle\OutlookBundle\Tests\Unit\DependencyInjection;

use Oro\Bundle\OutlookBundle\DependencyInjection\Configuration;
use Symfony\Component\Config\Definition\Processor;

class ConfigurationTest extends \PHPUnit\Framework\TestCase
{
    public function testGetConfigTreeBuilder()
    {
        $config    = new Configuration();
        $processor = new Processor();

        $actualConfiguration = $processor->processConfiguration($config, []);

        $this->assertInternalType('array', $actualConfiguration);
        $this->assertTrue(isset($actualConfiguration['settings']));
        $this->assertNotCount(0, $actualConfiguration['settings']);
    }
}
