@php
    use Modules\Common\Models\Parametro;
    use Illuminate\Support\Facades\Storage;
    $pathLogoApp = Parametro::findKey('IMAGEN.APP');
    $urlLogo = Storage::disk('public')->exists($pathLogoApp)? Storage::disk('public')->url($pathLogoApp): null;
@endphp

<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <title>particles.js</title>
  <meta name="description" content="particles.js is a lightweight JavaScript library for creating particles.">
  <meta name="author" content="Vincent Garreau" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
 
     <link rel="stylesheet" media="screen" href="{{ asset('particles/css/style.css')}}">

    <!-- Styles -->
      

 
</head>

<body>
   <!-- count particles -->
{{-- <div class="count-particles">
    <span class="js-count-particles">--</span> particles
</div> --}}
  
  <!-- particles.js container -->
  <div id="particles-js"></div>
 

<script src="{{ asset('particles.js')}}"></script>
<script src="{{ asset('particles/js/app.js')}}"></script>
<script src="{{ asset('particles/js/lib/stats.js')}}"></script>

{{-- <script>
  var count_particles, stats, update;
  stats = new Stats;
  stats.setMode(0);
  stats.domElement.style.position = 'absolute';
  stats.domElement.style.left = '0px';
  stats.domElement.style.top = '0px';
  document.body.appendChild(stats.domElement);
  count_particles = document.querySelector('.js-count-particles');
  update = function() {
    stats.begin();
    stats.end();
    if (window.pJSDom[0].pJS.particles && window.pJSDom[0].pJS.particles.array) {
      count_particles.innerText = window.pJSDom[0].pJS.particles.array.length;
    }
    requestAnimationFrame(update);
  };
  requestAnimationFrame(update);
</script> --}}
</body>

</html>
