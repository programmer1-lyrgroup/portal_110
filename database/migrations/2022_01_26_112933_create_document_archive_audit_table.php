<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocumentArchiveAuditTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    // ==================================================
    // *** LIBRARIES Table ******************************
    // ==================================================
    Schema::connection('document_archive_audit')->create('libraries', function (Blueprint $table) {
      $table->integer('GroupNo');
      $table->string('ParentCode', 14);
      $table->string('LibCode', 14);
      $table->string('Description', 191);
      $table->text('REMARKS');
      $table->tinyInteger('HLevel');
      $table->tinyInteger('MULTI')->default(0);
      $table->timestamps();

      $table->engine = 'MyISAM';
      $table->primary(['GroupNo', 'ParentCode', 'LibCode']);
    });
    // ==================================================
    // *** GROUPS Table ******************************** 
    // ==================================================
    Schema::connection('document_archive_audit')->create('groups', function (Blueprint $table) {
      $table->id('group_id');
      $table->string('name', 191)->nullable();
      $table->string('document_type_libcode', 191)->nullable(); //"document type" code get in library table
      $table->string('branch_code', 191)->nullable();
      $table->date('month_year');
      $table->string('location', 191)->nullable();
      $table->string('type'); // folders | envelope | box | pads
      // madatory column (START)
      $table->integer('encoder')->nullable();
      $table->integer('updatedby')->nullable();
      $table->timestamp('datecreated', 0)->nullable();
      $table->timestamp('lastupdate', 0)->nullable();
      // madatory column (END)

      $table->engine = 'MyISAM';
    });
    // ==================================================
    // *** DOCUMENTS table ******************************
    // ==================================================
    Schema::connection('document_archive_audit')->create('documents', function (Blueprint $table) {
      $table->id('document_id');
      $table->integer('group_id')->nullable();
      $table->string('reference_name', 191);
      $table->string('reference_number', 191);
      // madatory column (START)
      $table->string('status', 191); // | IN | UNRETURNED | OUT | 
      $table->integer('encoder')->nullable();
      $table->integer('updatedby')->nullable();
      $table->timestamp('datecreated', 0)->nullable();
      $table->timestamp('lastupdate', 0)->nullable();
      // madatory column (END)

      $table->engine = 'MyISAM';
    });
    // ==================================================
    // *** TRANSACTIONS table ***************************
    // ==================================================
    Schema::connection('document_archive_audit')->create('transactions', function (Blueprint $table) {
      $table->id('transaction_id');
      $table->string('reference_number', 191);
      $table->string('reference_date', 191);
      $table->string('code', 191);
      $table->string('type', 191);         // | INCOMING | BORROW   | RETURN   | OUTGOING
      $table->string('received_by', 191);  // | encoder  | borrower | encoder  | receiver
      $table->string('submitted_by', 191); // | client   | encoder  | borrower | encoder
      $table->string('remarks', 191)->nullable();
      // madatory column (START)
      $table->integer('encoder')->nullable();
      $table->integer('updatedby')->nullable();
      $table->timestamp('datecreated', 0)->nullable();
      $table->timestamp('lastupdate', 0)->nullable();
      // madatory column (END)

      $table->unique('code');      
      $table->engine = 'MyISAM';
    });
    // ==================================================
    // *** DOCUMENT_TRANSACTION table (Pivot) ***********
    // ==================================================
    Schema::connection('document_archive_audit')->create('document_transaction', function (Blueprint $table) {
      $table->integer('document_id');
      $table->integer('transaction_id');
      $table->timestamps();

      $table->primary(['document_id', 'transaction_id']);
      $table->engine = 'MyISAM';
    });

    Schema::connection('document_archive_audit')->create('group_transaction', function (Blueprint $table) {
      $table->integer('group_id');
      $table->integer('transaction_id');
      $table->timestamps();

      $table->primary(['group_id', 'transaction_id']);
      $table->engine = 'MyISAM';
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::connection('document_archive_audit')->dropIfExists('libraries');
    Schema::connection('document_archive_audit')->dropIfExists('groups');
    Schema::connection('document_archive_audit')->dropIfExists('documents');
    Schema::connection('document_archive_audit')->dropIfExists('transactions');
    // pivot
    Schema::connection('document_archive_audit')->dropIfExists('document_transaction');
    Schema::connection('document_archive_audit')->dropIfExists('group_transaction');
  }
}
