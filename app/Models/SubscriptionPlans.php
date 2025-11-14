<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubscriptionPlans extends Model
{
    //
    use HasFactory, softDeletes;
    protected $fillables = ['name','price','active_period_in_months','feature'];
}
