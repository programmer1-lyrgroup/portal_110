<?php

namespace App\Models\SystemManagement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\SystemManagement\Module;

class System extends Model
{
  use HasFactory;

  /**
   * The Database associated with the model.
   *
   * @var string
   */
  protected $connection = 'z009_system_managements';

  /**
   * The table associated with the model.
   *
   * @var string
   */
  protected $table = 'systems';

  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = [
    'code',
    'number',
    'title',
    'description',
    'active',
    'requested_by',
    'requested_at'
  ];

  /**
   * The Module model.
   *
   * @var string
   */
  protected static $moduleModel = Module::class;
}
