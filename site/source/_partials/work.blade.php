<section id="work" class="section">
    <div class="section-head">
        <h2 class="disp h2">{{ $t->workTitle }}</h2>
    </div>
    <div class="bentogrid">
        @foreach ($t->work as $w)
            <article class="card proj {{ $w->size }}">
                <div class="mock" aria-hidden="true">
                    <span class="mono mock-num">{{ $w->num }}</span>
                    <div class="mock-browser">
                        <div class="mock-bar"><span></span><span></span><span></span></div>
                        <div class="mock-screen{{ $w->image ? ' has-img' : '' }}">
                            @if ($w->image)
                                <img src="{{ $page->baseUrl }}{{ $w->image }}" alt="" loading="lazy">
                            @else
                                <span class="disp mock-title">{{ $w->name }}</span>
                                <span class="mono mock-label">[{{ $t->shot }}]</span>
                            @endif
                        </div>
                    </div>
                    @if ($w->phone)
                        <div class="mock-phone">
                            @if (is_string($w->phone))
                                <div class="mock-phone-screen has-img"><img src="{{ $page->baseUrl }}{{ $w->phone }}" alt="" loading="lazy"></div>
                            @else
                                <div class="mock-phone-screen"><span></span></div>
                            @endif
                        </div>
                    @endif
                </div>
                <div class="proj-body">
                    <div class="proj-head">
                        <div class="proj-titles">
                            <h3 class="disp">{{ $w->name }}</h3>
                            <span class="proj-alt">{{ $w->alt }}</span>
                        </div>
                        @if ($w->url)
                            <a class="go" href="{{ $w->url }}" aria-label="{{ $t->visit }}: {{ $w->name }}" target="_blank" rel="noopener">@include('_partials.arrow')</a>
                        @endif
                    </div>
                    <p class="proj-desc">{{ $w->desc }}</p>
                    <div class="tags">
                        @foreach ($w->tags as $tag)
                            <span class="tag">{{ $tag }}</span>
                        @endforeach
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>
