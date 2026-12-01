<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * One contact form submission.
 *
 * @property bool $emailed  Whether the notification email went out
 */
class Inquiry extends Model
{
    protected $fillable = ['name', 'email', 'company', 'phone', 'services', 'budget', 'message', 'emailed'];

    protected $casts = ['emailed' => 'boolean'];
}
