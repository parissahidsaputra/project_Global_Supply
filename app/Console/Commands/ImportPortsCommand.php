<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Port;
use App\Models\Country;
use Illuminate\Support\Facades\File;

class ImportPortsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ports:import';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import global sea ports from CSV dataset into the database.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('[INFO] Starting Port Import from CSV...');

        $csvPath = base_path('database/data/global_ports.csv');

        if (!File::exists($csvPath)) {
            $this->error('CSV file not found at: ' . $csvPath);
            return;
        }

        $imported = 0;
        $updated  = 0;
        $skipped  = 0;

        // Read CSV
        $file = fopen($csvPath, 'r');
        $headers = fgetcsv($file);

        // Fetch all countries beforehand to optimize queries
        $countries = Country::all()->keyBy('iso2_code');
        
        // Fetch all existing ports to differentiate between Import and Update
        $existingPortCodes = Port::pluck('port_code')->toArray();
        $existingPortCodes = array_flip($existingPortCodes); // For fast lookup O(1)

        while (($row = fgetcsv($file)) !== false) {
            // Map row to associative array based on headers
            $data = array_combine($headers, $row);
            
            $portCode    = $data['port_code'];
            $portName    = $data['port_name'];
            $city        = $data['city'];
            $countryCode = $data['country_code'];
            $latitude    = $data['latitude'];
            $longitude   = $data['longitude'];
            $status      = $data['status'];

            // Validation 1: Coordinates
            if (empty($latitude) || empty($longitude)) {
                $this->warn("[SKIPPED] {$portCode} ({$city}): Invalid coordinates");
                $skipped++;
                continue;
            }

            // Validation 2: Country mapping via ISO2
            if (!$countries->has($countryCode)) {
                $this->warn("[SKIPPED] {$portCode} ({$city}): Country not found");
                $skipped++;
                continue;
            }

            $countryId = $countries[$countryCode]->id;

            // Determine if it will be an update or import
            $isUpdate = isset($existingPortCodes[$portCode]);

            try {
                Port::updateOrCreate(
                    ['port_code' => $portCode],
                    [
                        'country_id' => $countryId,
                        'port_name'  => $portName,
                        'city'       => $city,
                        'latitude'   => $latitude,
                        'longitude'  => $longitude,
                        'status'     => $status,
                    ]
                );

                if ($isUpdate) {
                    $updated++;
                } else {
                    $imported++;
                }
            } catch (\Exception $e) {
                $this->warn("[SKIPPED] {$portCode} ({$city}): " . $e->getMessage());
                $skipped++;
            }
        }

        fclose($file);

        $this->info("\n[DONE] Global Port Import Completed.\n");
        $this->info("Summary:");
        $this->info("- Imported : {$imported}");
        $this->info("- Updated  : {$updated}");
        $this->info("- Skipped  : {$skipped}");
    }
}
