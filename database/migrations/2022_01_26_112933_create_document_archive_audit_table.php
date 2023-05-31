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
    // *** DOCUMENTS table ******************************
    // ==================================================
    Schema::connection('z010_document_archives')->create('documents', function (Blueprint $table) {
      $table->id();
      $table->string('name', 100);
      $table->date('date');
      $table->foreignId('branch_id')->nullable();

      $table->timestamps();
      $table->engine = 'MyISAM';
    });

    // ==================================================
    // *** DOCUMENT ATTACHMENTS table *******************
    // ==================================================
    Schema::connection('z010_document_archives')->create('document_types', function (Blueprint $table) {
      $table->id();
      $table->string('description', 191);
      $table->boolean('active')->default(1);

      $table->timestamps();
      $table->engine = 'MyISAM';
    });

    // ==================================================
    // *** BATCH table **********************************
    // ==================================================
    Schema::connection('z010_document_archives')->create('batches', function (Blueprint $table) {
      $table->id();
      $table->string('status', 50);
      $table->string('code', 191);
      $table->date('document_date');
      $table->foreignId('branch_id')->nullable();
      $table->foreignId('document_id')->nullable()->constrained('documents')->index();

      $table->timestamps();
      $table->unique('code');  
      $table->engine = 'MyISAM';
    });

    // ==================================================
    // *** TRANSACTIONS table ***************************
    // ==================================================
    Schema::connection('z010_document_archives')->create('transactions', function (Blueprint $table) {
      $table->id();
      $table->string('reference_number', 191);
      $table->date('reference_date');
      $table->string('type', 191);         // | INCOMING | BORROW   | RETURN   | OUTGOING
      $table->string('received_by', 191);  // | encoder  | borrower | encoder  | receiver
      $table->string('submitted_by', 191); // | client   | encoder  | borrower | encoder
      $table->string('remarks', 191)->nullable();
      $table->string('location', 191);
      $table->string('code', 191);
      $table->foreignId('batch_id')->nullable()->references('id')->on('batches')->onDelete('cascade');
      
      $table->foreignId('created_by_id')->nullable();
      $table->foreignId('updated_by_id')->nullable();
      $table->timestamps();
      $table->unique('code','reference_number');  
      $table->engine = 'MyISAM';
    });

    // // ==================================================
    // // *** LOCATIONS Table ******************************
    // // ==================================================
    // Schema::connection('z010_document_archives')->create('locations', function (Blueprint $table) {
    //   $table->id();
    //   $table->string('name', 191)->unique();
    //   $table->boolean('active')->default(1);
    //   $table->timestamps();

    //   $table->engine = 'MyISAM';
    // });

    // // ==================================================
    // // *** LOCATION LOG Table ***************************
    // // ==================================================
    // Schema::connection('z010_document_archives')->create('location_logs', function (Blueprint $table) {
    //   $table->id();
    //   $table->foreignId('location_id')->nullable()->constrained('locations')->index();
    //   $table->string('action', 50);
    //   $table->foreignId('created_by_id')->nullable();
    //   $table->timestamps();

    //   $table->engine = 'MyISAM';
    // });

    // ==================================================
    // *********  PIVOT TABLES  *************************
    // ==================================================
    Schema::connection('z010_document_archives')->create('batch_document_type', function (Blueprint $table) {
      $table->foreignId('batch_id')->references('id')->on('batches')->onDelete('cascade');
      $table->foreignId('document_type_id')->references('id')->on('document_types')->onDelete('cascade');
      $table->timestamps();

      $table->primary(['batch_id', 'document_type_id']);
      $table->engine = 'MyISAM';
    });

    Schema::connection('z010_document_archives')->create('batch_location', function (Blueprint $table) {
      $table->foreignId('batch_id')->references('id')->on('batches')->onDelete('cascade');
      $table->foreignId('location_id')->references('id')->on('locations')->onDelete('cascade');
      $table->timestamps();

      $table->primary(['batch_id', 'location_id']);
      $table->engine = 'MyISAM';
    });

    Schema::connection('z010_document_archives')->create('business_unit_document_type', function (Blueprint $table) {
      $table->foreignId('bu_id');
      $table->foreignId('doc_type_id')->references('id')->on('document_types')->onDelete('cascade');
      $table->timestamps();

      $table->primary(['bu_id', 'doc_type_id']);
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
    // parent tables
    Schema::connection('z010_document_archives')->dropIfExists('documents');
    Schema::connection('z010_document_archives')->dropIfExists('document_types');
    Schema::connection('z010_document_archives')->dropIfExists('batches');
    Schema::connection('z010_document_archives')->dropIfExists('transactions');
    // Schema::connection('z010_document_archives')->dropIfExists('locations');
    // Schema::connection('z010_document_archives')->dropIfExists('location_logs');

    // pivot tables
    Schema::connection('z010_document_archives')->dropIfExists('batch_document_type');
    Schema::connection('z010_document_archives')->dropIfExists('batch_location');
    Schema::connection('z010_document_archives')->dropIfExists('business_unit_document_type');
  }
}

