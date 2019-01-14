<?php

namespace Oro\Bundle\OutlookBundle\Command;

use Oro\Bundle\OutlookBundle\Manager\AddInManager;
use Symfony\Bundle\FrameworkBundle\Command\ContainerAwareCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class CacheClearCommand extends ContainerAwareCommand
{
    /**
     * {@inheritdoc}
     */
    protected function configure()
    {
        $this
            ->setName('oro:outlook:cache:clear')
            ->setDescription('Clears the Outlook Add-In files cache')
            ->setHelp(
                <<<EOF
The <info>%command.name%</info> command clears the Outlook Add-In files cache:

  <info>php %command.full_name% --env=prod</info>
EOF
            );
    }

    /**
     * {@inheritdoc}
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        /** @var AddInManager $addInManager */
        $addInManager = $this->getContainer()->get('oro_outlook.addin_manager');
        $addInManager->clearCache();
    }
}
