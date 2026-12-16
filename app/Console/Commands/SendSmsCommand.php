<?php

namespace App\Console\Commands;
use App\Jobs\SendSmsJob;
use Illuminate\Console\Command;

class SendSmsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:sendsmscommand';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command is used only for send sms';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        SendSmsJob::dispatch();
        return Command::SUCCESS;
    }
}
