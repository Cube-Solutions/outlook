<?php

namespace Oro\Bundle\OutlookBundle\Tests\Unit\Api\Processor\Get;

use Oro\Bundle\ApiBundle\Tests\Unit\Processor\Get\GetProcessorTestCase;
use Oro\Bundle\OutlookBundle\Api\Processor\Get\SecurityCheck;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;

class SecurityCheckTest extends GetProcessorTestCase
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

    public function testProcessForNotOutlookSection()
    {
        $this->authorizationChecker->expects($this->never())
            ->method('isGranted');

        $this->context->setId('test');
        $this->processor->process($this->context);

        $this->assertEquals([], $this->context->getSkippedGroups());
    }

    /**
     * @dataProvider outlookSectionsProvider
     */
    public function testProcessForOutlookSectionWhenAccessIsDenied($sectionId)
    {
        $this->authorizationChecker->expects($this->once())
            ->method('isGranted')
            ->with('oro_outlook_integration')
            ->willReturn(false);

        $this->context->setId($sectionId);
        $this->processor->process($this->context);

        $this->assertEquals([], $this->context->getSkippedGroups());
    }

    /**
     * @dataProvider outlookSectionsProvider
     */
    public function testProcessForOutlookSectionWhenAccessIsGranted($sectionId)
    {
        $this->authorizationChecker->expects($this->once())
            ->method('isGranted')
            ->with('oro_outlook_integration')
            ->willReturn(true);

        $this->context->setId($sectionId);
        $this->processor->process($this->context);

        $this->assertEquals(['security_check'], $this->context->getSkippedGroups());
    }

    public function outlookSectionsProvider()
    {
        return [
            ['outlook'],
            ['outlook.sub-section'],
        ];
    }
}
