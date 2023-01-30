<?php

namespace App\Models\SystemManagement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\SystemManagement\Module;

class ModuleFeature extends Model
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
  protected $table = 'module_features';

  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = [
    'title',
    'description'
  ];

  /**
   * The Module model.
   *
   * @var string
   */
  protected static $moduleModel = Module::class;
}
