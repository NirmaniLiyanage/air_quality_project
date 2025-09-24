<?php

namespace App\Mail;

use App\Exports\WeatherStatusExport;
use App\Models\Device;
use App\Models\WeatherStatus;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelWriter;

class DeviceWarningMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public Device $device;
    public WeatherStatus $status;

    public function __construct(Device $device, WeatherStatus $status)
    {
        $this->device = $device;
        $this->status = $status;
    }

    public function build()
    {
        return $this
            ->subject('⚠️ WARNING: Bad Environmental Status Detected')
            ->view('emails.device_warning');
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address('nirmaniliyanage897@gmail.com', 'Nirmani Liyanage'),
            subject: 'Bad Air Condition',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.device_warning',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */

    public function attachments(): array
    {
        // Use your app timezone (Asia/Colombo) so "today" is correct for you
        $today = now(config('app.timezone'))->toDateString();

        // Build XLSX bytes in-memory from your existing export (today -> today)
        $bytes = Excel::raw(
            new WeatherStatusExport($today, $today),
            ExcelWriter::XLSX
        );

        $filename = "weather-status-{$today}.xlsx";

        return [
            Attachment::fromData(fn() => $bytes, $filename)
                ->withMime('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'),
        ];
    }
}
