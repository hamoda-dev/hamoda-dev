<section id="work" class="section">
    <div class="section-head">
        <h2 class="disp h2">{{ $t->workTitle }}</h2>
    </div>
    <div class="bentogrid">
        @foreach ($t->work as $w)
            @include('_partials.project-card', ['size' => $w->size])
        @endforeach
    </div>
    <a class="btn btn-lg btn-ghost more" href="{{ $home }}work/">{{ $t->allProjects }} @include('_partials.arrow')</a>
</section>
