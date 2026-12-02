@extends('layouts.app')
@section('title', 'Amberdesk')
@section('meta_description', 'Restaurant Event Planner is the operating desk Amberdesk uses in Stockholm for restaurant work: customers, stock, money, and the people on the kitchen.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Stockholm · Restaurant</p>
<h1>Restaurant Event Planner</h1>
<p>Restaurant Event Planner is the operating desk Amberdesk uses in Stockholm for restaurant work: customers, stock, money, and the people on the kitchen.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Amberdesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Amberdesk keeps</h2>
<p class="lede">These six books are the operating record for Restaurant Event Planner. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Restaurant Event Planner</h3><p>Ticket, Table, Covers, Channel</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Restaurant Event Planner</h3><p>Guest, Favourite dish, Usual covers, Guest note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Amberdesk</h3><p>Money record, Due, Money state, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Stockholm</h3><p>Person, Phone, Hired, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Restaurant Event Planner</h3><p>Supplier, Last cost, Preferred, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Amberdesk</h3><p>Entry, Follow up, Closed, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Amberdesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@restaurant-event-planner.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@restaurant-event-planner.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
