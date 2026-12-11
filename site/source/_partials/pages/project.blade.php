@php
    $details = $project[$page->lang];

    // The three projects after this one, starting over from the first at the end of the list.
    $position = $t->work->search(fn ($w) => $w->slug === $page->slug);
    $related = $t->work->slice($position + 1)->concat($t->work->take($position))->take(3);
@endphp
<header class="page-head">
    <a class="eyebrow rise" href="{{ $home }}work/">{{ $t->projects }}</a>
    <h1 class="disp rise d1">{{ $work->name }}</h1>
    <p class="page-lead rise d2">{{ $details->tagline }}</p>
    <div class="tags rise d2">
        @foreach ($work->tags as $tag)
            <span class="tag">{{ $tag }}</span>
        @endforeach
    </div>
    <a class="author rise d3" href="{{ $home }}">@include('_partials.author') {{ $t->photoAlt }}</a>
</header>

<div class="case">
    <article class="case-text">
        @foreach ($t->sections as $key => $heading)
            {{-- Sections without text (e.g. stack and role until they're written) are left out. --}}
            @continue(! $details[$key] || $details[$key]->isEmpty())
            <section class="case-section">
                <h2 class="disp">{{ $heading }}</h2>
                @if ($key === 'features')
                    <ul>
                        @foreach ($details->features as $feature => $text)
                            <li><strong>{{ $feature }}:</strong> {{ $text }}</li>
                        @endforeach
                    </ul>
                @else
                    @foreach ($details[$key] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                @endif
            </section>
        @endforeach
        @if ($work->url)
            <a class="btn btn-lg btn-accent case-visit" href="{{ $work->url }}" target="_blank" rel="noopener">{{ $t->visitProject }} @include('_partials.arrow')</a>
        @endif
    </article>

    <div class="case-shots">
        @foreach ($project->images as $image)
            @php([$width, $height] = $page->imageSize($image))
            <img class="shot{{ $height > $width ? ' shot-tall' : '' }}" src="{{ $page->baseUrl }}{{ $image }}" alt="{{ $work->name }}: {{ $t->shot }} {{ $loop->iteration }}" width="{{ $width }}" height="{{ $height }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
        @endforeach
    </div>
</div>

<section class="section">
    <div class="section-head">
        <h2 class="disp h2">{{ $t->related }}</h2>
    </div>
    <div class="bentogrid">
        @foreach ($related as $w)
            @include('_partials.project-card', ['size' => 'b4'])
        @endforeach
    </div>
</section>
