<?php

namespace App\Models\BusinessUnit;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
  use HasFactory;

  /**
   * The Database associated with the model.
   *
   * @var string
   */
  protected $connection = 'z005_business_units';

  /**
   * The table associated with the model.
   *
   * @var string
   */
  protected $table = 'branches';
  
  /**
   * The attributes that are mass assignable.
   *
   * @var array<int, string>
   */
  protected $fillable = [
    'new_bchdept_code',
    'name'
  ];
  
}
