@extends('layouts.app')
@section('title', 'Mapledock')
@section('meta_description', 'Wholesale Backup is the operating desk Mapledock uses in Doha for wholesale work: customers, stock, money, and the people on the warehouse.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Doha · Wholesale</p>
<h1>Wholesale Backup</h1>
<p>Wholesale Backup is the operating desk Mapledock uses in Doha for wholesale work: customers, stock, money, and the people on the warehouse.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Mapledock</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Mapledock keeps</h2>
<p class="lede">These six books are the operating record for Wholesale Backup. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Wholesale Backup</h3><p>Order number, Account, Channel, Amount</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Wholesale Backup</h3><p>Account, Contact, Channel, Window end</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Mapledock</h3><p>Currency, Approved, Issued, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Doha</h3><p>Station, Overtime ok, Badge, Crew note</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Wholesale Backup</h3><p>Supplier SKU, Supplier contact, Minimum order, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Mapledock</h3><p>Owner, Location, Follow up, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Mapledock Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@wholesale-backup.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@wholesale-backup.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
