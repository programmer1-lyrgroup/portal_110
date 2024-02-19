<html>
<style type="text/css">
  td {
    font-size: 12px
  }
  @page {
    header: page-header;
    footer: page-footer;
  }
</style>
<body>
  <table style="width: 100%; padding-top: 95px; font-family: verdana,arial,sans-serif;">
    <tr>
      <td style="width: 80%; font-size: 11px; text-transform: uppercase;">  </td>
      <td style="width: 20%; font-size: 11px; text-transform: uppercase;"> {{ $data->control_no }} </td>
    </tr>
  </table>
  <table style="width: 100%; padding-top: 55px; font-family: verdana,arial,sans-serif;">
    <tr>
      <td style="width: 20%;"> DEPARTMENT: </td>
      <td style="width: 30%; border-bottom: 1px solid black; text-transform: uppercase;"> FILE ARCHIVE </td>
      <td style="width: 20%; padding-left: 5px;"> ARCHIVE NUMBER: </td>
      <td style="width: 30%; border-bottom: 1px solid black; text-transform: uppercase;"> {{ $data->archive_no }} </td>
    </tr>
    <tr>
      <td style="width: 20%;"> SUBJECT: </td>
      <td colspan="3" style="width: 80%; border-bottom: 1px solid black; text-transform: uppercase;"> {{ $data->subject }} </td>
    </tr>
    <tr>
      <td style="width: 20%;"> REFERENCE NUMBER: </td>
      <td style="width: 30%; border-bottom: 1px solid black; text-transform: uppercase;"> {{ $data->ref_no }} </td>
      <td style="width: 20%; padding-left: 5px;"> REFERENCE SOURCE: </td>
      <td style="width: 30%; border-bottom: 1px solid black; text-transform: uppercase;"> {{ $data->ref_doc }} </td>
    </tr>
    <tr>
      <td style="width: 20%;"> REFERENCE DATE: </td>
      <td style="width: 30%; border-bottom: 1px solid black; text-transform: uppercase;"> {{ $data->memo_date }} </td>
      <td style="width: 20%; padding-left: 5px;"> CATEGORY: </td>
      <td style="width: 30%; border-bottom: 1px solid black; text-transform: uppercase;">
      @if(!empty($data->category))
        {{ $data->category->cat_item_name }}
      @endif  
      </td>
    </tr>
    <tr>
      <td style="width: 20%;"> DATE EFFECTIVIVITY: </td>
      <td style="width: 30%; border-bottom: 1px solid black; text-transform: uppercase;"> {{ $data->date_effectivity }} </td>
      <td style="width: 20%; padding-left: 5px;"> FILE VISIBILITY: </td>
      <td style="width: 30%; border-bottom: 1px solid black; text-transform: uppercase;"> {{ $data->file_visibility }} </td>
    </tr>
    <tr>
      <td style="width: 20%;"> DATE EXPIRATION: </td>
      <td style="width: 30%; border-bottom: 1px solid black; text-transform: uppercase;"> {{ $data->date_expiration }} </td>
      <td style="width: 20%; padding-left: 5px;"> LOCATION: </td>
      <td style="width: 30%; border-bottom: 1px solid black; text-transform: uppercase;">
        @if(!empty($data->location))
        {{ $data->location->name }}
        @endif
      </td>
    </tr>
    <tr>
      <td style="width: 20%;"> SUBMITTED BY: </td>
      <td style="width: 30%; border-bottom: 1px solid black; text-transform: uppercase;"> {{ $data->submitted_by }} </td>
      <td style="width: 20%; padding-left: 5px;"> REMARKS: </td>
      <td style="width: 30%; border-bottom: 1px solid black; text-transform: uppercase;"> {{ $data->remarks }} </td>
    </tr>
    <tr>
      <td style="width: 20%;"> SOURCE OF FILE: </td>
      <td style="width: 80%; border-bottom: 1px solid black; text-transform: uppercase;" colspan="3">
        {{ $data->z005_branch->company->business_unit->new_business_unit_alpha }} - [{{ $data->z005_branch->new_bchdept_code }}] {{ $data->z005_branch->name }}
      </td>
    <tr>
  </table>
  <htmlpagefooter name="page-footer">
    <table style="font-family: verdana,arial,sans-serif;font-size:12px;width:100%;">
      <tr>
        <td style="text-align:left; width:30%;"><?php echo date("M. d, Y h:i:s a"); ?></td>
        <td style="text-align:center; width:50%;">  </td>
        <td style="text-align:right;width:20%;">Page {PAGENO} of {nb}</td>
      </tr>
    </table>
  </htmlpagefooter>
</body>
</html>
