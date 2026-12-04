<section id="stack" class="section">
    <div class="section-head">
        <span class="eyebrow">{{ $t->stackLabel }}</span>
        <h2 class="disp h2">{{ $t->stackTitle }}</h2>
    </div>
    <div class="bentogrid">
        @foreach ($t->stack as $g)
            <div class="card b6 tk">
                <div class="tk-head">
                    <span class="tk-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 6l-6 6 6 6"/><path d="M16 6l6 6-6 6"/></svg></span>
                    <h3 class="disp">{{ $g->group }}</h3>
                </div>
                <ul>
                    @foreach ($g->items as $it)
                        <li dir="auto">{{ $it }}</li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>
</section>
