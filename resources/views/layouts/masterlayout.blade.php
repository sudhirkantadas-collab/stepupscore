@include('header')

@hasSection('content')
    @yield('content')
@else
    <h1>No Content Available</h1>
@endif

@include('footer')
