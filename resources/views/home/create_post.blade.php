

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



      <div class="div_deg">

      <h3 class="title">ADD NEW POST</h3>

            <form action="{{url('user_post')}}" method="POST" enctype="multipart/form-data">

      @csrf

        <div class="field_deg">

            <label>Post Title</label>

            <input type="text" name="title">

        </div>

        <div class="field_deg">

            <label>Post Description</label>

            <textarea name="description"></textarea>

        </div>

         <div class="field_deg">
    <label>Select Category</label>
    <select name="category_id" required>
        <option value="">-- Select Category --</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}">{{ $category->cat_name }}</option>
        @endforeach
    </select>
      </div>

        <div class="field_deg">

            <label>Add Image</label>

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