@extends('layouts.app')
@section('title', 'Anchorwest')
@section('meta_description', 'Business Cloud is the operating desk Anchorwest uses in Buenos Aires for local business work: customers, stock, money, and the people on the desk.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Buenos Aires · Local business</p>
<h1>Business Cloud</h1>
<p>Business Cloud is the operating desk Anchorwest uses in Buenos Aires for local business work: customers, stock, money, and the people on the desk.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Anchorwest</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Anchorwest keeps</h2>
<p class="lede">These six books are the operating record for Business Cloud. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Business Cloud</h3><p>Job title, Booked for, Due, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Business Cloud</h3><p>Account, Phone, City, Quantity</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Anchorwest</h3><p>Money record, Payer, Paid, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Buenos Aires</h3><p>Person, Role title, Skill, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Business Cloud</h3><p>Supplier, Supplier SKU, Pack quantity, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Anchorwest</h3><p>Entry, Time, Location, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Anchorwest Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@business-cloud.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@business-cloud.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
