@extends('layouts.app')

@section('headerscripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.5.1/dropzone.js" integrity="sha256-awEOL+kdrMJU/HUksRrTVHc6GA25FvDEIJ4KaEsFfG4=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.5.1/dropzone.css" integrity="sha256-0Z6mOrdLEtgqvj7tidYQnCYWG3G2GAIpatAWKhDx+VM=" crossorigin="anonymous" />
@endsection

@section('footerscripts')
<script>
	Dropzone.options.myDropzone = {
			paramName: 'file',
			maxFilesize: 10, // MB
			maxFiles: 50,
			acceptedFiles: ".jpeg,.jpg,.png,.gif",
			// init: function() {
			// 		this.on("success", function(file, response) {
			// 				var a = document.createElement('span');
			// 				a.className = "thumb-url btn btn-primary";
			// 				a.setAttribute('data-clipboard-text','{{url('/uploads')}}'+'/'+response);
			// 				a.innerHTML = "copy url";
			// 				file.previewTemplate.appendChild(a);
			// 		});
			// }
	};
</script>

@endsection


@section('content')

@guest

<script type="text/javascript">
	window.location = "/login";//here double curly bracket
</script>

@endguest
@auth

<section class="section">
	<div class="container">
		<h1 class="title is-spaced mt-4">Photos</h1>
		<p>&nbsp;</p>
		<div class="container">
		<div class="row">
				<div class="col-md-12">
				<h3><i class="fas fa-camera"></i> Official Photos</h3>
				<p>We'll have the official photos up here a month or two after the wedding &mdash; we'll be sure to let you know when they're ready.</p>
				</div>
		</div>
			<div class="row">
				<div class="col-md-8">
				<h3 class="mt-5"><i class="fas fa-mobile"></i> Your photos</h3>
				<p>We would love it if you shared your photos with us &mdash; it'd be great to see the day from your perspective.</p>
				<h5 class="mt-4">Upload photos</h5>
				<div class="d-none d-lg-block">You can share up to 50 photos with us below (so pick your favourites!).</div>
					<div class="d-lg-none">You can share up to 50 photos with us, directly from your phone/tablet.</div>
					<p>&nbsp;</p>
				<form action="{{ url('/upload') }}" enctype="multipart/form-data" class="dropzone" id="my-dropzone">
					<div class="d-lg-none"><div class="dz-message" data-dz-message><span>Tap here to select photos</span></div></div>
					<div class="d-none d-lg-block"><div class="dz-message" data-dz-message><span>Drag &amp; drop photos here or click to select photos</span></div></div>
					{{ csrf_field() }}
			</form>
			</div>
			<div class="col-md-4">
				<h3 class="mt-5 mb-3"><i class="fab fa-instagram"></i>&nbsp;Instagram</h3>
				<h4 class="mt-3 mb-3">Follow Us!</h4>
				<p>We're on Instagram as @DanandWill19</p>
				<p><a class="btn btn-outline-secondary btn-sm float-right" href="https://instagram.com/DanandWill19"><i class="far fa-address-card"></i>&nbsp;Follow Us</a></p>
				<h4 class="mt-3 mb-3">Tag us!</h4>
				<p>Either tag our account (@DanandWill19) or use the hastag #DanandWill &mdash; or both!</p>
			</div>
		</div>
	</div>
</section>

@endauth
@endsection
