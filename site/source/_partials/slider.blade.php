{{-- Up to five slides: the wide screenshots, then the phone screenshots together on one slide. --}}
@php
    [$tall, $wide] = $images->partition(function ($image) use ($page) {
        [$width, $height] = $page->imageSize($image);

        return $height > $width;
    });
    $slides = $wide->take($tall->isEmpty() ? 5 : 4)->map(fn ($image) => [$image])->values();
    if ($tall->isNotEmpty()) {
        $slides->push($tall->take(3)->all());
    }
@endphp
<div class="slider" data-slider>
    <div class="slider-track">
        @foreach ($slides as $slide)
            <div class="slide{{ count($slide) > 1 || $tall->contains(head($slide)) ? ' slide-tall' : '' }}">
                @foreach ($slide as $image)
                    @php([$width, $height] = $page->imageSize($image))
                    <img src="{{ $page->baseUrl }}{{ $image }}" alt="{{ $w->name }}: {{ $t->shot }} {{ $loop->parent->iteration }}" width="{{ $width }}" height="{{ $height }}" @if ($width / $height > 1.8) class="slide-fit" @endif loading="{{ $eager && $loop->parent->first ? 'eager' : 'lazy' }}">
                @endforeach
            </div>
        @endforeach
    </div>
    <div class="slider-nav">
        @foreach ($slides as $slide)
            <button type="button" aria-label="{{ $t->shot }} {{ $loop->iteration }} / {{ $loop->count }}" @if ($loop->first) aria-current="true" @endif></button>
        @endforeach
    </div>
</div>
