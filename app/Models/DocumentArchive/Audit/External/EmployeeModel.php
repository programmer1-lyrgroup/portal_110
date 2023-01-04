<?php

namespace App\Models\DocumentArchive\Audit\External;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\HasMany;

use App\Models\DocumentArchive\Audit\TransactionModel;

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
  
  /**
   * The Employee model.
   *
   * @var string
   */
  protected static $transactionModel = TransactionModel::class;

  /**
   * Returns the encoder relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\HasMany
   */
  public function transactions(): HasMany
  {
    return $this->HasMany(static::$transactionModel, 'encoder');
  }
}
