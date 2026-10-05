@extends('layouts.public')

@section('title', app()->getLocale() === 'hi' 
    ? 'मिशन सामर्थ्य — स्वस्थ बचपन • समर्थ युवा • सक्षम सखी — समृद्ध बारां | जिला प्रशासन, बारां' 
    : 'Mission Samarthya — Swastha Bachpan • Samarth Yuva • Saksham Sakhi — Samriddh Baran | District Administration, Baran')

@section('content')
    <!-- 1. Hero Section -->
    @include('public.partials.hero')

    <!-- 2. Guiding Vision & Core Principles (About Mission Samarthya) -->
    @include('public.partials.vision')

    <!-- 3. Three Major Domains Showcase (Programs) -->
    @include('public.partials.domains')

    <!-- 4. Portal-Driven Live Impact Statistics -->
    @include('public.partials.statistics')

    <!-- 5. 8 Pillars of Programme Capability -->
    @include('public.partials.capabilities')

    <!-- 6. Pillar 01 Deep-Dive: Swastha Bachpan -->
    @include('public.partials.swastha_bachpan')

    <!-- 7. Pillar 02 Deep-Dive: Samarth Yuva / Samarthya Kendra -->
    @include('public.partials.samarth_yuva')

    <!-- 8. Pillar 03 Deep-Dive: Saksham Sakhi -->
    @include('public.partials.saksham_sakhi')

    <!-- 9. Field Voices, Student Stories & Published Press Clippings -->
    @include('public.partials.stories')

    <!-- 10. Categorized Photo Gallery & Field Glimpses -->
    @include('public.partials.gallery')

    <!-- 11. Guiding Leadership (Hon'ble PM & Hon'ble CM) -->
    @include('public.partials.leadership')

    <!-- 12. District Administration Contact & Office Coordinates -->
    @include('public.partials.contact')
@endsection
