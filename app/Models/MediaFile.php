<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Table('lectures_files')]
#[Fillable(['lecture_id', 'file_path', 'video_time', 'page_qty', 'original_name', 'extension', 'size', 'mime', 'order'])]
class MediaFile extends Model
{

}
