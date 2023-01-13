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
}
