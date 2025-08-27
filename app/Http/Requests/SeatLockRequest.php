<?php

namespace App\Http\Requests;

use App\Rules\SeatAvailable;
use Illuminate\Foundation\Http\FormRequest;

class SeatLockRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $scheduleId = $this->input('schedule_id');

        return [
            'user_id'       => 'required|exists:users,id',
            'schedule_id'   => 'required|exists:schedules,id',
            'booking_date'  => 'required|date',
            'total_price'   => 'required|numeric|min:0',

            'seats'   => 'required|array|min:1',
            'seats.*' => [
                'required',
                'exists:seats,id',
                new SeatAvailable($scheduleId),
            ],
        ];
    }
}
