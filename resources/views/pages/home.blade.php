@extends('layouts.app')
@section('title', 'Mapleforge')
@section('meta_description', 'Manufacturing Event Planner is the operating desk Mapleforge uses in Dubai for manufacturing work: customers, stock, money, and the people on the plant.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Dubai · Manufacturing</p>
<h1>Manufacturing Event Planner</h1>
<p>Manufacturing Event Planner is the operating desk Mapleforge uses in Dubai for manufacturing work: customers, stock, money, and the people on the plant.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Mapleforge</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Mapleforge keeps</h2>
<p class="lede">These six books are the operating record for Manufacturing Event Planner. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Manufacturing Event Planner</h3><p>Work order, Batch, Good quantity, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Manufacturing Event Planner</h3><p>Account, Contact, City, Due</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Mapleforge</h3><p>Payer, Due, Net, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dubai</h3><p>Role title, Hourly rate, Hired, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Manufacturing Event Planner</h3><p>Item, Pack quantity, Next delivery, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Mapleforge</h3><p>Owner, Witness, Minutes, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Mapleforge Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@manufacturing-event-planner.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@manufacturing-event-planner.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
