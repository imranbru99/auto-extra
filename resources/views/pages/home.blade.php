@extends('layouts.app')
@section('title', 'Quietpoint')
@section('meta_description', 'Quietpoint keeps Auto Extra on one screen so a local business team in Jakarta can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Jakarta · Local business</p>
<h1>Auto Extra</h1>
<p>Quietpoint keeps Auto Extra on one screen so a local business team in Jakarta can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Quietpoint</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Quietpoint keeps</h2>
<p class="lede">These six books are the operating record for Auto Extra. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Auto Extra</h3><p>Job title, Booked for, Charge, Channel</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Auto Extra</h3><p>Account, Phone, City, Account note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Quietpoint</h3><p>Currency, Late fee, Approved, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Jakarta</h3><p>Badge, Crew note, Emergency contact, Language</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Auto Extra</h3><p>Supplier, Item, Supplier SKU, Pack quantity</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Quietpoint</h3><p>Entry, Happened, Time, Closed</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Quietpoint Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@auto-extra.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@auto-extra.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
