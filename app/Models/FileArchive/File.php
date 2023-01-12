<?php

namespace App\Models\FileArchive;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;

use App\Models\BusinessUnit\Branch;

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
  ];

  /**
   * The Branch model.
   *
   * @var string
   */
  protected static $branchModel = Branch::class;

  /**
   * Returns the branches relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
   */
  public function branches(): BelongsToMany
  {
    return $this->belongsToMany(static::$branchModel, 'z011_file_archives.branch_file', 'file_id', 'branch_id')
                ->withTimestamps()
                ->using('App\Models\FileArchive\BranchFile')
                ->orderBy('branch_file.created_at','desc');
  }
}
