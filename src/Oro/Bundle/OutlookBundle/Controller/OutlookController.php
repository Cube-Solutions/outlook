<?php

namespace Oro\Bundle\OutlookBundle\Controller;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;

#[\Symfony\Component\Routing\Attribute\Route(path: "/outlook")]
class OutlookController extends AbstractController
{
    /**
     * @return Response
     */
    #[\Symfony\Component\Routing\Attribute\Route(path: '/download_addin', name: 'oro_outlook_download_addin')]
    #[Template]
    public function downloadAddinAction()
    {
        return [
            'files' => $this->getFiles()
        ];
    }

    /**
     * @return array
     */
    protected function getFiles()
    {
        $result = [];
        $files = $this->get('oro_outlook.addin_manager')->getFiles();
        foreach ($files as $file) {
            $item = ['url' => $file['url']];
            if (!empty($file['doc_url'])) {
                $item['doc_url'] = $file['doc_url'];
            }
            $result[$file['name']] = $item;
        }

        return $result;
    }
}
