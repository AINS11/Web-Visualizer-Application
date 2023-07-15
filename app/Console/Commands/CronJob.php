<?php

namespace App\Console\Commands;
use App\Models\Custom_Service_Data_tbl;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CronJob extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:Cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cron Job is here!!!';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {   
        
        $see=file_get_contents('http://localhost/api/Device/Data_info/2/3/1');
        // Log::info($see);
        return Command::SUCCESS;
    }
}
