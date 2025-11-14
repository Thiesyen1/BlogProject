
@php
  $user = Auth::user();
@endphp


<nav id="sidebar">
        <!-- Sidebar Header-->

          
        
        <div class="sidebar-header d-flex align-items-center">
          <div class="avatar"><img src="adminimage/{{ $user->profile_photo_path }}" alt="..." class="img-fluid rounded-circle"></div>
          <div class="title">
              <h1 class="h5">{{ $user->name }}</h1>
            <p>{{ $user->usertype }}</p>
          </div>
        </div>


        <!-- Sidebar Navidation Menus--><span class="heading">Main</span>
        <ul class="list-unstyled">
                <li class="active"><a href="{{('home')}}"> <i class="icon-home"></i>Home </a></li>
                <li><a href="{{url('show_post')}}"> <i class="fa fa-bar-chart"></i>Display Posts </a></li>
                <li><a href="{{url('show_categories')}}"> <i class="icon-padnote"></i>Categories </a></li>
                <li><a href="{{url('show_admin')}}"> <i class="icon-padnote"></i>Admin</a></li>
                <li><a href="{{url('show_normal_users')}}"> <i class="icon-padnote"></i>Normal Users</a></li>
        </ul>
      </nav>