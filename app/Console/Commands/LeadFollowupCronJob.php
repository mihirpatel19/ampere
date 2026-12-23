<?php

namespace App\Console\Commands;

use App\Http\Controllers\CommonFunctions;
use App\Models\Lead;
use App\Models\LeadFollowup;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class LeadFollowupCronJob extends Command
{
    use CommonFunctions;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send:lead-followup
        {--date= : Run as if today were this date (Y-m-d), e.g. to redo a missed day}
        {--dry-run : List the messages without sending them}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send follow-up Meta templates to leads N days after they were added (config/lead_followup.php)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = $this->option('date')
            ? Carbon::createFromFormat('Y-m-d', $this->option('date'))->startOfDay()
            : Carbon::today();

        foreach (config('lead_followup.days') as $day => $settings) {
            $this->sendForDay((int) $day, $settings, $today->copy()->subDays((int) $day));
        }

        return self::SUCCESS;
    }

    private function sendForDay(int $day, array $settings, Carbon $leadDate): void
    {
        $leads = Lead::whereBetween('created_at', [$leadDate, $leadDate->copy()->endOfDay()])
            ->whereNotNull('mobile')
            ->where('mobile', '!=', '')
            ->orderBy('id')
            ->get()
            ->unique('mobile');

        $counts = ['sent' => 0, 'failed' => 0, 'already sent' => 0, 'no template' => 0];

        foreach ($leads as $lead) {
            $language = (int) $lead->language_type === 2 ? 'gujarati' : 'english';
            $template = $settings['template'][$language] ?? null;

            if (!$template) {
                $counts['no template']++;
                continue;
            }

            if ($this->option('dry-run')) {
                $this->line("N+{$day}: lead #{$lead->id} {$lead->mobile} -> {$template}");
                continue;
            }

            $followup = LeadFollowup::firstOrNew([
                'mobile' => $lead->mobile,
                'lead_date' => $leadDate->toDateString(),
                'day_number' => $day,
            ]);

            if ($followup->status === 'sent') {
                $counts['already sent']++;
                continue;
            }

            $result = $this->sendMetaWhatsappMessage(
                $lead->mobile,
                $template,
                $this->templateParams($lead, $settings['params'] ?? [])
            );

            $status = $result['status'] ? 'sent' : 'failed';
            $counts[$status]++;

            $followup->fill([
                'lead_id' => $lead->id,
                'template' => $template,
                'status' => $status,
                'message_id' => $result['message_id'] ?? null,
                'error' => $result['status'] ? null : json_encode($result, JSON_UNESCAPED_UNICODE),
            ])->save();
        }

        $summary = "Lead follow-up N+{$day} (leads of {$leadDate->toDateString()}): " . $leads->count() . ' leads';
        foreach (array_filter($counts) as $label => $count) {
            $summary .= ", {$count} {$label}";
        }

        $this->info($summary);

        if (!$this->option('dry-run')) {
            Log::info($summary);
        }
    }

    private function templateParams(Lead $lead, array $fields): array
    {
        $salesman = $lead->salesman ? User::find($lead->salesman) : null;

        $values = [
            'name' => $lead->name,
            'vehicle' => $lead->vehicle_details,
            'salesman_name' => $salesman?->user_name,
            'salesman_mobile' => $salesman?->mobile,
        ];

        // Meta rejects empty variables, so fall back to N/A like the other templates
        return array_map(fn ($field) => (string) ($values[$field] ?? '') ?: 'N/A', $fields);
    }
}
