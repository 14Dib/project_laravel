<!DOCTYPE html>
<html lang="en">
<head>
	<meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Product Details | E-Shopper</title>
    <link href="{{ asset('Frontend/css/bootstrap.min.css') }}" rel="stylesheet">
    
    <link href="{{ asset('Frontend/css/font-awesome.min.css') }}" rel="stylesheet">
    <link href="{{ asset('Frontend/css/prettyPhoto.css') }}" rel="stylesheet">
    <link href="{{ asset('Frontend/css/price-range.css') }}" rel="stylesheet">
    <link href="{{ asset('Frontend/css/animate.css') }}" rel="stylesheet">
	<link href="{{ asset('Frontend/css/main.css') }}" rel="stylesheet">
	<link href="{{ asset('Frontend/css/prettyPhoto.css') }}" rel="stylesheet">
	<link href="{{ asset('Frontend/css/responsive.css') }}" rel="stylesheet">

	<link type="text/css" rel="stylesheet" href="{{ asset('Frontend/css/rate.css') }}">

	<meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!--[if lt IE 9]>
    <script src="js/html5shiv.js"></script>
    <script src="js/respond.min.js"></script>
    <![endif]-->       
    <link rel="shortcut icon" href="{{ asset('Frontend/images/ico/favicon.ico') }}">
    <link rel="apple-touch-icon-precomposed" sizes="144x144" href="{{ asset('Frontend/images/ico/apple-touch-icon-114-precomposed.png') }}">
    <link rel="apple-touch-icon-precomposed" sizes="114x114" href="{{ asset('Frontend/images/ico/apple-touch-icon-114-precomposed.png') }}">
    <link rel="apple-touch-icon-precomposed" sizes="72x72" href="{{ asset('Frontend/images/ico/apple-touch-icon-72-precomposed.png') }}">
    <link rel="apple-touch-icon-precomposed" href="{{ asset('Frontend/images/ico/apple-touch-icon-57-precomposed.png') }}">
     <script src="{{ asset('Frontend/js/jquery.js') }}"></script>
</head><!--/head-->
 
<body>
	@include('Frontend.Layouts.header');
	@include('Frontend.Layouts.slide');
	<section>
		<div class="container">
			<div class="row">
				<div class="col-sm-3">
					@include('Frontend.Layouts.menuleft');
				</div>
				
			
					@yield('content2');		
					
			
			</div>
		</div>
	</section>
	
	@include('Frontend.Layouts.footer');
	

  
   
	<script src="{{ asset('Frontend/js/price-range.js') }}"></script>
    <script src="{{ asset('Frontend/js/jquery.scrollUp.min.js') }}"></script>
	<script src="{{ asset('Frontend/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('Frontend/js/jquery.prettyPhoto.js') }}"></script>
    <script src="{{ asset('Frontend/js/main.js') }}"></script>
   
    <script type="text/javascript">
    	$(document).ready(function(){
		    $("a[rel^='prettyPhoto']").prettyPhoto();
		});
    </script>
</body>
</html>