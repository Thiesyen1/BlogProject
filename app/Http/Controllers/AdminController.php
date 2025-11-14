<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Post;
use App\Models\Categories;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;

class AdminController extends Controller
{
    public function post_page()
    {
        $categories = Categories::all();
        return view('admin.post_page', compact('categories'));
    }

    public function add_post(Request $request)
    {
        $user=Auth()->user();
        $userid=$user->id;
        $name=$user->name;
        $usertype=$user->usertype;

        $post= new Post;

        $post->title = $request->title;
        $post->description = $request->description;
        $post->post_status = 'active';
        $post->user_id = $userid;
        $post->name = $name;
        $post->usertype = $usertype;
        $post->category_id = $request->category_id;

        $image = $request->image;

        if($image)
        {
            $imagename=time().'.'.$image->getClientOriginalExtension();
            $request->image->move('postimage',$imagename);
            $post->image = $imagename;
        }



        $post->save();

        return redirect()->back()->with('message','Post Added Successfully');
        
    }

    public function show_post()
    {

        $post = Post::all();


        return view('admin.show_post', compact('post'));
    }
    

    public function show_categories()
    {

        $categories = Categories::all();


        return view('admin.show_categories', compact('categories'));
    }

    public function add_category_page()
    {
        return view('admin.add_category_page');
    }


    public function add_category(Request $request)
    {

        $categories= new Categories;

        $categories->cat_name = $request->cat_name;

        $categories->save();

        return redirect()->back()->with('message','Category Added Successfully');
    }

    public function delete_post($id)
    {

        $post = Post::find($id);

        $post->delete();

        return redirect()->back()->with('message','Post Deleted Successfully');
        
    }
   
     public function edit_page($id)
    {

        $post = Post::find($id);
        $categories = Categories::all();

        return view('admin.edit_page', compact('post', 'categories'));
        
    }

    public function update_post(Request $request,$id)
    {

        $data = Post::find($id);

        $data->title = $request->title;
        $data->description = $request->description;
        $data->category_id = $request->category_id; 

        $image = $request->image;

        if($image)
        {
            $imagename=time().'.'.$image->getClientOriginalExtension();
            $request->image->move('postimage',$imagename);
            $data->image = $imagename;
        }


        $data->save();

        return redirect()->back()->with('message', 'Post Updated Successfully');
        
    }


    public function accept_post($id)
    {
        $data=Post::find($id);

        $data->post_status='active';

        $data->save();

        return redirect()->back()->with('message', 'Post Status Changed to Active');
    }


     public function reject_post($id)
    {
        $data=Post::find($id);

        $data->post_status='rejected';

        $data->save();

        return redirect()->back()->with('message', 'Post Status Changed to Rejected');
    }
}
