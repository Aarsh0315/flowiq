{!! $brand !!}

{!! $title !!}

{!! $intro !!}

Reference: {!! $reference !!}
@foreach ($details as $label => $value)
{!! $label !!}: {!! $value !!}
@endforeach
@if ($url)

{!! $linkLabel !!}: {!! $url !!}
@endif

{!! $tagline !!}
