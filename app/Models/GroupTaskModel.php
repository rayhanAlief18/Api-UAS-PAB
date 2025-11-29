<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\TaskModel as Task;

class GroupTaskModel extends Model
{
    use HasFactory;
    protected $primaryKey = 'id_group';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $table = 'group_tasks';

    protected $fillable = [
        'title_group',
        'description',
        'start_time',
        'end_time',
        'status',
        'priority',
        'user_id',
    ];


    // Relasi: 1 group memiliki banyak task
    public function tasks()
    {
        return $this->hasMany(Task::class, 'id_group', 'id_group');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
