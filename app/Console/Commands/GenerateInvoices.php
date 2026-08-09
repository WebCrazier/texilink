<?php

namespace App\Console\Commands;

use App\Models\Association;
use App\Models\Invoice;
use Illuminate\Console\Command;

class GenerateInvoices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generate-invoices';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $feePerVehicle = 30;

        Association::with('vehicles')->each(function ($association) use ($feePerVehicle) {
            $vehicleCount = $association->vehicles->count();
            $totalAmount = $vehicleCount * $feePerVehicle;

            Invoice::create([
                'association_id' => $association->id,
                'amount' => $totalAmount,
                'status' => 'unpaid',
            ]);
        });

        $this->info('Monthly invoices generated successfully.');
    }
}
