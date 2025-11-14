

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

      <h1 class="edit_title">EDIT POST</h1>


      <form action="{{url('update_category',$categories->id)}}" method="POST" enctype="multipart/form-data">

      @csrf

        <div class="div_center">

            <label>Category Name</label>

            <input type="text" name="cat_name" value="{{ $categories->cat_name }}">

        </div>

        <div class="div_center">

        <input type="submit" class="btn btn-primary">

        </div>


      </form>

      </div>
      
       
      @include('admin.footer')
  </body>
</html>