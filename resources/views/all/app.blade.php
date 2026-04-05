@include('all.header')

@if (auth()->check())
    <div class="container-fluid">
        <div class="row">
            @include('all.menu')
            <main class="col-md-10 ms-sm-auto px-md-4 content-wrap">
                @include($contentView)
            </main>
        </div>
    </div>
@else
    @include($contentView)
@endif

@include('all.footer')
