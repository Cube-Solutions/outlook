<?php

namespace Oro\Bundle\OutlookBundle\Controller\Api\Rest;

use FOS\RestBundle\Controller\Annotations\Get;
use FOS\RestBundle\Controller\AbstractFOSRestController;
use Nelmio\ApiDocBundle\Annotation\ApiDoc;
use Oro\Bundle\WorkflowBundle\Entity\WorkflowDefinition;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

/**
 * TODO: This controller should be removed with new API implementation.
 */
class WorkflowDefinitionController extends AbstractFOSRestController
{
    /**
     * REST GET item
     *
     * @param WorkflowDefinition $workflowDefinition
     *
     * @ApiDoc(
     *      description="Get workflow definition",
     *      resource=true
     * )
     * @return Response
     */
    public function getAction(WorkflowDefinition $workflowDefinition)
    {
        $this->checkWorkflowDefinitionViewAccess($workflowDefinition);

        return $this->handleView($this->view($workflowDefinition, Response::HTTP_OK));
    }

    /**
     * @param WorkflowDefinition $workflowDefinition
     */
    protected function checkWorkflowDefinitionViewAccess(WorkflowDefinition $workflowDefinition)
    {
        if ($this->isGranted('oro_outlook_integration')
            || $this->isGranted('oro_workflow_definition_view', $workflowDefinition)
        ) {
            return;
        }
        throw new AccessDeniedException();
    }
}
