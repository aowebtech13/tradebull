<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport"/>
@php $site_name = setting('site_name'); $site_title = ($site_name && $site_name !== 'Data Is Empty') ? $site_name : env('APP_NAME'); $site_logo = setting('photo'); @endphp
<title>{{ $site_title }}</title>
@if($site_logo && $site_logo !== 'Data Is Empty')<link rel="icon" type="image/png" href="{{ asset(view_image($site_logo)) }}"><link rel="shortcut icon" href="{{ asset(view_image($site_logo)) }}">@endif
<!-- favicon icon -->
<!-- === Font awesome === -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
<!-- === Google Fonts === -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Barlow:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<!-- === Css Area Start === -->
<link rel="stylesheet" href="{{asset('public/footbal')}}/assets/css/owl.carousel.min.css">
<link rel="stylesheet" href="{{asset('public/footbal')}}/assets/css/owl.theme.default.min.css">
<link rel="stylesheet" href="{{asset('public/footbal')}}/assets/css/global.css">
<link rel="stylesheet" href="{{asset('public/footbal')}}/assets/css/animate.css">
<link rel="stylesheet" href="{{asset('public/footbal')}}/assets/css/style.css">
<link rel="stylesheet" href="{{asset('public/rahat/app.css')}}">
<style>
body
{
        touch-action: manipulation;
    }
</style>
