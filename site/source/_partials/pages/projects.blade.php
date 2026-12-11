<header class="page-head">
    <h1 class="disp rise d1">{{ $t->projectsTitle }}</h1>
    <p class="page-lead rise d2">{{ $t->projectsDescription }}</p>
</header>

<div class="work-list">
    @foreach ($t->work as $w)
        @php($url = $home . 'work/' . $w->slug . '/')
        <article class="work-row">
            @include('_partials.slider', ['images' => $page->projects[$w->slug]->images, 'eager' => $loop->first])
            <div class="work-row-body">
                <div class="work-row-titles">
                    <h2 class="disp"><a href="{{ $url }}">{{ $w->name }}</a></h2>
                    <span class="proj-alt">{{ $w->alt }}</span>
                </div>
                <div class="work-row-text">
                    @include('_partials.author')
                    <p class="proj-desc">{{ $w->desc }}</p>
                    <div class="tags">
                        @foreach ($w->tags as $tag)
                            <span class="tag">{{ $tag }}</span>
                        @endforeach
                    </div>
                    <a class="btn view-link" href="{{ $url }}" aria-label="{{ $t->viewProject }}: {{ $w->name }}">{{ $t->viewProject }} @include('_partials.arrow')</a>
                </div>
            </div>
        </article>
    @endforeach
</div>
