

<!DOCTYPE html>
<html>
  <head> 
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"
      integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA=="
      crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    @include('admin.css')

    <style type="text/css">
      .title_deg {
        font-size: 30px;
        font-weight: bold;
        text-align: center;
        padding: 30px;
        color: white;
      }

      .table_deg {
        border: 1px solid white;
        width: 80%;
        text-align: center;
        margin-left: 90px;
      }

      .th_deg {
        background-color: skyblue;
      }

      .img_deg {
        height: 100px;
        width: 150px;
        padding: 10px;
      }
    </style>
  </head>

  <body>
    @include('admin.header')

    <div class="d-flex align-items-stretch">
      <!-- Sidebar Navigation -->
      @include('admin.sidebar')
      <!-- Sidebar Navigation end -->

      <div class="page-content">

        @if (session()->has('message'))
          <div class="alert alert-danger">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
            {{ session()->get('message') }}
          </div>
        @endif

        <h1 class="title_deg">Display All Normal Users</h1>

        <table class="table_deg">
          <tr class="th_deg">
            <th>Name</th>
            <th>Email</th>
            <th>Phone Number</th>
            <th>Normal User Photo</th>
            <th>Edit</th>
            <th>Delete</th>
          </tr>

          @foreach ($data as $user)
            <tr>
              <td>{{ $user->name }}</td>
              <td>{{ $user->email }}</td>
              <td>{{ $user->phone }}</td>
              <td>
                <img class="img_deg" src="userimage/{{ $user->profile_photo_path }}">

              </td>
              <td>
                <a href="{{ url('normalUsers_delete', $user->id) }}" 
                   class="btn btn-danger" 
                   onclick="confirmation(event)">Delete</a>
              </td>
              <td>
                <a href="{{ url('edit_normalUsers_page', $user->id) }}" 
                   class="btn btn-success">Edit</a>
              </td>
            </tr>
          @endforeach
        </table>
      </div>
    </div>

    @include('admin.footer')

    <script type="text/javascript">
      function confirmation(ev) {
        ev.preventDefault();
        var urlToRedirect = ev.currentTarget.getAttribute('href');
        swal({
          title: "Are you sure you want to delete this?",
          text: "You won't be able to retrieve it after deletion!",
          icon: "warning",
          buttons: true,
          dangerMode: true,
        }).then((willDelete) => {
          if (willDelete) {
            window.location.href = urlToRedirect;
          }
        });
      }
    </script>

  </body>
</html>
