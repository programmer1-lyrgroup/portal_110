<?php
	if($gql_app == "1"){
		$url_imagefile =  URL::asset($image_file);
	}else{
		$url_imagefile =  URL::asset('/tmp/images/'.$image_file);
	}
?>
<html>
	<head>
		<title>{{$title}}</title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes" />
		<link rel="shortcut icon" href="{{url('/..')}}/resources/assets/assets/favicon.ico" />
		<link rel="stylesheet" href="{{url('/..')}}/resources/assets/assets/plugins/imgViewer2/external/leaflet.css" />
		<script type="text/javascript" src="{{url('/..')}}/resources/assets/assets/plugins/imgViewer2/external/leaflet.js"></script>
		
		<script type="text/javascript" src="{{url('/..')}}/resources/assets/assets/plugins/imgViewer2/external/jquery-1.12.4.min.js"></script>
		<script type="text/javascript" src="{{url('/..')}}/resources/assets/assets/plugins/imgViewer2/external/jquery-ui.min.js"></script>
		<script type="text/javascript" src="{{url('/..')}}/resources/assets/assets/plugins/imgViewer2/docs/lib/imgViewer2.js"></script>
		<style style="type/css">
			img, img.scale-with-grid { outline: 0; max-width: 100%; height: auto; }
		</style>
	</head>
	<body>
		<div align="center">
			<img  id="image1" src="{{$url_imagefile}}" width="100%" />
		</div>
		<script type="text/javascript">
			;(function($) {
				$(document).ready(function() {
					var $img = $("#image1").imgViewer2();
				});
			})(jQuery);
		</script>
	</body>
</html>