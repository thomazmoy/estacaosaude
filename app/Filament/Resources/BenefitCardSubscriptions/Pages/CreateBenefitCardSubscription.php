<?php

declare(strict_types=1);

namespace App\Filament\Resources\BenefitCardSubscriptions\Pages;

use App\Enums\SubscriptionBillingCycle;
use App\Filament\Resources\BenefitCardSubscriptions\BenefitCardSubscriptionResource;
use App\Models\BenefitCardLead;
use App\Models\BenefitCardPlan;
use App\Models\Client;
use App\Models\ClinicUnit;
use App\Services\Finance\BenefitCardSubscriptionService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateBenefitCardSubscription extends CreateRecord
{
    protected static string $resource = BenefitCardSubscriptionResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $unit = ClinicUnit::findOrFail((int) $data['clinic_unit_id']);
        $client = Client::findOrFail((int) $data['client_id']);
        $plan = BenefitCardPlan::findOrFail((int) $data['benefit_card_plan_id']);
        $cycle = SubscriptionBillingCycle::from((string) $data['billing_cycle']);
        $dueDay = (int) ($data['due_day'] ?? 10);
        $lead = isset($data['benefit_card_lead_id']) && $data['benefit_card_lead_id'] ? BenefitCardLead::find((int) $data['benefit_card_lead_id']) : null;

        return app(BenefitCardSubscriptionService::class)->subscribe(
            client: $client,
            plan: $plan,
            unit: $unit,
            cycle: $cycle,
            dueDay: $dueDay,
            lead: $lead,
            user: auth()->user()
        );
    }
}
