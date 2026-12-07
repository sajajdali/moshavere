<?php

namespace Modules\Finance\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Finance\Enum\FinancePaymentMethod;
use Modules\User\Entities\User;

class FinanceWorksheetEntry extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'visit_date' => 'date',
        'amount' => 'integer',
        'extra_amount' => 'integer',
        'payment_method' => FinancePaymentMethod::class,
    ];

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function patient()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
