@extends('layouts.app')

@section('content')
    {{-- Section 02: Interactive Three.js Hero Section --}}
    <x-sections.hero
        :proposed-services="$proposedServices"
        :solution-pillars="$solutionPillars"
    />

    {{-- Section 03: Technology Ecosystem --}}
    <x-sections.tech-ecosystem
        :ecosystem="$ecosystem"
    />

    {{-- Section 04: Our Services (10 Proposed Service Categories Bento Grid) --}}
    <x-sections.services-bento
        :proposed-services="$proposedServices"
    />

    {{-- Section 05: FlowIQ Automation Lab (Interactive 6-Stage Workflow Simulation) --}}
    <x-sections.automation-lab
        :automation-lab="$automationLab"
    />

    {{-- Section 06: Industries (8 Target Sectors) --}}
    <x-sections.industries-grid
        :industries="$industries"
    />

    {{-- Section 07: Why FlowIQ (7 Core Brand Principles) --}}
    <x-sections.why-flowiq
        :why-flowiq="$whyFlowiq"
    />

    {{-- Section 08: How We Work (7-Stage Delivery Timeline) --}}
    <x-sections.process-timeline
        :process-steps="$processSteps"
    />

    {{-- Section 09: Security and Trust --}}
    <x-sections.security-trust
        :security-trust="$securityTrust"
    />

    {{-- Section 10: About FlowIQ Technologies --}}
    <x-sections.about-flowiq
        :about-flowiq="$aboutFlowiq"
    />

    {{-- Section 11: Reference Blueprints and Demonstrations --}}
    <x-sections.demonstrations
        :demonstrations="$demonstrations"
    />

    {{-- Section 12: Frequently Asked Questions --}}
    <x-sections.faq-accordion
        :faqs="$faqs"
    />

    {{-- Section 13: Consultation CTA & UI Preview Form --}}
    <x-sections.consultation-form
        :consultation="$consultation"
    />
@endsection
