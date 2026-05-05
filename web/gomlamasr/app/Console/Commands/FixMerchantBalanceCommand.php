<?php

namespace App\Console\Commands;

use App\Models\Merchant;
use Illuminate\Console\Command;

class FixMerchantBalanceCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix-merchant:balance';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command for fix merchant balance';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $merchants = Merchant::where('id', 351)->pluck('id')->toArray();
         calculate_merchant_balance($merchants);
    }
}
