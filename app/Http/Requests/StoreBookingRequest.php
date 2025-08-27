<?php 

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        return [
            'user_id'       => 'required|exists:users,id',
            'schedule_id'   => 'required|exists:schedules,id',
            'booking_date'  => 'required|date',
            'total_price'   => 'required|numeric|min:0',

            'seats'   => 'required|array|min:1',
            'seats.*' => 'required|exists:seats,id',

            'payment.amount'         => 'required|numeric|min:0',
            'payment.payment_method' => 'required|string',
            'payment.transaction_id' => 'required|string|unique:payments,transaction_id',
            'payment.status'         => 'required|in:completed,failed,pending',
            'payment.paid_at'        => 'required|date',
        ];
    }
}
