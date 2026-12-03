@extends('layouts.app')
@section('title', 'Amberandco')
@section('meta_description', 'File Sharing Clinic is the operating desk Amberandco uses in Shanghai for healthcare work: customers, stock, money, and the people on the clinic.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Shanghai · Healthcare</p>
<h1>File Sharing Clinic</h1>
<p>File Sharing Clinic is the operating desk Amberandco uses in Shanghai for healthcare work: customers, stock, money, and the people on the clinic.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Amberandco</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Amberandco keeps</h2>
<p class="lede">These six books are the operating record for File Sharing Clinic. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>File Sharing Clinic</h3><p>Chart, Clinician, Fee, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · File Sharing Clinic</h3><p>Patient, Chart, Visits, Next visit</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Amberandco</h3><p>Reference, Currency, Issued, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Shanghai</h3><p>Phone, Hours this week, Overtime ok, Crew note</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · File Sharing Clinic</h3><p>Supplier SKU, Last cost, Quality ok, Supply note</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Amberandco</h3><p>File reference, Next step, Extra note, Time</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Amberandco Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@file-sharing-clinic.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@file-sharing-clinic.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
