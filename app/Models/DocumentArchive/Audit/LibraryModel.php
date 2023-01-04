<?php

namespace App\Models\DocumentArchive\Audit;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LibraryModel extends Model
{
  use HasFactory;

  /**
   * The Database associated with the model.
   *
   * @var string
   */
  protected $connection = 'document_archive_audit';

  /**
   * The table associated with the model.
   *
   * @var string
   */
  protected $table = 'libraries';

  /**
   * The primary associated with the model.
   *
   * @var string
   */
  protected $primaryKey = 'LibCode';
  protected $keyType = 'string';
  public $incrementing = false;

  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = [
    
  ];
}
