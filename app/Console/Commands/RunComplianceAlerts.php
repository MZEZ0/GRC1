<?php

namespace App\Console\Commands;

use App\Services\ComplianceAlertService;
use Illuminate\Console\Command;

class RunComplianceAlerts extends Command
{
    protected $signature = 'grc:alerts';

    protected $description = 'Generate compliance alerts for overdue risks and assessments';

    public function handle(ComplianceAlertService $service): int
    {
        $service->run();
        $this->info('Compliance alerts generated successfully.');

        return self::SUCCESS;
    }
}
