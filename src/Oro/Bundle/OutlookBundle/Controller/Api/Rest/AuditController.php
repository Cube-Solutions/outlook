<?php

namespace Oro\Bundle\OutlookBundle\Controller\Api\Rest;

use FOS\RestBundle\Controller\Annotations\QueryParam;
use FOS\RestBundle\Routing\ClassResourceInterface;
use FOS\RestBundle\View\ViewHandlerInterface;
use Nelmio\ApiDocBundle\Annotation\ApiDoc;
use Oro\Bundle\DataAuditBundle\Model\FieldsTransformer;
use Oro\Bundle\DataAuditBundle\Entity\Audit;
use Oro\Bundle\EntityBundle\Tools\EntityClassNameHelper;
use Oro\Bundle\SoapBundle\Controller\Api\Rest\RestGetController;
use Oro\Bundle\SoapBundle\Entity\Manager\ApiEntityManager;
use Oro\Bundle\SoapBundle\Handler\DelegateIncludeHandler;
use Oro\Bundle\SoapBundle\Request\Parameters\Filter\EntityClassParameterFilter;
use Oro\Bundle\SoapBundle\Request\Parameters\Filter\HttpDateTimeParameterFilter;
use Oro\Bundle\SoapBundle\Request\Parameters\Filter\IdentifierToReferenceFilter;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

/**
 * This controller should be removed with new API implementation.
 */
class AuditController extends RestGetController
{
    public function __construct(
        private ApiEntityManager $apiEntityManager
    ) {
    }

    /**
     * Get list of audit logs
     *
     * @QueryParam(
     *      name="page",
     *      requirements="\d+",
     *      nullable=true,
     *      description="Page number, starting from 1. Defaults to 1."
     * )
     * @QueryParam(
     *      name="limit",
     *      requirements="\d+",
     *      nullable=true,
     *      description="Number of items per page. defaults to 10."
     * )
     * @QueryParam(
     *     name="loggedAt",
     *     requirements="\d{4}(-\d{2}(-\d{2}([T ]\d{2}:\d{2}(:\d{2}(\.\d+)?)?(Z|([-+]\d{2}(:?\d{2})?))?)?)?)?",
     *     nullable=true,
     *     description="Date in RFC 3339 format. For example: 2009-11-05T13:15:30Z, 2008-07-01T22:35:17+08:00"
     * )
     * @QueryParam(
     *     name="action",
     *     requirements="create|update|remove",
     *     nullable=true,
     *     description="Logged action name"
     * )
     * @QueryParam(
     *     name="user",
     *     requirements="\d+",
     *     nullable=true,
     *     description="ID of User who has performed action"
     * )
     * @QueryParam(
     *     name="objectClass",
     *     requirements="\w+",
     *     nullable=true,
     *     description="Entity full class name; backslashes (\) should be replaced with underscore (_)."
     * )
     *
     * @ApiDoc(
     *  description="Get list of all logged entities",
     *  resource=true
     * )
     * @param Request $request
     * @return Response
     */
    public function cgetAction(Request $request)
    {
        $this->checkAuditAccess();

        $page = (int)$request->get('page', 1);
        $limit = (int)$request->get('limit', self::ITEMS_PER_PAGE);
        $filterParameters = [
            'loggedAt'    => new HttpDateTimeParameterFilter(),
            'user'        => new IdentifierToReferenceFilter($this->getDoctrine(), 'OroUserBundle:User'),
            'objectClass' => new EntityClassParameterFilter($this->get('oro_entity.entity_class_name_helper'))
        ];

        $criteria = $this->getFilterCriteria($this->getSupportedQueryParameters('cgetAction'), $filterParameters);

        return $this->handleGetListRequest($page, $limit, $criteria);
    }

    /**
     * {@inheritdoc}
     */
    public function getManager()
    {
        return $this->apiEntityManager;
    }

    protected function checkAuditAccess()
    {
        if ($this->isGranted('oro_outlook_integration')
            || $this->isGranted('oro_dataaudit_view')
        ) {
            return;
        }
        throw new AccessDeniedException();
    }

    /**
     * {@inheritdoc}
     */
    protected function getPreparedItem($entity, $resultFields = [])
    {
        /** @var Audit $entity */
        $result = parent::getPreparedItem($entity, $resultFields);

        // process relations
        $result['user'] = $entity->getUser() ? $entity->getUser()->getId() : null;

        // prevent BC breaks
        // @deprecated since 1.4.1
        $result['object_class'] = $result['objectClass'];
        $result['object_name']  = $result['objectName'];
        $result['username']     = $entity->getUser() ? $entity->getUser()->getUsername() : null;

        unset($result['fields']);
        $result['data'] = $this->get('oro_dataaudit.model.fields_transformer')->getCollectionData($entity->getFields());

        return $result;
    }

    /**
     * {@inheritdoc}
     */
    public static function getSubscribedServices(): array
    {
        $subscribedServices = parent::getSubscribedServices();
        $subscribedServices['oro_entity.entity_class_name_helper'] = EntityClassNameHelper::class;
        $subscribedServices['oro_dataaudit.model.fields_transformer'] = FieldsTransformer::class;
        $subscribedServices['oro_soap.handler.include'] = DelegateIncludeHandler::class;

        return $subscribedServices;
    }
}
