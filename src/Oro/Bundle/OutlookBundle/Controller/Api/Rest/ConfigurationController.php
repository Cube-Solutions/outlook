<?php

namespace Oro\Bundle\OutlookBundle\Controller\Api\Rest;

use FOS\RestBundle\Controller\AbstractFOSRestController;
use FOS\RestBundle\View\ViewHandlerInterface;
use Oro\Bundle\ConfigBundle\Exception\ItemNotFoundException;
use Oro\Bundle\OutlookBundle\Manager\ConfigApiManager;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

/**
 * TODO: This controller should be removed with new API implementation.
 */
class ConfigurationController extends AbstractFOSRestController
{
    /**
     * Get all configuration data of the specified Outlook section.
     *
     * @param string $path The configuration section path. For example: outlook or outlook/layout
     *
     * @param Request $request
     * @return Response
     */
    public function getAction(Request $request, $path)
    {
        $this->checkConfigurationAccess();

        $manager = $this->get('oro_outlook.config_manager.api');

        try {
            $data = $manager->getData($path, $request->get('scope', 'user'));
        } catch (ItemNotFoundException $e) {
            return $this->handleView($this->view(null, Response::HTTP_NOT_FOUND));
        }

        return $this->handleView(
            $this->view($data, Response::HTTP_OK)
        );
    }

    protected function checkConfigurationAccess()
    {
        if ($this->isGranted('oro_outlook_integration')
            || $this->isGranted('oro_config_system')
        ) {
            return;
        }
        throw new AccessDeniedException();
    }

    /**
     * {@inheritdoc}
     */
    public static function getSubscribedServices(): array
    {
        $subscribedServices = parent::getSubscribedServices();
        $subscribedServices['oro_outlook.config_manager.api'] = ConfigApiManager::class;

        return $subscribedServices;
    }
}
