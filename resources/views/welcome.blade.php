<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dan & Will</title>
<link href="https://use.fontawesome.com/releases/v5.0.8/css/all.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
<link href="https://fonts.googleapis.com/css?family=Arima+Madurai:200,400,700" rel="stylesheet">
<link href="{{ asset('css/cover.css') }}" rel="stylesheet">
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

  <div class="cover-container d-flex h-100 p-3 mx-auto flex-column">
    <header class="masthead mb-auto">
      @auth
      <nav class="navbar navbar-expand-md navbar-dark text-right">
      <a class="navbar-brand" href="/">&nbsp;</a>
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
            <li class="nav-item">
              <span class="nav-link">
                <a class="btn btn-outline-primary btn-sm" href="{{ route('logout') }}"
                    onclick="event.preventDefault();
                             document.getElementById('logout-form').submit();">
                    <span>Logout</span>
                </a>
              </span>
              <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                  {{ csrf_field() }}
              </form>
            </li>
        @endif
      </ul>
      </div>
    </nav>
    @else
    <nav class="navbar navbar-dark text-right">
      <a class="navbar-brand" href="/">&nbsp;</a>
      <div class="" id="topNav">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item">
            <span class="nav-link">
              <a class="btn btn-outline-primary btn-sm float-right" href="/login">
                <span>Login</span>
              </a>
            </span>
          </li>
        </ul>
      </div>
    </nav>
    @endauth

  </header>

  <main role="main" class="inner cover text-center">
    <h1 class="cover-heading" style="font-family: 'Arima Madurai', cursive; font-weight: 700;">Dan <span style="color: #8D9093; font-weight: 300;">&</span> Will</h1>

    @auth
      <p class="lead" style="font-family: 'Arima Madurai', cursive; font-weight: 200; color: #8D9093;">
        22<sup>nd</sup> June 2019<br />
        Eltham Palace
        <br />
        3pm
      </p>
    @endauth
    @guest
      <p class="lead" style="font-family: 'Arima Madurai', cursive; font-weight: 200; color: #8D9093;">
          Summer 2019
      </p>
  	@endguest
  </main>

  <footer class="mastfoot mt-auto">
    <div class="inner">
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
  </div>
  </body>
</html>

<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
<script>
$(document).ready(function(){
    $('[data-toggle="tooltip"]').tooltip();
});
</script>
<script type="text/javascript">
	document.addEventListener('DOMContentLoaded', function () {

  // Get all "navbar-burger" elements
  var $navbarBurgers = Array.prototype.slice.call(document.querySelectorAll('.navbar-burger'), 0);

  // Check if there are any navbar burgers
  if ($navbarBurgers.length > 0) {

    // Add a click event on each of them
    $navbarBurgers.forEach(function ($el) {
      $el.addEventListener('click', function () {

        // Get the target from the "data-target" attribute
        var target = $el.dataset.target;
        var $target = document.getElementById(target);

        // Toggle the class on both the "navbar-burger" and the "navbar-menu"
        $el.classList.toggle('is-active');
        $target.classList.toggle('is-active');

      });
    });
  }

});
</script>
