


<!DOCTYPE html>
<html>
  <head> 

  <base href="/public">
  
   @include('admin.css')

    <style type="text/css">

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

    .edit_title
    {
      font-size: 30px;
      font-weight: bold;
      text-align: center;
      padding: 30px;
      color: white;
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

      <h1 class="edit_title">EDIT USERS ({{$data->name}})</h1>


      <form action="{{url('update_normalUsers',$data->id)}}" method="POST" enctype="multipart/form-data">

      @csrf

         <div class="div_center">

            <label>Normal User Name</label>

            <input type="text" name="name" value="{{$data->name}}">

        </div>

       <div class="div_center">

            <label>Normal User Phone Number</label>

            <input type="text" name="phone" value="{{$data->phone}}">

        </div>


        <div class="div_center">

            <label>Normal User Email</label>

            <input type="text" name="email" value="{{$data->email}}">

        </div>


        <div class="div_center">

            <label>Normal User Password</label>

            <input type="password" name="password" placeholder="Leave blank to keep current password">


        </div>



        <div class="div_center">

        <label>Old Image</label>
        <img style="margin:auto;" height="100px" width="150px" src="/userimage/{{$data->profile_photo_path}}">

        </div>

        <div class="div_center">

            <label>Update Image</label>

            <input type="file" name="image">

        </div>

        <div class="div_center">

        <input type="submit" class="btn btn-primary">

        </div> 


      </form>

      </div>
      
       
      @include('admin.footer')
  </body>
</html>