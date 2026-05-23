<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class UserEvent extends Model {
    protected $fillable = [
        'user_id', 'session_id', 'event_type',
        'listing_id', 'category_slug', 'search_query',
        'time_spent', 'ip_address',
    ];
}
