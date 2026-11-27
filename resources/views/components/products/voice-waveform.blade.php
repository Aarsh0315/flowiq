<div class="voice-waveform" aria-hidden="true">
    @foreach ([8, 16, 24, 15, 37, 53, 29, 68, 52, 28, 61, 44, 78, 50, 24, 45, 30, 68, 82, 57, 34, 52, 37, 19, 43, 21, 12, 19, 8] as $height)
        <span style="--bar-height: {{ $height }}%; --bar-index: {{ $loop->index }}"></span>
    @endforeach
</div>
