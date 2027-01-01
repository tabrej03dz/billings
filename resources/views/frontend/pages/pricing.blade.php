@extends('frontend.site')
@section('lang', 'hi-Latn')
@section('title', 'Price aur plan')
@section('description', 'MyVictory Billing ke saare plan aur daam. GST billing, stock aur udhaar ka hisaab. Free trial ke baad plan chuniye.')
@section('lead', 'Free trial se shuru kariye. Daam par 18% GST alag hai.')

@section('content')
<div class="pl">
@forelse($plans as $plan)
<div class="{{ $plan->is_recommended ? 'y' : '' }}">
<h2 style="font-size:28px">{{ $plan->name }}</h2>
@if($plan->subtitle)<p style="margin-top:4px">{{ $plan->subtitle }}</p>@endif
<p class="pr">₹{{ number_format((float) $plan->price, 0) }}</p>
<p style="margin-top:4px">{{ $plan->duration_days >= 360 ? 'ek saal ke liye' : $plan->duration_days.' din ke liye' }}, GST jodkar ₹{{ number_format((float) $plan->price * 1.18, 2) }}</p>
<ul>@foreach($plan->planFeatures as $feature)<li>{{ $feature->title }}</li>@endforeach</ul>
<div class="row"><a class="btn" href="{{ url('/ad') }}?open_register=1&plan_id={{ $plan->id }}&trial=1">{{ (int) config('services.plans.trial_days', 7) }} din free chalaiye</a><a class="btn o" href="{{ route('plan.payment', $plan) }}">Abhi kharidein</a></div>
</div>
@empty
<p>Plan ki jaankari ke liye <a href="/contact-us">sampark kariye</a>.</p>
@endforelse
</div>
<p class="note" style="margin-top:22px">Digital service hone ke kaaran activation ke baad aam taur par refund nahi hota. <a href="/refund-policy">Refund policy</a></p>
@endsection
