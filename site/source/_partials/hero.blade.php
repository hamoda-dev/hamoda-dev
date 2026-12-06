<section class="hero">
    <div class="hero-text">
        <h1 class="disp rise d1">{{ $t->hi }} <span class="wave nowrap">{{ $t->name }}</span><span class="accent-dot">.</span></h1>
        <p class="hero-lead rise d2">{!! $t->lead !!}</p>
        <div class="hero-ctas rise d3">
            <a class="btn btn-lg btn-accent" href="{{ $mail }}">@include('_partials.mail-icon') {{ $t->cta1 }}</a>
            <a class="btn btn-lg btn-ghost" href="{{ $cv }}" @if ($contact->cv) download="Mohammed-Hamoda-CV.pdf" @endif>{{ $t->cta2 }}</a>
        </div>
    </div>
    <div class="hero-photo rise d2">
        <div class="pf">
            <div class="pf-shadow" aria-hidden="true"></div>
            <div class="pf-line" aria-hidden="true"></div>
            <div class="pf-back" aria-hidden="true"></div>
            <div class="pf-front">
                <div class="pf-ring" aria-hidden="true"></div>
                <div class="pf-ring2" aria-hidden="true"></div>
                <img class="pf-img" src="{{ $page->baseUrl }}/assets/images/hamoda.webp" alt="{{ $t->photoAlt }}" width="720" height="802">
                <div class="pf-shade" aria-hidden="true"></div>
            </div>
            <svg class="pf-wave" aria-hidden="true" viewBox="0 0 120 24" fill="none" stroke="var(--accent)" stroke-width="4" stroke-linecap="round"><path d="M4 12 Q 14 2 24 12 T 44 12 T 64 12 T 84 12 T 104 12 T 116 8"/></svg>
            <svg class="pf-spark floaty" aria-hidden="true" viewBox="0 0 24 24" fill="var(--accent)"><path d="M12 0c.6 6.4 5.6 11.4 12 12-6.4.6-11.4 5.6-12 12-.6-6.4-5.6-11.4-12-12C6.4 11.4 11.4 6.4 12 0z"/></svg>
            <svg class="pf-spark pf-spark-sm floaty" aria-hidden="true" viewBox="0 0 24 24" fill="var(--accent)"><path d="M12 0c.6 6.4 5.6 11.4 12 12-6.4.6-11.4 5.6-12 12-.6-6.4-5.6-11.4-12-12C6.4 11.4 11.4 6.4 12 0z"/></svg>
        </div>
    </div>
</section>
