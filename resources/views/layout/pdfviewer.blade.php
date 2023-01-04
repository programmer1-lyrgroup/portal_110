<?php
	if($gql_app == "1"){
		$url_pdf_file =  URL::asset($pdffile);
	}else{
		$url_pdf_file =  URL::asset('/tmp/pdf/'.$pdffile);
	}
?>
<html>
<head>
	<title>{{$title}}</title>
    {{-- Favicon --}}
     <link rel="shortcut icon" href="{{ asset( config('layout.resources.favicon') ) }}" />
	<style type="text/css">
		.pdfobject-container {height:95vh;}
		.pdfobject { border: 0px solid #666; }
	</style>
</head>
<body>
	<div id="Div_PDFObject"></div>
</body>
</html>
<script src="{{ asset('plugins/custom/pdfobject/pdfobject.js') }}" type="text/javascript"></script>
<script type="text/javascript">
	PDFObject.embed('{{$url_pdf_file}}', '#Div_PDFObject');
</script>