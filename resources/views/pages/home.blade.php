@extends('layouts.app')

@section('content')
    {{-- Section 02: Interactive Three.js Hero Section --}}
    <x-sections.hero
        :proposed-services="$proposedServices"
        :solution-pillars="$solutionPillars"
    />
@endsection
