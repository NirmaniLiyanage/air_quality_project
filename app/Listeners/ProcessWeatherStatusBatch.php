<?php

namespace App\Listeners;

use App\Enums\WeatherStatusEnum;
use App\Events\WeatherStatusBatchCreated;
use App\Mail\DeviceWarningMail;
use App\Models\WeatherStatus;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ProcessWeatherStatusBatch
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(WeatherStatusBatchCreated $event): void
    {
        Log::info('ProcessWeatherStatusBatch listener triggered for WeatherStatus IDs: ' . implode(',', $event->ids));

        $statuses = WeatherStatus::with('device.responsibleUsers')
            ->whereIn('id', $event->ids)
            ->get();

        foreach ($statuses as $status) {
            if ($status->overall_status !== WeatherStatusEnum::BAD) {
                continue;
            }

            $device = $status->device;

            $emails = [];

            if (!$device) {
                Log::warning("WeatherStatus {$status->id} has no device.");
                continue;
            }else{

                $emails = $device->responsibleUsers->pluck('email')->toArray();
            }

            // foreach ($device->responsibleUsers as $user) {
            //     if ($user->email) {
            //         \Log::info("Queueing DeviceWarningMail to {$user->email} for device {$device->id} and status {$status->id}");
            //         Mail::to($user->email)
            //             ->queue(new DeviceWarningMail($device, $status));
            //     }
            // }

            Mail::to($emails)->send(new DeviceWarningMail($device, $status));

            // try {
            //     Mail::to('your@email.com')->send(new DeviceWarningMail($device, $status));
            //     Log::info("Mail sent to {} successfully.");
            // } catch (\Throwable $e) {
            //     Log::error("Failed to send mail: " . $e->getMessage());
            // }
        }
    }
}
