<?php

namespace Oro\Bundle\OutlookBundle\Command;

use Oro\Bundle\OutlookBundle\Manager\AddInManager;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class CacheClearCommand extends Command
{
    public function __construct(
        private AddInManager $addInManager
    ) {
        parent::__construct();
    }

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
        $this->addInManager->clearCache();
    }
}
