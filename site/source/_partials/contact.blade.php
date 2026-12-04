<section id="contact" class="contact">
    <div class="ctpanel">
        <div class="ct-glow" aria-hidden="true"></div>
        <h2 class="disp">{{ $t->contactTitle }}</h2>
        <p>{{ $t->contactSub }}</p>
        <div class="ct-actions">
            <a class="btn btn-lg btn-accent" href="{{ $mail }}">@include('_partials.mail-icon') {{ $t->c1 }}</a>
            <a class="btn btn-lg btn-outline" href="{{ $whatsapp }}" @if ($whatsappNumber) target="_blank" rel="noopener" @endif>{{ $t->c2 }}</a>
            <a class="btn btn-lg btn-outline" href="{{ $linkedin }}" @if ($contact->linkedin) target="_blank" rel="noopener" @endif>{{ $t->c3 }} @include('_partials.arrow')</a>
        </div>
    </div>
</section>
