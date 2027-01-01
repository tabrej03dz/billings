@extends('frontend.site')
@section('lang', 'en')
@section('title', 'Contact us')
@section('description', 'Contact MyVictory Billing for a free demo, activation and support. Phone, WhatsApp, email and address in Kanpur.')
@section('lead', 'Get in touch for demo, activation and support.')

@section('content')
<div class="ct" id="contact">
<div><h2>MyVictory Billing Software</h2><dl>
<dt>Phone and WhatsApp</dt><dd><a href="https://wa.me/917753800444">+91 77538 00444</a></dd>
<dt>Email</dt><dd><a href="mailto:support@myvictory.in">support@myvictory.in</a></dd>
<dt>Address</dt><dd>73 Basement, Ekta Enclave Society, Lakhanpur, Khyora, Kanpur, Uttar Pradesh 208024</dd>
<dt>Business hours</dt><dd>Monday to Saturday, 10:00 AM to 7:00 PM</dd></dl></div>
<form action="{{ route('demo-requests.save') }}" method="POST">
@csrf
<h2 style="font-size:28px">Free demo maangiye</h2>
@if(session('success'))<p class="ok" role="status">{{ session('success') }}</p>@endif
@if($errors->any())<p class="bad" role="alert">{{ $errors->first() }}</p>@endif
<label class="f">Aapka naam<input name="name" value="{{ old('name') }}" required maxlength="255" autocomplete="name"></label>
<label class="f">Mobile number<input name="mobile" value="{{ old('mobile') }}" required maxlength="10" pattern="[6-9][0-9]{9}" inputmode="numeric" autocomplete="tel-national"></label>
<label class="f">Sheher<input name="city" value="{{ old('city') }}" maxlength="255" autocomplete="address-level2"></label>
<label class="f">Message<textarea name="message" rows="4" maxlength="2000">{{ old('message') }}</textarea></label>
<button class="btn b" type="submit">Demo request bhejein</button>
</form>
</div>
@endsection
