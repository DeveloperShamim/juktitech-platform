<?php

namespace Tests\Feature\Admin;

use App\Console\Commands\ImportApplicationsCommand;
use App\Models\CampaignApplication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImportApplicationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_saved_applications_are_imported_once_and_the_file_is_kept(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put(ImportApplicationsCommand::FILE, implode("\n", [
            json_encode(['reference' => 'FW-261112-AAAAA', 'submitted_at' => '2026-11-12T07:47:54+00:00', 'locale' => 'bn', 'status' => 'pending',
                'name' => 'পরীক্ষা', 'business_name' => 'Test Store', 'phone' => '01700000000', 'email' => null,
                'business_type' => 'retail', 'requirements' => 'A five page website for my shop.', 'message' => null], JSON_UNESCAPED_UNICODE),
            'not json',
        ]));

        $this->artisan('jukti:import-applications')->assertSuccessful();

        $application = CampaignApplication::sole();
        $this->assertSame('FW-261112-AAAAA', $application->reference);
        $this->assertSame('পরীক্ষা', $application->name);
        $this->assertSame('2026-11-12 07:47:54', $application->created_at->utc()->format('Y-m-d H:i:s'));
        Storage::disk('local')->assertMissing(ImportApplicationsCommand::FILE);
        $this->assertCount(1, Storage::disk('local')->files());

        // Running it again (for example after restoring the file) never creates duplicates.
        Storage::disk('local')->put(ImportApplicationsCommand::FILE, json_encode(['reference' => 'FW-261112-AAAAA', 'name' => 'x']));
        $this->artisan('jukti:import-applications')->assertSuccessful();
        $this->assertSame(1, CampaignApplication::count());
    }

    public function test_nothing_happens_without_a_saved_file(): void
    {
        Storage::fake('local');

        $this->artisan('jukti:import-applications')->assertSuccessful();
        $this->assertSame(0, CampaignApplication::count());
    }
}
