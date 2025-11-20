<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactInquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'firstname', 'lastname', 'email', 'message', 'number', 'status', 'active',
    ];

    // If the table name is not the plural of the model name, define it like this
    protected $table = 'contact_inquiries';
}
