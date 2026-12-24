<?php

namespace App\Console\Commands;

use App\Models\CampaignApplication;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

/**
 * Moves campaign applications saved in storage/app/private/campaign-applications.jsonl
 * (before the database existed) into the campaign_applications table.
 * Safe to run more than once: applications already imported are skipped by reference.
 */
class ImportApplicationsCommand extends Command
{
    public const FILE = 'campaign-applications.jsonl';

    protected $signature = 'jukti:import-applications';

    protected $description = 'Import Free Website applications saved to file before the database was set up';

    public function handle(): int
    {
        $disk = Storage::disk('local');

        if (! $disk->exists(self::FILE)) {
            $this->components->info('No saved applications file found. Nothing to import.');

            return self::SUCCESS;
        }

        $imported = 0;
        $skipped = 0;

        foreach (preg_split('/\R/', trim($disk->get(self::FILE))) as $line) {
            $row = json_decode($line, true);

            if (! is_array($row) || empty($row['reference']) || empty($row['name'])) {
                $skipped++;

                continue;
            }

            if (CampaignApplication::withTrashed()->where('reference', $row['reference'])->exists()) {
                $skipped++;

                continue;
            }

            $application = new CampaignApplication([
                'reference' => $row['reference'],
                'name' => $row['name'],
                'business_name' => $row['business_name'] ?? '',
                'phone' => $row['phone'] ?? '',
                'email' => $row['email'] ?? null,
                'business_type' => $row['business_type'] ?? 'other',
                'requirements' => $row['requirements'] ?? '',
                'message' => $row['message'] ?? null,
                'locale' => $row['locale'] ?? 'bn',
            ]);
            $application->created_at = $row['submitted_at'] ?? now();
            $application->save();
            $imported++;
        }

        // Keep the original file, renamed, so nothing is ever lost.
        if ($imported > 0) {
            $disk->move(self::FILE, 'campaign-applications-imported-'.now()->format('Ymd-His').'.jsonl');
        }

        $this->components->info("Imported {$imported} application(s). Skipped {$skipped}.");

        return self::SUCCESS;
    }
}
