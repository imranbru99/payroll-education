@extends('layouts.app')
@section('title', 'Harborroom')
@section('meta_description', 'For education in Nairobi, Harborroom uses Payroll Education instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Nairobi · Education</p>
<h1>Payroll Education</h1>
<p>For education in Nairobi, Harborroom uses Payroll Education instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Harborroom</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Harborroom keeps</h2>
<p class="lede">These six books are the operating record for Payroll Education. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Payroll Education</h3><p>Pay period, Worker, Gross, Paid on</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Payroll Education</h3><p>Learner, Guardian, Attendance, Enrolled</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Harborroom</h3><p>Currency, Approved, Money note, Issued</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Nairobi</h3><p>Phone, Hired, Station, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Payroll Education</h3><p>Tax number, Currency, Pack quantity, Last cost</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Harborroom</h3><p>Owner, Follow up, Closed, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Harborroom Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@payroll-education.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@payroll-education.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
