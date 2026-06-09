@extends('layouts.app')

@section('content')

<section class="section">
	<div class="container">
		<h1 class="title is-spaced mt-4">Privacy &amp; Cookies</h1>
		<p>&nbsp;</p>
		<div class="container">
			<div class="row">
				<div class="col-md-12">
                <p>The purpose of this privacy policy is to outline&nbsp;<strong>what data we collect</strong>,&nbsp;<strong>what data third parties share with us</strong> and&nbsp;<strong>why we collect &amp; use this data</strong>.</p>
                <h3 class="mt-4 mb-3">What data we collect</h3>
                <p>We collect personal, identifiable data, which may include:</p>
                <ul>
                <li>Your name;</li>
                <li>Your email address;</li>
                <li>Your postal address.</li>
                </ul>
                <p>We use a private installation of the analytics system Matomo which may also collect the following information:</p>
                <ul>
                <li>Web browser type and version (<em>automatically collected</em>);</li>
                <li>Operating system and device type (<em>automatically collected</em>);</li>
                <li>IP address <em>(automatically collected</em> with anonymisation at source of the final byte).</li>
                </ul>
                <h4 class="mt-4 mb-3">Cookies</h4>
                <p>The following&nbsp;<strong>essential, functional</strong> cookies are used on this site:</p>
                <ul>
                <li>A session cookie, to enable you to log-in to the website;</li>
                <li>Cookies set by Stripe to identify fraudulent use of payment cards;</li>
                <li>Cookies used by Cloudflare to identify malicious attempts to access this website.</li>
                </ul>
                <p>The following&nbsp;<strong>optional, analytics</strong> cookies are used on this site:</p>
                <ul>
                <li>Cookies set by Matomo in order to identify unique visitors to the website.</li>
                </ul>
                <p>We honour the "do not track" setting in your web browser. If you want to opt out analytics collection, please enable this setting.</p>
                <h3 class="mt-4 mb-3">What data third parties share with us</h3>
                <p>We&nbsp;<strong>do not</strong> collect payment details ourselves, rather relying on externally audited, PCI compliant third party services.</p>
                <h4 class="mt-4 mb-3">Stripe</h4>
                <p>Stripe is a <a href="https://stripe.com/docs/security">fully PCI DSS compliant</a> payment processor.</p>
                <p>Stripe provide us with a unique transaction reference for each payment made through their system on our behalf. This transaction reference can be matched with further transaction metadata held on Stripe's system (in accordance with PCI DSS).</p>
                <p>We have integrated Stripe using "Stripe Elements" which means that&nbsp;<strong>at no point</strong> do payment card details touch our servers. When the payment form is submitted, these details are transmitted securely and directly to Stripe through your web browser.</p>
                <h4 class="mt-4 mb-3">Monzo</h4>
                <p>Monzo Bank Ltd. is&nbsp;authorised by the Prudential Regulation Authority (PRA) and regulated by the Financial Conduct Authority and the PRA. When a bank transfer (through the Faster Payments Scheme) is made to our account, the metadata associated with this transaction is sent by Monzo to us.</p>
                <p>We use the transaction reference from this payment metadata to match payments to gift pledges. We additionally store Monzo's unique transaction reference ID. We do not store any further personally identifiable material, including bank account numbers or sort codes, on our systems.</p>
                <h3 class="mt-4 mb-3">Why we collect &amp; use this data</h3>
                <p>We collect and use this data for the following purposes:</p>
                <ul>
                <li>To enable you to register and log in to this website;</li>
                <li>To enable us to contact you, by email and post, with transactional communications (e.g. confirmation of an action);</li>
                <li>To enable us to contact you, by email and post, with important information about the wedding. You can opt out of these emails at any time;</li>
                <li>To enable you to select and pay for gifts;</li>
                <li>To identify bugs, errors and difficulties in order to continually update this service.</li>
                </ul>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection