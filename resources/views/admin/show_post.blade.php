
<!DOCTYPE html>
<html>
  <head> 

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

   @include('admin.css')

    <style type="text/css">

    .title_deg
     {
        font-size: 30px;
        font-weight: bold;
        text-align: center;
        padding: 30px;
        color: white;
     }

     .table_deg
     {
        border: 1px solid white;
        width: 80%;
        text-align: center;
        margin-left: 90px;
     }

     .th_deg
     {
        background-color: skyblue;
     }

     .img_deg
     {
        height: 100px;
        width: 150px;
        padding: 10px;
     }

    </style>

  </head>
  <body>
   @include('admin.header')
    <div class="d-flex align-items-stretch">
      <!-- Sidebar Navigation-->
      @include('admin.sidebar')
      <!-- Sidebar Navigation end-->


      <div class="page-content">

      @if (session()->has('message'))

      <div class="alert alert-danger">

      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>

      {{session()->get('message')}}

      </div>
    
      @endif

      <h1 class="title_deg">Display All Posts</h1>

      <table class="table_deg">

    <tr class="th_deg">
        <th>Post Title</th>
        <th>Description</th>
        <th>Category</th>
        <th>Post By</th>
        <th>Post Status</th>
        <th>User Type</th>
        <th>Image</th>
        <th>Delete</th>
        <th>Edit</th>
        <th>Status Accept</th>
        <th>Status Reject</th>
    </tr>

    @foreach ($post as $singlePost)
        <tr>

            <td>{{ $singlePost->title }}</td>
            <td>{{ $singlePost->description }}</td>

            <td>
                {{ $singlePost->category ? $singlePost->category->cat_name : 'No Category' }}
            </td>

            <td>{{ $singlePost->name }}</td>
            <td>{{ $singlePost->post_status }}</td>
            <td>{{ $singlePost->usertype }}</td>

            <td>
                <img class="img_deg" src="postimage/{{ $singlePost->image }}">
            </td>

            <td>
                <a href="{{ url('delete_post', $singlePost->id) }}" class="btn btn-danger" onclick="confirmation(event)">Delete</a>
            </td>

            <td>
                <a href="{{ url('edit_page', $singlePost->id) }}" class="btn btn-success">Edit</a>
            </td>
            <td>
                <a onclick="return confirm('Are You Sure To Accept This Blog?')" href="{{ url('accept_post', $singlePost->id) }}" class="btn btn-success">Accept</a>
            </td>
            <td>
                <a onclick="return confirm('Are You Sure To Reject This Blog?')" href="{{ url('reject_post', $singlePost->id) }}" class="btn btn-outline-danger">Reject</a>
            </td>

        </tr>
    @endforeach 
    
            <tr>
            <td colspan="4">
              <a href="{{ url('post_page') }}" class="btn btn-success">Add New Post By Admin</a>
            </td>
          </tr>

</table>



      </div>
       
      @include('admin.footer')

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