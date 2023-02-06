<table border="1">
  <thead>
    <tr>
      <th> No. </th>
      <th> ARR # </th>
      <th> BU </th>
      <th> COMPANY </th>
      <th> STORE CODE - BRANCH </th>
      <th> DOCUMENT TYPE </th>
      <th> MONTH </th>
      <th> YEAR </th>
      <th> LOCATION </th>
      <th> CREATE AT </th>
    </tr>
  </thead>
  <tbody>
    @foreach($documents->sortBy(function ($product, $key) { return $product->transactions->first()->reference_number; }) as $document)
      <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $document->transactions->first()->reference_number }}</td>
        <td>{{ $document->branch->bu_code_alpha }}</td>
        <td>{{ $document->branch->company->name }}</td>
        <td>[{{ $document->branch->new_bchdept_code }}] - {{ $document->branch->name }}</td>
        <td>{{ $document->document_type->Description }}</td>
        <td>{{ Carbon\Carbon::parse($document->month_year)->format('m') }} </td>
        <td>{{ Carbon\Carbon::parse($document->month_year)->format('Y') }} </td>
        <td>{{ $document->location->name }}</td>
        <td>{{ Carbon\Carbon::parse($document->datecreated)->format('m/d/Y') }}</td>
      </tr>
    @endforeach
  </tbody>
</table>

