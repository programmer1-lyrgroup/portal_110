<form class="form" id="doctype_form">
  <div class="row d-flex justify-content-center border">
    <div class="col-6">
      <button type="button" class="btn btn-primary font-weight-bold"
        onclick="javascript:MainApp.setPage(this);" 
        attr-href="{{url('/')}}/audit/archive/external/business_unit/show/{{ $id }}"
        title="Click to show details">
        Reload
      </button>
      {{ $id }}

      <button type="button" class="btn btn-info font-weight-bold" id="button_get_checked"> Save </button>
      <div class="card card-custom card-sticky">
        <div class="card-header" id="kt_card_header_{{$ObjectSuffix}}">
          <h3 class="card-title"> SELECT DOCTYPES </h3>
        </div>
        <div class="card-body">
          <div class="form-group">
            <label> Document Types </label>
            <div class="checkbox-list" id="doctype_list"></div>
          </div>
        </div>
      </div>
    <!--   <div class="card card-custom card-sticky">
        <div class="card-header" id="kt_card_header_{{$ObjectSuffix}}">
          <h3 class="card-title"> NO BODY </h3>
        </div>
        <div class="card-body">
          <div class="form-group row mb-1">
            <div class="col-12">
              <label class="col-form-label" for="input_document_type_{{$ObjectSuffix}}"> DOCUMENT TYPE </label>
              <select name="input_document_type_{{$ObjectSuffix}}" class="form-control" id="input_document_type_{{$ObjectSuffix}}" style="width: 100%">
                <option value="" disabled selected> --Select branch-- </option>
              </select>
            </div>
            <div class="col-12">
              <label class="col-form-label" for="input_trasaction_{{$ObjectSuffix}}"> TRASACTION </label>
              <select name="input_trasaction_{{$ObjectSuffix}}" class="form-control" id="input_trasaction_{{$ObjectSuffix}}" style="width: 100%">
                <option value="" disabled selected> --Select branch-- </option>
              </select>
            </div>
            <div class="col-12">
              <label class="col-form-label" for="input_store_code_{{$ObjectSuffix}}"> STORE CODE </label>
              <select name="input_store_code_{{$ObjectSuffix}}" class="form-control" id="input_store_code_{{$ObjectSuffix}}" style="width: 100%">
                <option value="" disabled selected> --Select branch-- </option>
              </select>
            </div>
            <div class="col-12">
              <label class="col-form-label" for="input_location_{{$ObjectSuffix}}"> LOCATION </label>
              <input type="text" class="form-control" id="input_location_{{$ObjectSuffix}}" maxlength="50" />
            </div>
            <div class="col-12">
              <label class="col-form-label" for="input_month_year_{{$ObjectSuffix}}"> DOCUMENT DATE </label>
              <input type="text" class="form-control" id="input_month_year_{{$ObjectSuffix}}" maxlength="14" />
            </div>
            <button type="button" class="btn btn-info font-weight-bold" id="button_attach_document"> Attach </button>
          </div>
        </div>
      </div> -->
    </div>
  </div>
</form>

<script src="{{url('/')}}/plugins/custom/axios/axios.js"></script>
<script type="text/javascript">
  "use strict";
  var page_code = function(){
    // ----------------------------------------------------------------------------------------------
    // -- Namespace Global Variable
    // ----------------------------------------------------------------------------------------------
    let ObjectSuffix;
    let CSRF_token;
    let data_bu_id;
    let arr_business_unit_doctypes = [];

    // ----------------------------------------------------------------------------------------------
    // -- (End of) Namespace Global Variable
    // ----------------------------------------------------------------------------------------------
    let pfn_init_select2 = async function (data = []) {
      await jQuery(data).each(function( index, value ) {
        jQuery(value.input_id).select2({
          placeholder: value.place_holder,
          allowClear: true,
          dropdownAutoWidth : true,
          maximumSelectionLength: 20,
          matcher: modelSelectMatcher
        });
      });

      function modelSelectMatcher(params, data) {
        data.parentText = data.parentText || "";

        // Always return the object if there is nothing to compare
        if ($.trim(params.term) === '') return data;

        // Do a recursive check for options with children
        if (data.children && data.children.length > 0) {
          // Clone the data object if there are children
          // This is required as we modify the object to remove any non-matches
          var match = $.extend(true, {}, data);

          // Check each child of the option
          for (var c = data.children.length - 1; c >= 0; c--) {
            var child = data.children[c];
            child.parentText += data.parentText + " " + data.text;

            var matches = modelSelectMatcher(params, child);

            // If there wasn't a match, remove the object in the array
            if (matches == null) match.children.splice(c, 1);
          }

          // If any children matched, return the new object
          if (match.children.length > 0) return match;

          // If there were no matching children, check just the plain object
          return modelSelectMatcher(params, match);
        }

        // If the typed-in term matches the text of this term, or the text from any parent term, then it's a match.
        var original = (data.parentText + ' ' + data.text).toUpperCase();
        var term = params.term.toUpperCase();

        // Check if the text contains the term
        if (original.indexOf(term) > -1) return data;

        // If it doesn't contain the term, don't return anything
        return null;
      }
    };

    return{
      init : async function(pObjectSuffix,pCSRF_token, pBu_code){
        ObjectSuffix = pObjectSuffix;
        CSRF_token = pCSRF_token;
        data_bu_id = pBu_code;

        await page_code.initiate_page();
        
        $('#button_get_checked').on('click', function () {
          let data = [];
          $('#doctype_form').closest('form').find('input:checkbox:checked').each(function(){
            data.push($(this).val());
          });
          page_code.save_form(data_bu_id, data);
        });

        $('#button_attach_document').on('click', function () {
          page_code.insert_document_to_transaction();
        });
      },

      // -------------------------------------------------------------------------------------
      // -- INIT PAGE ------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      initiate_page : async function () {
        // +++++ init dates ++++++++++++++++++++++++++++++++++++
        jQuery("#input_month_year_" + ObjectSuffix).datepicker({
          todayHighlight: true,
          autoclose: true,
          clearBtn: true,
          format: "MM yyyy",
          orientation: "bottom auto",
          startView: "months",
          minViewMode: "months"
        });

        // +++++ init select +++++++++++++++++++++++++++++++++++
        await pfn_init_select2([
          { input_id: `#input_document_type_${ObjectSuffix}`, place_holder: "Select store code" },
          { input_id: `#input_trasaction_${ObjectSuffix}`, place_holder: "Select document type" },
          { input_id: `#input_store_code_${ObjectSuffix}`, place_holder: "Select document type" }
        ]);

        // +++++ init tables +++++++++++++++++++++++++++++++++++
        // +++++ init modals +++++++++++++++++++++++++++++++++++
        // +++++ Set Default value +++++++++++++++++++++++++++++
        await page_code.get_business_unit(data_bu_id);
        await page_code.get_doctypes().then( response => {
          $(response.data.data).each(function( index, value ) {
            let checked = ($.inArray( value.LibCode, arr_business_unit_doctypes) > -1) ? `checked="checked"` : null ;
            $(`#doctype_list`).append(`
              <label class="checkbox">
                <input type="checkbox" name="Checkboxes1" value="${value.LibCode}" ${checked} /> <span></span>${value.Description}
              </label>
            `);
            $(`#input_document_type_${ObjectSuffix}`).append(`<option value="${value.LibCode}"> ${value.Description} </option>`);
          });
        });
        await page_code.get_transactions().then( response => {
          $(response.data.data).each(function( index, value ) {
            $(`#input_trasaction_${ObjectSuffix}`).append(`<option value="${value.transaction_id}"> ${value.reference_number} </option>`);
          });
        });

        await page_code.get_store_codes().then( response => {
          let bu_comp_code = '', options = '', company_group = 0;
          $(response.data.data).each(function( index, value ) {
            if(bu_comp_code != `${value.bu_code_alpha}-${value.co_code}` ){
              if(company_group==1){
                options = options + '</optgroup>';
                company_group = 0;
              }
              company_group = 1;
              options = options + `<optgroup label="[${value.bu_code_alpha}] - (${value.co_code} - ${value.company})">`;
              bu_comp_code = `${value.bu_code_alpha}-${value.co_code}`;
            }
            options = options + `<option value="${value.new_bchdept_code}" data-descr="${value.business_unit}" bu-code="${value.bu_code}">${value.new_bchdept_code} - ${value.branch_dept}</option>`;
          });
          if(company_group==1){
            options = options + '</optgroup>';
            company_group = 0;
          }
          $(`#input_store_code_${ObjectSuffix}`).append(options); 
        });

        // +++++ init forms ++++++++++++++++++++++++++++++++++++
        // +++++ init validations ++++++++++++++++++++++++++++++
      },

      get_business_unit : async function (p_bu_code) {
        await axios(`{{ route('z005.business_unit.show') }}`, {
          method: "post",
          headers: {
            'Content-type': 'application/json',
            'Authorization': `Bearer ${local_timeout_key_interval}|${web_registry_value}`
          },
          data: {
            id: p_bu_code
          }
        }).then(response => {
          $.each(response.data.data.doctypes, function( index, value ) { arr_business_unit_doctypes.push(value.LibCode); });
        }).catch(error => { console.log(error); });
      },

      get_doctypes : async function () {
        return await axios('{{url('/')}}/audit/archive/library/documentTypes', {
          method: "post",
          headers: {
            'Content-type': 'application/json',
            'Authorization': `Bearer ${local_timeout_key_interval}|${web_registry_value}`
          }
        }).catch(error => { console.log(error); });
      },

      get_transactions : async function () {
        return await axios('{{url('/')}}/audit/archive/transactions', {
          method: "post",
          headers: {
            'Content-type': 'application/json',
            'Authorization': `Bearer ${local_timeout_key_interval}|${web_registry_value}`
          }
        }).catch(error => { console.log(error); });
      },

      get_store_codes : async function () {
        return await axios('{{url('/')}}/audit/archive/external/branch/branches', {
          method: "post",
          headers: {
            'Content-type': 'application/json',
            'Authorization': `Bearer ${local_timeout_key_interval}|${web_registry_value}`
          }
        }).catch(error => { console.log(error); });
      },

      save_form : async function (bu_id, doctypes = []) {
        await axios(`{{ route('z005.business_unit.z010_attaching_document_types') }}`, {
          method: "post",
          headers: {
            'Content-type': 'application/json',
            'Authorization': `Bearer ${local_timeout_key_interval}|${web_registry_value}`
          },
          data: JSON.stringify({id: bu_id, doctypes: doctypes})
        }).then(response => {
          console.log('response');
          console.log(response);
        }).catch(error => { console.log(error); });
      },

      insert_document_to_transaction : async function () {
        let attach_detail = {
          transaction_id: $(`#input_trasaction_${ObjectSuffix}`).val(),
          document_types: [{
            code: $(`#input_document_type_${ObjectSuffix}`).val()
          }],
          store_code: $(`#input_store_code_${ObjectSuffix}`).val(), 
          location: $(`#input_location_${ObjectSuffix}`).val(), 
          month_year: moment($(`#input_month_year_${ObjectSuffix}`).val()).format('Y-DD-MM'),
        };
        console.log(attach_detail);
        await axios(`{{url('/')}}/audit/archive/transaction/insertDocument/${attach_detail.transaction_id}`, {
          method: "post",
          headers: {
            'Content-type': 'application/json',
            'Authorization': `Bearer ${local_timeout_key_interval}|${web_registry_value}`
          },
          data: JSON.stringify(attach_detail)
        }).then(response => {
          if (!response.data.success) Swal.fire({ title: "ERROR", text: response.data.message, icon: 'error' });
          else Swal.fire({ title: "GOODS!", text: response.data.message, icon: 'success' });
        }).catch(error => { console.log(error); });
      }
    };
  }();
</script>

<script type="text/javascript">
  page_code.init("{{$ObjectSuffix}}","{{csrf_token()}}","{{$id}}");
  try{
    document.title = "{{ config('app.project_name') }} | Groups Summary";
    $("#hidden_page_load").val("document");
  }catch(e){MainApp.alertErrorBasic(e);}
</script>








