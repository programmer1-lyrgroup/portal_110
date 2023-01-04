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
		<style style="type/css">
			img, img.scale-with-grid { outline: 0; max-width: 100%; height: auto; }
		</style>
	</head>
	<body>
		<div align="center">
			<img  id="image1" src="{{$url_imagefile}}" width="100%" />
		</div>
	</body>
</html>