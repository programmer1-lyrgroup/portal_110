<?php

namespace App\Models\FileArchive;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use App\Models\BusinessUnit\Branch;
use App\Models\FileArchive\Category;
use App\Models\FileArchive\Location;

class File extends Model
{
  use HasFactory;

  /**
   * The Database associated with the model.
   *
   * @var string
   */
  protected $connection = 'z011_file_archives_old';

  /**
   * The table associated with the model.
   *
   * @var stringB
   */
  protected $table = 'ho_documents';
  
  /**
   * The attributes that are mass assignable.
   *
   * @var array<int, string>
   */
  protected $fillable = [
    'archive_no',
    'control_no',
    'file_visibility',
    'ref_doc',
    'ref_no',
    'status',
    'memo_date',
    'subject',
    'date_effectivity',
    'date_expiration',
    'remarks',
    'submitted_by'
  ];

  /**
   * The Branch model.
   *
   * @var string
   */
  protected static $branchModel = Branch::class;

  /**
   * The Category model.
   *
   * @var string
   */
  protected static $categoryModel = Category::class;

  /**
   * The Location model.
   *
   * @var string
   */
  protected static $locationModel = Location::class;

  /**
   * Returns the branch relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
   */
  public function z005_branch(): BelongsTo
  {
    return $this->BelongsTo(static::$branchModel, 'branch_code', 'new_bchdept_code');
  }

  /**
   * Returns the catogory relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
   */
  public function category(): BelongsTo
  {
    return $this->BelongsTo(static::$categoryModel, 'category_id', 'cat_item_code');
  }

  /**
   * Returns the catogory relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
   */
  public function location(): BelongsTo
  {
    return $this->BelongsTo(static::$locationModel, 'location_id');
  }
}
