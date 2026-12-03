@extends('layouts.app')
@section('title', 'Juniperwest')
@section('meta_description', 'In Amsterdam, Juniperwest runs Business Complete as the daily book of the desk, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Amsterdam · Local business</p>
<h1>Business Complete</h1>
<p>In Amsterdam, Juniperwest runs Business Complete as the daily book of the desk, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Juniperwest</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Juniperwest keeps</h2>
<p class="lede">These six books are the operating record for Business Complete. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Business Complete</h3><p>Job title, Booked for, Due, Priority</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Business Complete</h3><p>Account, Phone, City, Window start</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Juniperwest</h3><p>Money record, Payer, Chase on, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Amsterdam</h3><p>Person, Shift, Hourly rate, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Business Complete</h3><p>Supplier, Supplier SKU, Last cost, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Juniperwest</h3><p>Entry, Time, Location, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Juniperwest Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@business-complete.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@business-complete.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
