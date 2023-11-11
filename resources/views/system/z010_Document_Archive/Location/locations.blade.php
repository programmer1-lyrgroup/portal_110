<div class="subheader py-2 py-lg-6 subheader-solid" id="kt_subheader">
  <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
    <div class="d-flex align-items-center flex-wrap mr-1">
      <div class="d-flex align-items-baseline flex-wrap mr-5">
        <h6 class="text-dark font-weight-bold my-1 mr-5"> Document Archive </h6>
        <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
          <li class="breadcrumb-item text-primary">
            <a href="javascript:;" class="text-primary" onclick="javascript:MainApp.setPage(this);" attr-href="{{ route('z010.locations') }}"> Locations </a>
          </li>
        </ul>
      </div>
    </div>
  </div>
</div>
<div class="d-flex flex-column-fluid pb-40">
  <div class="container pb-40">
    <div class="row">
      <div class="col-12 col-lg-9 mb-6">
        <div class="card card-custom">
          <div class="card-body">
            <table class="table table-bordered table-head-custom table-checkable table-hover dataTable dtr-inline" style="width:100%" id="table_locations_{{$ObjectSuffix}}"></table>
          </div>
        </div>
      </div>
      <div class="col-12 col-lg-3">
        <div class="row">
          <div class="col-12">
            <div class="accordion accordion-solid accordion-svg-toggle" id="accordionBorrowingForm_{{$ObjectSuffix}}">
              <div class="card">
                <div class="card-header">
                  <div class="card-title card-custom-tittle-01" data-toggle="collapse" data-target="#collapseCreateLocationForm_{{$ObjectSuffix}}">
                    <div class="card-label"><i class="fas fa-map-marked-alt icon-md mr-3"></i> Register Location </div>
                    <span class="svg-icon">
                      <!--begin::Svg Icon | path:assets/media/svg/icons/Navigation/Angle-double-right.svg-->
                      <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                          <polygon points="0 0 24 0 24 24 0 24" />
                          <path d="M12.2928955,6.70710318 C11.9023712,6.31657888 11.9023712,5.68341391 12.2928955,5.29288961 C12.6834198,4.90236532 13.3165848,4.90236532 13.7071091,5.29288961 L19.7071091,11.2928896 C20.085688,11.6714686 20.0989336,12.281055 19.7371564,12.675721 L14.2371564,18.675721 C13.863964,19.08284 13.2313966,19.1103429 12.8242777,18.7371505 C12.4171587,18.3639581 12.3896557,17.7313908 12.7628481,17.3242718 L17.6158645,12.0300721 L12.2928955,6.70710318 Z" fill="#000000" fill-rule="nonzero" />
                          <path d="M3.70710678,15.7071068 C3.31658249,16.0976311 2.68341751,16.0976311 2.29289322,15.7071068 C1.90236893,15.3165825 1.90236893,14.6834175 2.29289322,14.2928932 L8.29289322,8.29289322 C8.67147216,7.91431428 9.28105859,7.90106866 9.67572463,8.26284586 L15.6757246,13.7628459 C16.0828436,14.1360383 16.1103465,14.7686056 15.7371541,15.1757246 C15.3639617,15.5828436 14.7313944,15.6103465 14.3242754,15.2371541 L9.03007575,10.3841378 L3.70710678,15.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" transform="translate(9.000003, 11.999999) rotate(-270.000000) translate(-9.000003, -11.999999)" />
                        </g>
                      </svg>
                      <!--end::Svg Icon-->
                    </span>
                  </div>
                </div>
                <div class="collapse show" id="collapseCreateLocationForm_{{$ObjectSuffix}}" data-parent="#accordionBorrowingForm_{{$ObjectSuffix}}">
                  <div class="card-body">
                    <form class="form" id="location_create_form_{{$ObjectSuffix}}">
                      <div class="form-group row mb-4">
                        <div class="col-12">
                          <label class="col-form-label" for="text_location_name_{{$ObjectSuffix}}"> LOCATION NAME <span style="color:red;"> *</span></label>
                          <input type="text" name="text_location_name_{{$ObjectSuffix}}" class="form-control" id="text_location_name_{{$ObjectSuffix}}" maxlength="10" />
                        </div>
                      </div>
                      <div class="form-group row mb-1">
                        <div class="col-12">
                          <button type="submit" class="btn btn-light-success mr-2" id="button_create_location_{{$ObjectSuffix}}">
                            <i class="fas fa-plus-circle"></i> Submit
                          </button>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-12 mt-5">
            <div class="card card-custom gutter-b">
              <div class="card-body">
                <a href="{{ route('z010.export.excel.location_summary') }}" class="btn btn-primary btn-block">
                  <i class="fas fa-plus-circle"></i> Generate Report
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


<script src="{{url('/')}}/plugins/custom/axios/axios.js"></script>
<script type="text/javascript">
  "use strict";
  var page_code = function(){
    // ----------------------------------------------------------------------------------------------
    // -- Namespace Global Variable
    // ----------------------------------------------------------------------------------------------
    let ObjectSuffix, CSRF_token;
    let dt_locations;
    let c_location_form;

    // ----------------------------------------------------------------------------------------------
    // -- (End of) Namespace Global Variable
    // ----------------------------------------------------------------------------------------------
    let pfn_data_table = async (table_name, columns, columnDefs) => {
      return $(table_name).DataTable({
        responsive: false,
        Destroy:true,
        paging: false,
        searching: false,
        scrollX: true,
        pageLength: 50,
        lengthMenu: [[5,30,50,100,250,500,-1], [5,30,50,100,250,500,"All"]],
        order: [[3,'desc']],
        columns: columns,
        columnDefs: columnDefs,
      });
    };

    let pfn_api = async function (link, pdata = null) {
      return await axios(`${link}`, {
        method: "post",
        headers: { 'Content-type': 'application/json', 'Authorization': `Bearer ${local_timeout_key_interval}|${web_registry_value}` },
        data: JSON.stringify(pdata)
      });
    };

    let get_data_api_locations = async function () {
      return await pfn_api(`{{ route('z010.locations') }}`).catch(error => { console.log(`ERROR RES ${error}`); });
    };

    return{
      init:function(pObjectSuffix,pCSRF_token){
        ObjectSuffix = pObjectSuffix;
        CSRF_token = pCSRF_token;

        page_code.initiate_page();
        
        // +++++ ON CLICK funtion ++++++++++++++++++++++++++++++
        $(`#button_create_location_${ObjectSuffix}`).click( e => {
          c_location_form.validate().then( async response => {
            if(response === 'Valid') await page_code.fn_create_location();
            else Swal.fire({ icon: 'error', title: 'Error', text: 'Check input fields.' });
          });
          e.preventDefault();
        });
      },

      // -------------------------------------------------------------------------------------
      // -- INIT PAGE ------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      initiate_page : async function () {
        // +++++ init dates ++++++++++++++++++++++++++++++++++++

        // +++++ init select +++++++++++++++++++++++++++++++++++

        // +++++ init tables +++++++++++++++++++++++++++++++++++
        await page_code.init_data_tables();
          
        // +++++ init modals +++++++++++++++++++++++++++++++++++

        // +++++ Set Default value +++++++++++++++++++++++++++++
        await get_data_api_locations().then( async response => {
          if (!response.data.success) Swal.fire({ title: "ERROR", text: response.data.message, icon: 'error' });
          else page_code.fill_data_table_locations(JSON.parse(response.data.data));
        });

        // +++++ init validations ++++++++++++++++++++++++++++++
        await page_code.validate_create_location_form();

        // +++++ init maxlenght ++++++++++++++++++++++++++++++++++++
      },

      // -------------------------------------------------------------------------------------
      // -- DATA TABLES ----------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_data_tables : async function() {
        let columns_locations = [
          { data: "name", title: "<b> LOCATION NAME </b>"},
          { data: "batches_count", title: "<b> CONTENT </b>"},
          { data: "active", title: "<b class='text-nowrap'> STATUS </b>" },
          { data: "created_at", title: "<b> CREATED AT </b>"}
        ];
        let columnDefs_locations = [
          { targets: [0], className: "text-nowrap" },
          { targets: [1], className: "text-nowrap",
            render: function (data, type, full, meta) {
              return (!data) ? `<span class="label label-info label-pill label-inline mr-2"> Empty </span>`:`${data} document/s`;
            }
          },
          { targets: [2],
            render: function(data, type, full, meta){
              return (data) ? `<span class="label label-success label-pill label-inline mr-2"> Active </span>`:`<span class="label label-danger label-pill label-inline mr-2"> Deactive </span>`;
            }
          },
          { targets: [3], searchable: false, orderable: true,
            render: function(data, type, full, meta){ return moment(data).format('Y-MM-DD HH:mm'); }
          }
        ];
        dt_locations = await pfn_data_table(`#table_locations_${ObjectSuffix}`, columns_locations, columnDefs_locations);
        dt_locations.columns.adjust().draw();
      },

      fill_data_table_locations: async (pData) => {
        dt_locations.search('').columns().search('').clear().draw();
        dt_locations.rows.add(pData).draw(true);
      },

      // -------------------------------------------------------------------------------------
      // -- VALIDATION FUNCTION --------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      validate_create_location_form : function(){
        c_location_form = FormValidation.formValidation(
          document.getElementById("location_create_form_{{$ObjectSuffix}}"), {
            fields: {
              text_location_name_{{$ObjectSuffix}}: {
                validators: {
                  notEmpty: {
                    message: 'This field is required.'
                  },
                  stringLength:{
                    min: 3, max: 10,
                    message: 'Location name must be more than 3 and less than 10 characters long.'
                  },
                  regexp: {
                    regexp: /^[a-zA-Z0-9_]+$/,
                    message: 'Location name can only consist of alphabets, numbers and no spaces.'
                  }
                }
              }
            },
            plugins:{
              bootstrap: new FormValidation.plugins.Bootstrap({
                eleInvalidClass: '',
                eleValidClass: '',
              })
            }
          }
        );
      },

      // -------------------------------------------------------------------------------------
      // -- FOR SAVING DATA ------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      fn_create_location : async function(){
        await pfn_api(`{{ route('z010.location.store') }}`, {
          name: $(`#text_location_name_${ObjectSuffix}`).val()
        }).then( async response => {
          if (!response.data.success) Swal.fire({ title: "ERROR", text: response.data.message, icon: 'error' });
          else {
            $(`#text_location_name_${ObjectSuffix}`).val('');
            Swal.fire({ title: "SUCCESS!", icon: 'success' })
            await get_data_api_locations().then( async response => {
              if (!response.data.success) Swal.fire({ title: "ERROR", text: response.data.message, icon: 'error' });
              else await page_code.fill_data_table_locations(JSON.parse(response.data.data));
            });
          }
        }).catch( error => { console.log(error); });
      }
    };
  }();
</script>

<script type="text/javascript">
  page_code.init("{{$ObjectSuffix}}","{{csrf_token()}}");
  try{
    document.title = "{{ config('app.project_name') }} | Groups Summary";
    $("#hidden_page_load").val("document");
  }catch(e){MainApp.alertErrorBasic(e);}
</script>