@extends('layouts.app')

@section('content')
    {{-- 1. Hero Section with Architectural Five-Channel Three.js Visual --}}
    <x-sections.hero />

    {{-- 2. Brief FlowIQ Introduction --}}
    <x-sections.flowiq-intro :intro="$intro" />

    {{-- 3. Editorial Five-Product Showcase --}}
    <x-sections.featured-products :featured-products="$featuredProducts" />

    {{-- 4. Concise Business Benefits --}}
    <x-sections.business-benefits :benefits="$benefits" />

    {{-- 5. Book a Demo Call to Action --}}
    <x-sections.book-demo-cta />
@endsection
