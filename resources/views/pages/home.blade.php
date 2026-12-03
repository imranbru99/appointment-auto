@extends('layouts.app')
@section('title', 'Ivoryloft')
@section('meta_description', 'Ivoryloft\'s Appointment Auto is the automotive record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Sydney · Automotive</p>
<h1>Appointment Auto</h1>
<p>Ivoryloft\'s Appointment Auto is the automotive record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Ivoryloft</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Ivoryloft keeps</h2>
<p class="lede">These six books are the operating record for Appointment Auto. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Appointment Auto</h3><p>Visit, Booked for, Fee, Odometer</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Appointment Auto</h3><p>Account, Contact, Due, Priority</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Ivoryloft</h3><p>Payer, Tax, Reference, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Sydney</h3><p>Role title, Hours this week, Skill, Crew note</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Appointment Auto</h3><p>Item, Minimum order, Quality ok, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Ivoryloft</h3><p>Owner, Location, Severity, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Ivoryloft Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@appointment-auto.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@appointment-auto.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
