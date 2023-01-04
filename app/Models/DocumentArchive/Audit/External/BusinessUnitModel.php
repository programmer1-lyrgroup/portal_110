<?php

namespace App\Models\DocumentArchive\Audit\External;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

use App\Models\DocumentArchive\Audit\LibraryModel;

class BusinessUnitModel extends Model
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
  protected $table = 'bcombch_matrix';

  /**
   * The primary associated with the model.
   *
   * @var string
   */
  protected $primaryKey = 'bu_code';
  // protected $keyType = 'string';
  public $incrementing = false;

  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = [
    
  ];

  /**
   * The Document Type model.
   *
   * @var string
   */
  protected static $doctypeModel = LibraryModel::class;

  /**
   * Returns the doctypes relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
   */
  public function doctypes(): BelongsToMany
  {
    return $this->belongsToMany(static::$doctypeModel, 'document_archive_audit.business_unit_doctype', 'bu_code', 'LibCode')
    // return $this->belongsToMany(static::$doctypeModel, env('DB_DATABASE_WAKS_0001').'.business_unit_doctype', 'bu_code', 'LibCode')
                // ->withTimestamps()
                ->using('App\Models\DocumentArchive\Audit\BusinesUnitDoctypeModel')
                ->orderBy('business_unit_doctype.created_at','asc');
  }

}
