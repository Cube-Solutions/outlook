<?php

namespace Oro\Bundle\OutlookBundle\Api\Processor\Get;

use Oro\Bundle\ApiBundle\Processor\SingleItemContext;
use Oro\Component\ChainProcessor\ContextInterface;
use Oro\Component\ChainProcessor\ProcessorInterface;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;

/**
 * Validates whether an access to Outlook related configuration is granted.
 */
class SecurityCheck implements ProcessorInterface
{
    /** @var AuthorizationCheckerInterface */
    protected $authorizationChecker;

    /**
     * @param AuthorizationCheckerInterface $authorizationChecker
     */
    public function __construct(AuthorizationCheckerInterface $authorizationChecker)
    {
        $this->authorizationChecker = $authorizationChecker;
    }

    /**
     * {@inheritdoc}
     */
    public function process(ContextInterface $context)
    {
        /** @var SingleItemContext $context */

        /**
         * enabled "Outlook Integration" capability is enough to access to Outlook related configuration
         */
        if ($this->isOutlookConfiguration($context->getId())
            && $this->authorizationChecker->isGranted('oro_outlook_integration')
        ) {
            $context->skipGroup('security_check');
        }
    }

    /**
     * @param string $sectionId
     *
     * @return bool
     */
    protected function isOutlookConfiguration($sectionId)
    {
        return
            'outlook' === $sectionId
            || 0 === strpos($sectionId, 'outlook.');
    }
}
