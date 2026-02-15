<!DOCTYPE html>
<html lang="en">

<head>
	<!-- Meta Tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Dashboard | Himalayan Voyage</title>
	
	<meta name="description" content="">
	<meta name="keywords" content="">
	<meta name="author" content="">
	<meta name="robots" content="index, follow">

	<!-- Apple Touch Icon -->
	<link rel="apple-touch-icon" sizes="180x180" href="{{ url('assets/img/apple-touch-icon.png') }}">

	<!-- Favicon -->
	<link rel="icon" href="{{ url('assets/img/favicon.png') }}" type="image/x-icon">
	<link rel="shortcut icon" href="{{ url('assets/img/favicon.png') }}" type="image/x-icon">

	<!-- Theme Script js -->
	<script src="{{ url('assets/js/theme-script.js') }}"></script>

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="{{ url('assets/css/bootstrap.min.css') }}">

	<!-- Feather CSS -->
	<link rel="stylesheet" href="{{ url('assets/plugins/icons/feather/feather.css') }}">

	<!-- Tabler Icon CSS -->
    <link rel="stylesheet" href="{{ url('assets/plugins/tabler-icons/tabler-icons.min.css') }}">

	<!-- Select2 CSS -->
	<link rel="stylesheet" href="{{ url('assets/plugins/select2/css/select2.min.css') }}">

	<!-- Fontawesome CSS -->
	<link rel="stylesheet" href="{{ url('assets/plugins/fontawesome/css/fontawesome.min.css') }}">
	<link rel="stylesheet" href="{{ url('assets/plugins/fontawesome/css/all.min.css') }}">

	<!-- Datetimepicker CSS -->
	<link rel="stylesheet" href="{{ url('assets/css/bootstrap-datetimepicker.min.css') }}">

	<!-- Bootstrap Tagsinput CSS -->
	<link rel="stylesheet" href="{{ url('assets/plugins/bootstrap-tagsinput/bootstrap-tagsinput.css') }}">

	<!-- Summernote CSS -->
	<link rel="stylesheet" href="{{ url('assets/plugins/summernote/summernote-lite.min.css') }}">

	<!-- Daterangepikcer CSS -->
	<link rel="stylesheet" href="{{ url('assets/plugins/daterangepicker/daterangepicker.css') }}">

	<!-- Color Picker Css -->
	<link rel="stylesheet" href="{{ url('assets/plugins/flatpickr/flatpickr.min.css') }}">
	<link rel="stylesheet" href="{{ url('assets/plugins/@simonwep/pickr/themes/nano.min.css') }}">

	<!-- Main CSS -->
	<link rel="stylesheet" href="{{ url('assets/css/style.css') }}">
</head>

<body>


<!-- top header -->

@include('admin.components.top-header')

<!-- sidebar -->
 @include('admin.components.main-sidebar')

@yield('content')

<!-- copyright -->
 @include('admin.components.copyright')






<script src="{{ url('assets/js/jquery-3.7.1.min.js') }}"></script>

	<!-- Bootstrap Core JS -->
	<script src="{{ url('assets/js/bootstrap.bundle.min.js') }}"></script>

	<!-- Feather Icon JS -->
	<script src="{{ url('assets/js/feather.min.js') }}"></script>

	<!-- Slimscroll JS -->
	<script src="{{ url('assets/js/jquery.slimscroll.min.js') }}"></script>

	<!-- Chart JS -->
	<script src="{{ url('assets/plugins/apexchart/apexcharts.min.js') }}"></script>
	<script src="{{ url('assets/plugins/apexchart/chart-data.js') }}"></script>

	<!-- Chart JS -->
	<script src="{{ url('assets/plugins/chartjs/chart.min.js') }}"></script>
	<script src="{{ url('assets/plugins/chartjs/chart-data.js') }}"></script>

	<!-- Datetimepicker JS -->
	<script src="{{ url('assets/js/moment.min.js') }}"></script>
	<script src="{{ url('assets/js/bootstrap-datetimepicker.min.js') }}"></script>

	<!-- Daterangepikcer JS -->
	<script src="{{ url('assets/plugins/daterangepicker/daterangepicker.js') }}"></script>

	<!-- Summernote JS -->
	<script src="{{ url('assets/plugins/summernote/summernote-lite.min.js') }}"></script>

	<!-- Bootstrap Tagsinput JS -->
	<script src="{{ url('assets/plugins/bootstrap-tagsinput/bootstrap-tagsinput.js') }}"></script>

	<!-- Select2 JS -->
	<script src="{{ url('assets/plugins/select2/js/select2.min.js') }}"></script>

	<!-- Color Picker JS -->
	<script src="{{ url('assets/plugins/@simonwep/pickr/pickr.es5.min.js') }}"></script>

	<!-- Custom JS -->
	<script src="{{ url('assets/js/todo.js') }}"></script>
	<script src="{{ url('assets/js/theme-colorpicker.js') }}"></script>
	<script src="{{ url('assets/js/script.js') }}"></script>
</body>
</html>