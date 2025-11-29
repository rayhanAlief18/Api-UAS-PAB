<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\GroupTaskModel as GroupTask;
class TaskModel extends Model
{
    use HasFactory;

    protected $table = 'tasks';
    protected $primaryKey = 'id_task';

    protected $fillable = [
        'title',
        'description',
        'id_group',
        'start_time',
        'end_time',
        'priority',
        'status',
    ];

    public $incrementing = true;
    protected $keyType = 'int';

    // Relasi: task milik 1 group
    public function group()
    {
        return $this->belongsTo(GroupTask::class, 'id_group', 'id_group');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
