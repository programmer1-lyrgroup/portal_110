<?php

namespace App\Models\BusinessUnit;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\HasMany;

use App\Models\BusinessUnit\Company;

class BusinessUnit extends Model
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
  protected $table = 'business_units';

  /**
   * The attributes that are mass assignable.
   *
   * @var array<int, string>
   */
  protected $fillable = [
    'name',
    'stored_code',
    'new_business_unit_alpha',
    'bu_code_alpha',
    'company_code'
  ];

  /**
   * The Employee model.
   *
   * @var string
   */
  protected static $companyModel = Company::class;

  /**
   * Returns the companies contents relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\HasMany
   */
  public function companies(): HasMany
  {
    return $this->HasMany(static::$companyModel, 'business_unit_id');
  }
}
