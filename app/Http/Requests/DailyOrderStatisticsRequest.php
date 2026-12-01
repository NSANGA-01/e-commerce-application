<?php

namespace App\Http\Requests;

use Carbon\CarbonImmutable;
use Illuminate\Foundation\Http\FormRequest;

class DailyOrderStatisticsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'date' => ['sometimes', 'required', 'date_format:Y-m-d'],
        ];
    }

    public function selectedDate(): CarbonImmutable
    {
        $date = $this->validated('date');

        return $date
            ? CarbonImmutable::parse($date, config('app.timezone'))
            : CarbonImmutable::today();
    }
}
