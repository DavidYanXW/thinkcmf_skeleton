<?php

namespace app\command;

use think\console\Command;
use think\console\Input;
use think\console\Output;

class Test extends Command
{

    protected function configure()
    {
        $this->setName('job')->setDescription('任务');
    }

    protected function execute(Input $input, Output $output)
    {
        echo 'job run success';
        return;
    }
}
    
    
