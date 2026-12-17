@extends('master')

@section('title', 'Thank You | FindStudyRoom')
@section('meta_description', 'Thank you for reaching out to FindStudyRoom. Our team or institute counsellor will connect with you shortly.')
@section('meta_robots', 'noindex, nofollow')
@section('google_ads_conversion', '1')

@section('content')
<section class="pt-20 pb-24 bg-slate-50 min-h-[70vh] flex items-center">
  <div class="max-w-2xl mx-auto px-4 sm:px-6 w-full">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-lg p-8 sm:p-12 text-center space-y-5">
      <div class="w-16 h-16 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center mx-auto">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
        </svg>
      </div>
      <h1 class="text-3xl sm:text-4xl font-bold text-slate-900">Thank You! Request Received</h1>
      <p class="text-base text-slate-600 leading-relaxed">
        {{ session('success') ?: 'Your submission has been received successfully. A representative will reach out to you shortly.' }}
      </p>
      <div class="pt-4 flex flex-wrap items-center justify-center gap-3">
        <a href="{{ url('/') }}" class="px-6 py-3 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-semibold text-sm transition">
          Back to Home
        </a>
        <a href="{{ route('libraries.all') }}" class="px-6 py-3 rounded-xl border border-slate-300 hover:bg-slate-100 text-slate-800 font-semibold text-sm transition">
          Explore Study Libraries
        </a>
      </div>
    </div>
  </div>
</section>
@endsection
