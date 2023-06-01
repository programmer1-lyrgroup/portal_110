<form class="form" id="doctype_form">
  <div class="row d-flex justify-content-center border">
    <div class="col-6">
      <a href="javascript:;" class="btn btn-primary font-weight-bold" onclick="javascript:MainApp.setPage(this);" attr-href="{{ route('z005.z010.document_attachments', ['bu_id' => $business_unit->id ]) }}"> Reload </a>

      {{ $business_unit->id }}
      {{ route('z005.z010.document_attachments', ['bu_id' => $business_unit->id ]) }}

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
      },

      // -------------------------------------------------------------------------------------
      // -- INIT PAGE ------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      initiate_page : async function () {
        // +++++ init dates ++++++++++++++++++++++++++++++++++++
        // +++++ init select +++++++++++++++++++++++++++++++++++
        // +++++ init tables +++++++++++++++++++++++++++++++++++
        // +++++ init modals +++++++++++++++++++++++++++++++++++
        // +++++ Set Default value +++++++++++++++++++++++++++++
        await page_code.get_business_unit();
        await page_code.get_document_types().then( response => {
          let sorted_document_types = JSON.parse(response.data.data).sort(function(a, b) {
            var descriptionA = a.description.toLowerCase();
            var descriptionB = b.description.toLowerCase();

            if (descriptionA < descriptionB) return -1;
            else if (descriptionA > descriptionB) return 1;
            else return 0;
          });
          $(sorted_document_types).each(function( index, value ) {
            let checked = ($.inArray( value.id, arr_business_unit_doctypes) > -1) ? `checked="checked"` : null ;
            $(`#doctype_list`).append(`
              <label class="checkbox">
                <input type="checkbox" name="Checkboxes1" value="${value.id}" ${checked} /> <span></span>${value.description}
              </label>
            `);
            $(`#input_document_type_${ObjectSuffix}`).append(`<option value="${value.LibCode}"> ${value.description} </option>`);
          });
        });
   
        // +++++ init forms ++++++++++++++++++++++++++++++++++++
        // +++++ init validations ++++++++++++++++++++++++++++++
      },

      get_business_unit : async function () {
        await axios(`{{ route('z005.z010.document_attachments', ['bu_id' => ':bu_id']) }}`.replace(':bu_id', data_bu_id), {
          method: "post",
          headers: {
            'Content-type': 'application/json',
            'Authorization': `Bearer ${local_timeout_key_interval}|${web_registry_value}`
          }
        }).then(response => {
          $.each(JSON.parse(response.data.data).z010_document_attachments, function( index, value ) { arr_business_unit_doctypes.push(value.id); });
        }).catch(error => { console.log(error); });
      },

      get_document_types : async function () {
        return await axios(`{{ route('z010.document_types') }}`, {
          method: "post",
          headers: {
            'Content-type': 'application/json',
            'Authorization': `Bearer ${local_timeout_key_interval}|${web_registry_value}`
          }
        }).catch(error => { console.log(error); });
      },

      save_form : async function (bu_id, attachments = []) {
        await axios(`{{ route('z005.z010.attaching_document_attachments') }}`, {
          method: "post",
          headers: {
            'Content-type': 'application/json',
            'Authorization': `Bearer ${local_timeout_key_interval}|${web_registry_value}`
          },
          data: JSON.stringify({bu_id: bu_id, attachment_ids: attachments})
        }).then(response => {
        }).catch(error => { console.log(error); });
      }
    };
  }();
</script>

<script type="text/javascript">
  page_code.init("{{$ObjectSuffix}}","{{csrf_token()}}","{{$business_unit->id}}");
  try{
    document.title = "{{ config('app.project_name') }} | Groups Summary";
    $("#hidden_page_load").val("document");
  }catch(e){MainApp.alertErrorBasic(e);}
</script>








