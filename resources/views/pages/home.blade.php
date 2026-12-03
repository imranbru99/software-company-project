@extends('layouts.app')
@section('title', 'Cedarhall')
@section('meta_description', 'Open Cedarhall when the desk in Dubai needs Software Company Project handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Dubai · Local business</p>
<h1>Software Company Project</h1>
<p>Open Cedarhall when the desk in Dubai needs Software Company Project handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Cedarhall</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Cedarhall keeps</h2>
<p class="lede">These six books are the operating record for Software Company Project. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Software Company Project</h3><p>Job code, Client, Job state, Job title</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Software Company Project</h3><p>Account, Contact, Amount, External reference</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Cedarhall</h3><p>Reference, Currency, Money note, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dubai</h3><p>Language, Hourly rate, Hours this week, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Software Company Project</h3><p>Tax number, Pack quantity, Preferred, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Cedarhall</h3><p>Location, Follow up, Closed, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Cedarhall Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@software-company-project.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@software-company-project.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
