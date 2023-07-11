<table border="1">
  <thead>
    <tr>
      <th> No. </th>
      <th> DATE (m/d/y) </th>
      <th> ARR # </th>
      <th> REFERENCE # </th>
      <th> BU </th>
      <th> COMPANY </th>
      <th> STORE CODE - BRANCH </th>
      <th> CATEGORY </th>
      <th> SUBJECT </th>
      <th> REMARKS </th>
    </tr>
  </thead>
  <tbody>
    @foreach($files as $file)
      <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ Carbon\Carbon::parse($file->created_at)->format('m/d/Y') }}</td>
        <td>{{ $file->control_no }}</td>
        <td>{{ $file->ref_no }}</td>
        <td>{{ $file->z005_branch->company->business_unit->new_business_unit_alpha }}</td>
        <td>{{ $file->z005_branch->company->name }}</td>
        <td>[{{ $file->z005_branch->new_bchdept_code }}] - {{ $file->z005_branch->name }}</td>
        <td>
          @if(!empty($file->category))
           {{ $file->category->cat_item_name }}
          @else
           null
          @endif
        </td>
        <td>{{ $file->subject }}</td>
        <td>{{ $file->remarks }}</td>
      </tr>
    @endforeach
  </tbody>
</table>


