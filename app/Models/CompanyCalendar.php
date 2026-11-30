<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyCalendar extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'title',
        'category',
        'description',
    ];
}