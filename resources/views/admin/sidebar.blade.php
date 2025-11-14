<nav id="sidebar">

    {{-- Show only for admin --}}
    @if(auth()->check() && auth()->user()->usertype === 'admin')
        <div class="sidebar-header d-flex align-items-center">
            <div class="avatar">
                <img src="{{ asset('admincss/img/avatar-6.jpg') }}" 
                     alt="avatar" 
                     class="img-fluid rounded-circle">
            </div>

            <div class="title">
                <h1 class="h5">{{ auth()->user()->name }}</h1>
                <p>{{ auth()->user()->usertype }}</p>
            </div>
        </div>
    @endif

    <span class="heading">Main</span>

    <ul class="list-unstyled">
        <li class="active">
            <a href="{{ url('admin/home') }}">
                <i class="icon-home"></i> Home
            </a>
        </li>

        @if(auth()->check() && auth()->user()->usertype === 'admin')
            <li><a href="{{ url('post_page') }}"><i class="icon-grid"></i> Add Posts</a></li>
            <li><a href="{{ url('show_post') }}"><i class="fa fa-bar-chart"></i> Display Posts</a></li>
            <li><a href="{{ url('show_categories') }}"><i class="icon-padnote"></i> Categories</a></li>
        @endif
    </ul>
</nav>
