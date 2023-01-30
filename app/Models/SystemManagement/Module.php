<?php

namespace App\Models\SystemManagement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\SystemManagement\ModuleFeature;
use App\Models\SystemManagement\System;

class Module extends Model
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
  protected $table = 'modules';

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
   * The Feature model.
   *
   * @var string
   */
  protected static $featureModel = ModuleFeature::class;

  /**
   * The System model.
   *
   * @var string
   */
  protected static $systemModel = System::class;
}
