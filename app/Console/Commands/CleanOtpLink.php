<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\OtpLink;
use Illuminate\Console\Command;

class CleanOtpLink extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'otpLink:clean';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean Otp Link database, remove all old otps that is expired or used.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $otps = OtpLink::where('expired_at', '<', Carbon::now())->delete();

            $this->info("Found {$otps} expired otps.");
            $this->info($otps ? "Expired tokens deleted" : "No tokens were deleted");
        } catch (\Exception $e) {
            $this->error("Error:: {$e->getMessage()}");
        }

        return 0;
    }
}
