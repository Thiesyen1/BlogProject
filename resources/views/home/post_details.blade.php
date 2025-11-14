<!DOCTYPE html>
<html lang="en">
  <head>
    <base href="/public">
    @include('home.homecss')
  </head>
  <body>
    <!-- header section start -->
    <div class="header_section">
      @include('home.header')
    </div>

    <!-- Post Section -->
    <div class="container" style="margin-top: 50px;">
      <div class="row justify-content-center text-center">
        <div class="col-md-7">
          <div>
            <img style="padding: 30px;" src="/postimage/{{$post->image}}" class="services_img" style="max-width: 100%; border-radius: 10px;">
          </div>
          <h3 style="margin-top: 15px;"><b>{{$post->title}}</b></h3>
          <p>Category: <b>{{ $post->category->cat_name }}</b></p>
          <h4 style="margin-top: 15px;">{{$post->description}}</h4>
          <p>Post By <b>{{$post->name}}</b></p>
        </div>
      </div>
    </div>

    <!-- footer section start -->
    @include('home.footer')
  </body>
</html>
