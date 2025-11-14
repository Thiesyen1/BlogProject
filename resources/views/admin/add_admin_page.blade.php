

<!DOCTYPE html>
<html>
  <head> 
   @include('admin.css')

  <style type="text/css">

    .post_title
    {
      font-size: 30px;
      font-weight: bold;
      text-align: center;
      padding: 30px;
      color: white;
    }

        .div_center
    { 
      text-align: center;
      padding: 30px;
    }

    label
    {
      display: inline-block;
      width: 200px;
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

      @if(session()->has('message'))

      <div class="alert alert-success">

      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>

      {{session()->get('message')}}


      </div>


      @endif

      <h1 class="post_title">Add Post</h1>

      <div>

      <form action="{{url('add_admin')}}" method="POST" enctype="multipart/form-data">

      @csrf

        <div class="div_center">

            <label>Admin Name</label>

            <input type="text" name="name">

        </div>

        <div class="div_center">

            <label>Admin Phone Number</label>

            <input type="text" name="phone">

        </div>


        <div class="div_center">

            <label>Admin Email</label>

            <input type="text" name="email">

        </div>

        <div class="div_center">

            <label>Admin Password</label>

            <input type="password" name="password" required>
            
        </div>

        <div class="div_center">

        <input type="submit" class="btn btn-primary">

        </div>

      </form>
      


      </div>

      </div>

      
       
      @include('admin.footer')
  </body>
</html>