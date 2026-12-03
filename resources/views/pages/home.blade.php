@extends('layouts.app')
@section('title', 'Metromill')
@section('meta_description', 'Supplier Manager Hotel is the operating desk Metromill uses in Madrid for hospitality work: customers, stock, money, and the people on the hotel.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Madrid · Hospitality</p>
<h1>Supplier Manager Hotel</h1>
<p>Supplier Manager Hotel is the operating desk Metromill uses in Madrid for hospitality work: customers, stock, money, and the people on the hotel.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Metromill</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Metromill keeps</h2>
<p class="lede">These six books are the operating record for Supplier Manager Hotel. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Supplier Manager Hotel</h3><p>Folio, Room, Checked in, Due</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Supplier Manager Hotel</h3><p>Guest, Folio, Nights, Due</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Metromill</h3><p>Money record, Due, Tax, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Madrid</h3><p>Person, Hourly rate, Hours this week, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Supplier Manager Hotel</h3><p>Supplier, Pack quantity, Supplier contact, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Metromill</h3><p>Entry, Location, Follow up, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Metromill Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@supplier-manager-hotel.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@supplier-manager-hotel.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
