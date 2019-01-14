<?php

namespace Oro\Bundle\OutlookBundle\Api\Processor\GetList;

use Oro\Bundle\ApiBundle\Processor\ListContext;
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
        /** @var ListContext $context */

        /**
         * enabled "Outlook Integration" capability is enough to access to Outlook related configuration
         * filtering of not accessible data is performed during the loading
         * @see Oro\Bundle\ConfigBundle\Api\Processor\GetList\LoadConfigurationSections
         * @see Oro\Bundle\OutlookBundle\Api\Processor\GetList\LoadConfigurationSections
         */
        if ($this->authorizationChecker->isGranted('oro_outlook_integration')) {
            $context->skipGroup('security_check');
        }
    }
}
