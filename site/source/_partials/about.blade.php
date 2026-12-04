<section id="about" class="section">
    <div class="section-head">
        <h2 class="disp h2">{{ $t->aboutTitle }}</h2>
    </div>
    <div class="bentogrid">
        <div class="card b8 about-bio">
            <h3 class="disp">{{ $t->aboutBioTitle }}</h3>
            @foreach ($t->about as $para)
                <p>{{ $para }}</p>
            @endforeach
            <ul class="pills">
                @foreach ($t->pills as $pill)
                    <li>{{ $pill }}</li>
                @endforeach
            </ul>
        </div>
        <div class="card b4 about-quote">
            <span class="quote-mark">@include('_partials.logo', ['w' => 96, 'h' => 38])</span>
            <p class="disp">{{ $t->quote }}</p>
        </div>
    </div>
</section>
