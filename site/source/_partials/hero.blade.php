<section class="hero">
    <div class="hero-text">
        <h1 class="disp rise d1">{{ $t->hi }} <span class="wave nowrap">{{ $t->name }}</span><span class="accent-dot">.</span></h1>
        <p class="hero-lead rise d2">{!! $t->lead !!}</p>
        <div class="hero-ctas rise d3">
            <a class="btn btn-lg btn-accent" href="{{ $mail }}">@include('_partials.mail-icon') {{ $t->cta1 }}</a>
            <a class="btn btn-lg btn-ghost" href="{{ $cv }}">{{ $t->cta2 }}</a>
        </div>
    </div>
    <div class="hero-photo rise d2">
        <div class="portrait">
            <div class="portrait-blob"></div>
            <div class="portrait-disc"></div>
            <div class="portrait-crop">
                <img src="{{ $page->baseUrl }}/assets/images/hamoda.webp" alt="{{ $t->photoAlt }}" width="720" height="802">
            </div>
        </div>
    </div>
</section>
