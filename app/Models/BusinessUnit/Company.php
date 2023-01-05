<?php

namespace App\Models\BusinessUnit;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use App\Models\BusinessUnit\Branch;
use App\Models\BusinessUnit\BusinessUnit;

class Company extends Model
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
  protected $table = 'companies';

  /**
   * The attributes that are mass assignable.
   *
   * @var array<int, string>
   */
  protected $fillable = [
    'name',
    'code'
  ];

  /**
   * The Business Unit model.
   *
   * @var string
   */
  protected static $businessUnitModel = BusinessUnit::class;

  /**
   * The Branch model.
   *
   * @var string
   */
  protected static $branchModel = Branch::class;

  /**
   * Returns the business unit updater relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
   */
  public function business_unit(): BelongsTo
  {
    return $this->BelongsTo(static::$businessUnitModel, 'business_unit_id');
  }

  /**
   * Returns the business unit updater relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
   */
  public function branches(): HasMany
  {
    return $this->HasMany(static::$branchModel, 'company_id');
  }
}
