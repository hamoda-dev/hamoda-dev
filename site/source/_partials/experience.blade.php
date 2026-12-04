<section id="experience" class="section section-exp">
    <div class="section-head">
        <span class="eyebrow">{{ $t->expLabel }}</span>
        <h2 class="disp h2">{{ $t->expTitle }}</h2>
    </div>
    <ol class="tl">
        @foreach ($t->exp as $e)
            <li class="tlrow">
                <div class="tlwhen">
                    <span class="mono" dir="auto">{{ $e->when }}</span>
                    @if ($e->current)
                        <span class="now-tag">{{ $t->nowTag }}</span>
                    @endif
                </div>
                <div class="tldot">
                    <span class="{{ $e->current ? 'dot-now' : 'dot-past' }}"></span>
                </div>
                <div class="card exp-card">
                    <div class="exp-head">
                        <h3 class="disp">{{ $e->role }}</h3>
                        <span class="exp-org">{{ $e->org }}</span>
                    </div>
                    <p>{{ $e->desc }}</p>
                </div>
            </li>
        @endforeach
    </ol>
</section>
