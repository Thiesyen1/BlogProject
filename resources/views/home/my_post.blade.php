
<!DOCTYPE html>
<html lang="en">
  <head>

    <base href="/public">

     <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    @include('home.homecss')

    <style type="text/css">

    .post_deg
    {
        padding: 30px;
        text-align: center;

    }

    .title_deg
    {
        font-size: 30px;
        font-weight: bold;
        padding: 15px;
        color: white;
    }

     .desc_deg
    {
        font-size: 18px;
        font-weight: bold;
        padding: 15px;
        color: white;
    }

    .img_deg
    {
        height: 200px;
        width: 300px;
        padding: 30px;
        margin: auto;
    }

     </style>

  </head>
  <body>
    <!-- header section start -->
    <div class="header_section">
      @include('home.header')

       @if (session()->has('message'))

      <div class="alert alert-danger">

      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>

      {{session()->get('message')}}

      </div>
    
      @endif

      @foreach ($data as $post)
<div class="post_deg">

    <img class="img_deg" src="/postimage/{{ $post->image }}">

    <h4 class="title_deg">{{ $post->title }}</h4>

    <p class="desc_deg">
        Category: 
        <b>{{ $post->category ? $post->category->cat_name : 'No Category' }}</b>
    </p>

    <p class="desc_deg">{{ $post->description }}</p>

    <a href="{{ url('my_post_del', $post->id) }}" 
       class="btn btn-danger" 
       onclick="confirmation(event)">Delete</a>

    <a href="{{ url('mypost_edit_page', $post->id) }}" 
       class="btn btn-success">Edit</a>

</div>
@endforeach


    <!-- footer section start -->
    @include('home.footer')

     <script type="text/javascript">
function confirmation(ev) {
    ev.preventDefault();

    var urlToRedirect = ev.currentTarget.getAttribute('href');
    console.log(urlToRedirect); // fixed lowercase 'log'

    swal({
        title: "Are you sure you want to delete this?",
        text: "You won't be able to retrieve it after deletion!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    })
    .then((willDelete) => {
        if (willDelete) {
            window.location.href = urlToRedirect;
        }
    });
}
</script>


  </body>
</html>
