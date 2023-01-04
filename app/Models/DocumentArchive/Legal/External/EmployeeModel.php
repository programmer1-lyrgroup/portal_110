<?php

namespace App\Models\DocumentArchive\Legal\External;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeModel extends Model
{
  use HasFactory;

  /**
   * The Database associated with the model.
   *
   * @var string
   */
  protected $connection = 'mysql';

  /**
   * The table associated with the model.
   *
   * @var string
   */
  protected $table = 'employees';

  /**
   * The primary associated with the model.
   *
   * @var string
   */
  protected $primaryKey = 'EMPID';

  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = [
    
  ];
}
