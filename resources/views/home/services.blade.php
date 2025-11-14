
<div class="services_section layout_padding">
         <div class="container">
            <h1 class="services_taital">Blog Posts </h1>
            <p class="services_text">There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration</p>
            <div class="services_section_2">
               <div class="row">

              @foreach ($post as $singlePost)

                  <div class="col-md-4" style="padding: 30px;">
                     <div>
                        <img src="/postimage/{{ $singlePost->image }}" class="services_img">
                     </div>

                     <div class="info">
                     <h4>{{ $singlePost->title }}</h4>

                     <p>
                        Category:
                        <b>{{ $singlePost->category ? $singlePost->category->cat_name : 'No Category' }}</b>
                     </p>

                     <p>Post By <b>{{ $singlePost->name }} ({{ $singlePost->usertype }}) </b></p>

                     </div>

                     <div class="btn_main">
                        <a href="{{ url('post_details', $singlePost->id) }}">Read More</a>
                     </div>
                  </div>

              @endforeach


               </div>
            </div>
         </div>
      </div>