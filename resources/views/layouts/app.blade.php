<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Styles -->
  	<link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
  	<link href="https://fonts.googleapis.com/css?family=Arima+Madurai:200,400,700" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/open-iconic-bootstrap.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/introjs.css') }}" />
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
    <link href="{{ asset('css/footbable.bootstrap.css') }}" rel="stylesheet">
    @yield('headerscripts')
    <!-- Begin icons, logos and app manifests -->
      <link rel="apple-touch-icon" sizes="180x180" href="/assets/apple-touch-icon.png?v=ng9MGPdnRy">
      <link rel="icon" type="image/png" sizes="32x32" href="/assets/favicon-32x32.png?v=ng9MGPdnRy">
      <link rel="icon" type="image/png" sizes="16x16" href="/assets/favicon-16x16.png?v=ng9MGPdnRy">
      <link rel="manifest" href="/assets/site.webmanifest?v=ng9MGPdnRy">
      <link rel="mask-icon" href="/assets/safari-pinned-tab.svg?v=ng9MGPdnRy" color="#26394e">
      <link rel="shortcut icon" href="/assets/favicon.ico?v=ng9MGPdnRy">
      <meta name="apple-mobile-web-app-title" content="Dan &amp; Will">
      <meta name="application-name" content="Dan &amp; Will">
      <meta name="msapplication-TileColor" content="#2b5797">
      <meta name="msapplication-config" content="/assets/browserconfig.xml?v=ng9MGPdnRy">
      <meta name="theme-color" content="#ffffff">
      <!-- End -->
      <!-- Matomo -->
      <script type="text/javascript">
        var _paq = window._paq || [];
        /* tracker methods like "setCustomDimension" should be called before "trackPageView" */
        _paq.push(['trackPageView']);
        _paq.push(['enableLinkTracking']);
        (function() {
          var u="//x.cronx.co/";
          _paq.push(['setTrackerUrl', u+'matomo.php']);
          _paq.push(['setSiteId', '1']);
          var d=document, g=d.createElement('script'), s=d.getElementsByTagName('script')[0];
          g.type='text/javascript'; g.async=true; g.defer=true; g.src=u+'matomo.js'; s.parentNode.insertBefore(g,s);
        })();
      </script>
      <noscript><p><img src="//x.cronx.co/matomo.php?idsite=1&amp;rec=1" style="border:0;" alt="" /></p></noscript>
      <!-- End Matomo Code -->
</head>
<body>
  <div class="d-flex p-3 mx-auto flex-column">
    <header class="masthead mb-auto">
      <nav class="navbar navbar-expand-lg navbar-light text-right">
        <a class="navbar-brand" href="/"><img src="/img/DWlinear.png" height="35" width="70"/></a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#topNav" aria-controls="topNav" aria-expanded="false" aria-label="Toggle navigation">
  		    <span class="navbar-toggler-icon"></span>
  		  </button>
        <div class="collapse navbar-collapse" id="topNav">
          <ul class="navbar-nav ml-auto">
            @if (Route::has('login'))
              @if (Auth::check() && Auth::user()->hasRole('ceremony'))
                @php echo menu('Ceremony Guest', 'li_menu'); @endphp
              @endif
              @if (Auth::check() && Auth::user()->hasRole('evening'))
                @php echo menu('Evening Guest', 'li_menu'); @endphp
              @endif
              @if (Auth::check() && Auth::user()->hasRole('admin'))
                @php echo menu('Ceremony Guest', 'li_menu'); @endphp
                @php echo menu('Frontend Admin', 'li_menu'); @endphp
              @endif
              @auth
                <li class="nav-item">
                  <span class="nav-link">
                    <a class="btn btn-outline-primary btn-sm" href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                        <span>Logout</span>
                    </a>
                  </span>
                  <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                      {{ csrf_field() }}
                  </form>
                </li>
              @else
              <li class="nav-item">
                <span class="nav-link">
                  <a class="btn btn-outline-primary btn-sm" href="/login">
                    <span>Login</span>
                  </a>
                </span>
              </li>
              @endauth
            @endif
          </ul>
        </div>
  		</nav>
    </header>
    @if(session()->has('message.level'))
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="alert alert-{{ session('message.level') }}">
          {!! session('message.content') !!}
          </div>
        </div>
      </div>
  </div>
    @endif
    @yield('content')
    <div>&nbsp;</div>
    <div>&nbsp;</div>
  </div>
  <footer class="footer">
      <div class="container-fluid">
        <div class="row">
          <div class="col text-left">
            Made with ❤️ in Croydon
          </div>
          <div class="col text-right">
            #DanAndWill
          </div>
        </div>
      </div>
  </footer>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.22.2/moment-with-locales.js" integrity="sha256-uAmtcHxcK7o0T9gFmupKERz4zIJwFBUkWZFtzqUZ5ag=" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-footable/3.1.6/footable.js" integrity="sha256-kg8bdZs+icKm1GgIRiaA6kDQdHDP6Q91MdT9tiI6w4Q=" crossorigin="anonymous"></script>
    <script src="https://js.stripe.com/v3/"></script>
    @yield('footerscripts')
    <script>
      jQuery(function($){
      	$('.table').footable();
      });
      $(function () {
        $('[data-toggle="tooltip"]').tooltip()
      });
    </script>
    @php if(isset($_GET['tour']) && $_GET['tour']==1) { @endphp
    <script>
    	$(document).ready(function(){
    			introJs().start();
    	});
    </script>
    @php } @endphp
</body>
</html>
