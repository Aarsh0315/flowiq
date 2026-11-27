@extends('layouts.app')

@section('content')
    {{-- Section 01: Interactive Sculptural Three.js Hero --}}
    <x-sections.hero />

    {{-- Section 02: Compact Technology Ecosystem Showcase --}}
    <x-sections.tech-ecosystem
        :ecosystem="$ecosystem"
    />

    {{-- Section 03: Featured Products Showcase (6 Products with Original Mockup Illustrations) --}}
    <x-sections.featured-products
        :featured-products="$featuredProducts"
    />

    {{-- Section 04: Custom Technology Services (5 Outcome-Focused Services) --}}
    <x-sections.services-bento
        :custom-services="$customServices"
        :proposed-services="$proposedServices"
    />

    {{-- Section 05: Why FlowIQ, About & Security Trust --}}
    <x-sections.why-flowiq
        :why-flowiq="$whyFlowiq"
        :security-trust="$securityTrust"
        :about-flowiq="$aboutFlowiq"
    />

    {{-- Section 06: Strong Consultation & Product Walkthrough CTA --}}
    <x-sections.consultation-form
        :consultation="$consultation"
    />
@endsection
