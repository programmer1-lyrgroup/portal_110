<table border="1">
  <thead>
    <tr>
      <th> No. </th>
      <th> DATE </th>
      <th> ARR # </th>
      <th> SOURCE OF DOCUMENT </th>
      <th> CATEGORY </th>
      <th> SUBJECT </th>
    </tr>
  </thead>
  <tbody>
    @foreach($files as $file)
      <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $file->created_at }}</td>
        <td>{{ $file->control_no }}</td>
        <td>[{{ $file->z005_branch->company->business_unit->new_business_unit_alpha }}] - [{{ $file->z005_branch->new_bchdept_code }}] {{ $file->z005_branch->name }}</td>
        <td>
          @if(!empty($file->category))
           {{ $file->category->cat_item_name }}
          @else
           null
          @endif
        </td>
        <td>{{ $file->subject }}</td>
      </tr>
    @endforeach
  </tbody>
</table>
