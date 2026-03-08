<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PostDetailsModel extends Model
{
    use HasFactory;

    protected $table = 'post_details_models';

    protected $fillable = [
        'image_posting',
        'image_details',
        'date_inserted',
        'date_posted',
        'posting_status',
    ];
}
