<?php

namespace Oro\Bundle\OutlookBundle\Tests\Unit\Api\Processor\GetList;

use Oro\Bundle\ApiBundle\Tests\Unit\Processor\GetList\GetListProcessorTestCase;
use Oro\Bundle\OutlookBundle\Api\Processor\GetList\SecurityCheck;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;

class SecurityCheckTest extends GetListProcessorTestCase
{
    /** @var \PHPUnit\Framework\MockObject\MockObject */
    protected $authorizationChecker;

    /** @var SecurityCheck */
    protected $processor;

    public function setUp()
    {
        parent::setUp();

        $this->authorizationChecker = $this->createMock(AuthorizationCheckerInterface::class);

        $this->processor = new SecurityCheck($this->authorizationChecker);
    }

    public function testProcessWhenAccessIsDenied()
    {
        $this->authorizationChecker->expects($this->once())
            ->method('isGranted')
            ->with('oro_outlook_integration')
            ->willReturn(false);

        $this->processor->process($this->context);

        $this->assertEquals([], $this->context->getSkippedGroups());
    }

    public function testProcessWhenAccessIsGranted()
    {
        $this->authorizationChecker->expects($this->once())
            ->method('isGranted')
            ->with('oro_outlook_integration')
            ->willReturn(true);

        $this->processor->process($this->context);

        $this->assertEquals(['security_check'], $this->context->getSkippedGroups());
    }
}
