


<!DOCTYPE html>
<html lang="en">
   <head>

     <base href="/public">

     @include('home.homecss')

    <style type="text/css">

        .div_deg
        {
            text-align: center;
            padding: 30px;

        }

         .title
        {
            font-size: 30px;
            font-weight: bold;
            color: white;

        }

        label
        {
            display: inline-block;
            width: 200px;
            font-size: 18px;
            font-weight: bold;
            color: white;
        }

        .field_deg
        {
            padding: 25px;
        }

    </style>    

   </head>
   <body>
      <!-- header section start -->
      <div class="header_section">
         @include('home.header')

         @if(session()->has('message'))

      <div class="alert alert-success">

      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>

      {{session()->get('message')}}
      </div>
      @endif



      <div class="div_deg">

      <h3 class="title">EDIT MY POST</h3>

            <form action="{{url('my_post_update',$data->id)}}" method="POST" enctype="multipart/form-data">

      @csrf

        <div class="field_deg">

            <label>Post Title</label>

            <input type="text" name="title" value="{{$data->title}}">

        </div>

        <div class="field_deg">

            <label>Post Description</label>

            <textarea name="description">{{$data->description}}</textarea>

        </div>

         <div class="field_deg">
    <label>Select Category</label>
    <select name="category_id">
        @foreach ($categories as $category)
            <option value="{{ $category->id }}"
                @if($category->id == $data->category_id) selected @endif>
                {{ $category->cat_name }}
            </option>
        @endforeach
    </select>
</div>

       <div class="field_deg">

        <label>Old Image</label>
        <img style="margin:auto;" height="100px" width="150px" src="/postimage/{{$data->image}}">

        </div>

        <div class="field_deg">

            <label>Update Image</label>

            <input type="file" name="image">

        </div>

        <div class="field_deg">

        <input type="submit" value="Add Post" class="btn btn-primary">

        </div>

      </form>
        

      </div>
     
     @include('home.footer')   

      <script src="js/jquery.min.js"></script>
<script src="js/jquery.nice-select.min.js"></script>
<script>
    $(document).ready(function() {
        $('select').niceSelect();
    });
</script>

   </body>
</html>