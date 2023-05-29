<?php

namespace App\Models\BusinessUnit;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

use App\Models\DocumentArchive\Audit\LibraryModel;

use App\Models\z010_DocumentArchive\DocumentType;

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
    'new_business_unit_alpha',
    'stored_code',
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
   * The Document Type model.
   *
   * @var string
   */
  protected static $doctypeModel = LibraryModel::class;

  /**
   * The z010 Document Type model.
   *
   * @var string
   */
  protected static $z010DocumentTypeModel = DocumentType::class;

  /**
   * Returns the companies contents relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\HasMany
   */
  public function companies(): HasMany
  {
    return $this->HasMany(static::$companyModel, 'business_unit_id');
  }

  /**
   * Returns the doctypes relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
   */
  public function doctypes(): BelongsToMany
  {
    return $this->belongsToMany(static::$doctypeModel, 'document_archive_audit.business_unit_doctype', 'bu_code', 'LibCode')
                ->withTimestamps()
                ->using('App\Models\DocumentArchive\Audit\BusinesUnitDoctypeModel')
                ->orderBy('business_unit_doctype.created_at','asc');
  }

  /**
   * Returns the document atttachments relationship.
   *
   * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
   */
  public function z010_document_attachments(): BelongsToMany
  {
    return $this->belongsToMany(static::$z010DocumentTypeModel, 'z010_document_archives.business_unit_document_type', 'bu_id', 'doc_type_id')
                ->withTimestamps()
                ->using('App\Models\z010_DocumentArchive\BusinessUnitDocumentTypePivot');
  }
}
