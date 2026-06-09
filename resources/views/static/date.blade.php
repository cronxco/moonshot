@php
$a = new DateTime('now');
$b = new DateTime('2019-06-22');

$diff = $a->diff($b);

$days = $diff->days+1;
@endphp

@extends('layouts.full')

@section('content')
  <main role="main" class="inner cover text-center">
  <h1 class="cover-heading" style="font-family: 'Arima Madurai', cursive; font-weight: 700;">Save the Date</h1>
  <h2 class="date" style="font-family: 'Arima Madurai', cursive; font-weight: 500;"> 22<sup>nd</sup> June 2019 </h2>
  <h2 style="font-family: 'Arima Madurai', cursive; font-weight: 200;">
      @php echo $days; @endphp days
      </h2>
      <span>&nbsp;</span>
    <p class="lead" style="font-family: 'Arima Madurai', cursive; font-weight: 200;">
      Please save the date now, we'd love to have you at our wedding
      </p>
      <p class="lead">
    <div class="button-wrapper">
      <a href="https://calendar.google.com/calendar/r/eventedit?text=Dan%20and%20Will's%20Wedding&dates=20190622T140000Z/20190622T223000Z&details=More%20details%20to%20follow:%20http://www.danandwill.com&location=Eltham%20Palace,%20Court%20Yard,%20London%20SE9%205QE"><button type="button" class="btn btn-outline-dark btn-sm"><i class="fab fa-google"></i> Save to Google Calendar</button></a>
      <a href="http://danandwill.com/ics.php"><button type="button" class="btn btn-outline-dark btn-sm"><i class="fab fa-apple"></i> Save to iCal / Apple Calendar</button></a>
      <a href="http://danandwill.com/ics.php"><button type="button" class="btn btn-outline-dark btn-sm"><i class="fab fa-microsoft"></i> Save to Outlook</button></a>
    </div>
      </p>
      <span>&nbsp;</span>
      <p class="lead" style="font-family: 'Arima Madurai', cursive; font-weight: 200;">
      <a href="http://www.english-heritage.org.uk/visit/places/eltham-palace-and-gardens/history/description/">Read more about Eltham Palace</a>
      </p>
    </main>
@endsection
