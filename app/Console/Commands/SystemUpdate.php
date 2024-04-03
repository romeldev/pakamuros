<?php

namespace App\Console\Commands;

use App\Services\SystemUpdateService;
use Illuminate\Console\Command;

class SystemUpdate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'system:update';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    protected $systemUpdateService;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
        $this->systemUpdateService = new SystemUpdateService();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $check = $this->systemUpdateService->checkForUpdates();

        // $this->systemUpdateService->update();

        if($check['updated']==false){
            $res = $this->systemUpdateService->update();
            if($res['success']){
                $this->info($res['message']);
            }else {
                $this->error("Error updating system: \n". $res['message']);
            }
        }else {
            $this->info("System already updated");
        }
    }
}
