<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Someone who signed up through the footer "Stay Updated" form.
 *
 * @property string      $email        Lower case, unique
 * @property string|null $source_page  Page they signed up from
 */
class Subscriber extends Model
{
    protected $fillable = ['email', 'source_page'];
}
