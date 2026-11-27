<!DOCTYPE html>
<html lang="en" dir="{{ $currentLanguageInfo->direction == 1 ? 'rtl' : '' }}">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="author" content="MilesIdea">

  @hasSection('metaKeywords')
    <meta name="keywords" content="@yield('metaKeywords')">
    <meta name="description" content="@yield('metaDescription')">
    @elseif(isset($hotel->title))
    <meta name="keywords" content="{{ $hotel->title }} courts booking, rent pickleball court, find pickleball courts, book court online, pickleball venues,pickle courts dumaguete city,pickleball courts near you,pickleball courts dumaguete">
      <meta name="description" content=" Discover {{ $hotel->title }} pickleball courts in Dumaguete City and book top-rated pickleball courts near you instantly. Reserve your spot, join pickleball open play matches, and elevate your game today!">
    @else
    <meta name="keywords" content="Find Courts, courts booking, rent pickleball court, find pickleball courts, book court online, pickleball venues,pickle courts dumaguete">
    <meta name="description" content="Discover pickleball courts in Dumaguete City and book top-rated pickleball courts near you instantly. Reserve your spot, join pickleball open play matches, and elevate your game today!">
    @endif

 
  
  <meta name="csrf-token" content="{{ csrf_token() }}" />
   @if(isset($hotel->title))
  <meta property="og:title" content="{{ $hotel->title }} @ Dinksite" />
   @else
  <meta property="og:title" content="Find Courts @ Dinksite" />
   @endif
  <meta property="og:type" content="website" />
  
  <meta property="og:site_name" content="{{ $websiteInfo->website_title }}" />
  
  @if(isset($hotel->logo))
      <link rel="canonical" href="https://dinksite.com/site" />
       <meta property="og:image" content="{{ asset('assets/img/hotel/logo/' . $hotel->logo) }}" />
       <meta property="og:description" content="{{ strip_tags($hotel->description) }}" />
       <meta property="og:url" content="{{ url()->current() }}" />
  @else
  <meta property="og:image" content="{{ asset('assets/img/og-image.png') }}" />
   <meta property="og:description" content="Find Courts, courts booking, rent pickleball court, find pickleball courts, book court online, pickleball venues,pickle courts dumaguete" />
    <meta property="og:url" content="{{ url()->current()}}" />
   
   <link rel="canonical" href="https://dinksite.com/{{ request()->path() }}" />
   
  @endif
   <meta property="og:image:width" content="300px" />
    <meta property="og:image:height" content="300px" />
  <!-- <link rel="canonical" href="https://dinksite.com" /> -->
  {{-- title --}}
  <title>@yield('pageHeading') {{ '| ' . $websiteInfo->website_title }}</title>
  {{-- fav icon --}}
  <link rel="shortcut icon" type="image/png" href="{{ asset('assets/img/' . $websiteInfo->favicon) }}">
  <link rel="apple-touch-icon" href="{{ asset('assets/img/' . $websiteInfo->favicon) }}">


  @includeIf('frontend.partials.styles')
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2472255881742374" crossorigin="anonymous"></script>
</head>

<body class="theme-color theme-version-{{ (int) $basicInfo->theme_version }}">
  <!-- Preloader start -->
  @if ($basicInfo->preloader_status == 1)
    <div id="preLoader">
      <img src="{{ asset('assets/img/' . $basicInfo->preloader) }}" alt="">
    </div>
  @endif

  <div class="request-loader">
    <img src="{{ asset('assets/img/' . $basicInfo->preloader) }}" alt="">
  </div>
  <!-- Preloader end -->

  <!-- Header-area start -->
  @if ($basicInfo->theme_version == 1)
    @includeIf('frontend.partials.header.header-v1')
  @elseif ($basicInfo->theme_version == 2)
    @includeIf('frontend.partials.header.header-v2')
  @elseif (in_array((int) $basicInfo->theme_version, [3, 4], true))
    @includeIf('frontend.partials.header.header-v3')
  @endif
  <!-- Header-area end -->

  @yield('content')
  <!-- Go to Top -->
  <div class="go-top"><i class="fal fa-angle-up"></i></div>
  <!-- Go to Top -->


  @include('frontend.partials.footer')

  <!-- Go to Top -->
  <div class="go-top"><i class="fal fa-angle-up"></i></div>
  <!-- Go to Top -->

  @includeIf('frontend.partials.popups')
  {{-- cookie alert --}}
  @if (!is_null($cookieAlertInfo) && $cookieAlertInfo->cookie_alert_status == 1)
    @include('cookie-consent::index')
  @endif

  <!-- WhatsApp Chat Button -->
  <div id="WAButton" class="whatsapp-btn-1"></div>
  <!-- WhatsApp Chat Button END-->


  @include('frontend.partials.scripts')
</body>

</html>
