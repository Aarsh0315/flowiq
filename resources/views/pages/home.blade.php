@extends('layouts.app')

@section('content')
    {{-- Hero Section with Interactive Three.js Flowing Ribbon Visual --}}
    <x-sections.hero />

    {{-- Compact Technology Ecosystem Showcase --}}
    <x-sections.tech-ecosystem
        :ecosystem="$ecosystem"
    />

    {{-- Six Primary Services Categories --}}
    <x-sections.services-bento
        :primary-services="$primaryServices"
        :proposed-services="$proposedServices"
    />

    {{-- Simplified Interactive Automation Demonstration (with Expandable Advanced View) --}}
    <x-sections.automation-lab
        :automation-lab="$automationLab"
    />

    {{-- Consolidated Business Solutions & Industries --}}
    <x-sections.industries-grid
        :industries="$industries"
        :demonstrations="$demonstrations"
    />

    {{-- Consolidated Why FlowIQ, Principles & Security Trust --}}
    <x-sections.why-flowiq
        :why-flowiq="$whyFlowiq"
        :security-trust="$securityTrust"
    />

    {{-- Simplified 4-Step Process --}}
    <x-sections.process-timeline
        :public-process-steps="$publicProcessSteps"
        :process-steps="$processSteps"
    />

    {{-- Concise About FlowIQ --}}
    <x-sections.about-flowiq
        :about-flowiq="$aboutFlowiq"
    />

    {{-- Frequently Asked Questions --}}
    <x-sections.faq-accordion
        :faqs="$faqs"
    />

    {{-- Simplified Non-Transmitting Consultation Preview Form --}}
    <x-sections.consultation-form
        :consultation="$consultation"
    />
@endsection
