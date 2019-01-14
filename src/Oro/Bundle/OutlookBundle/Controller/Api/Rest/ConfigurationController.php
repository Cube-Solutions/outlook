<?php

namespace Oro\Bundle\OutlookBundle\Controller\Api\Rest;

use FOS\RestBundle\Controller\Annotations\Get;
use FOS\RestBundle\Controller\Annotations\NamePrefix;
use FOS\RestBundle\Controller\Annotations\RouteResource;
use FOS\RestBundle\Controller\FOSRestController;
use FOS\RestBundle\Util\Codes;
use Oro\Bundle\ConfigBundle\Exception\ItemNotFoundException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

/**
 * TODO: This controller should be removed with new API implementation.
 *
 * @RouteResource("configuration_outlook")
 * @NamePrefix("oro_api_")
 */
class ConfigurationController extends FOSRestController
{
    /**
     * Get all configuration data of the specified Outlook section.
     *
     * @param string $path The configuration section path. For example: outlook or outlook/layout
     *
     * @Get("/configuration/{path}",
     *      requirements={"path"="localization|outlook(\/[\w-]+)*"}
     * )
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
            return $this->handleView($this->view(null, Codes::HTTP_NOT_FOUND));
        }

        return $this->handleView(
            $this->view($data, Codes::HTTP_OK)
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
}
