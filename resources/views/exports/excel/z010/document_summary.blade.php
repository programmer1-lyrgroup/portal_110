
<table border="1">
  <thead>
    <tr>
      <th> No. </th>
      <th> DOCUMENT NAME </th>
      <th> DOCUMENT TYPE </th>
      <th> BU </th>
      <th> COMPANY </th>
      <th> STORE CODE </th>
      <th> MON </th>
      <th> YEAR </th>
      <th> LOCATIONS </th>
      <th> ATTACHMENTS </th>
    </tr>
  </thead>
  <tbody>
    @foreach($documents as $document)
      <tr>
        <td> {{ $loop->iteration }} </td>
        <td> {{ $document->name}} </td>
        <td> {{ $document->document_type}} </td>
        <td> {{ $document->branch->company->business_unit->bu_code_alpha }} </td>
        <td> {{ $document->branch->company->name }} </td>
        <td> [{{ $document->branch->new_bchdept_code }}] {{ $document->branch->name }} </td>
        <td> {{ Carbon\Carbon::parse($document->month_year)->format('m') }} </td>
        <td> {{ Carbon\Carbon::parse($document->month_year)->format('Y') }} </td>
        <td> {{ $document->locations}} </td>
        <td> {{ $document->attachments->count() }} @if($document->attachments->count() > 1) documents @else document @endif </td>
      </tr>
    @endforeach
  </tbody>
</table>
