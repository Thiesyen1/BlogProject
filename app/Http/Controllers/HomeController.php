<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Post;
use App\Models\Categories;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    //

    public function index()
    {
        if(Auth::id())
        {

            $post = Post::with('category')->where('post_status','=','active')->get();



            $usertype = Auth()->user()->usertype;

            if($usertype=='user')
            {
                return view('home.homepage',compact('post'));
            }

            else if($usertype=='admin')
            {

                 $user=Auth()->user();

                return view('admin.adminhome', compact('user'));
            }

            else
            {
                return redirect()->back();
            }
        }
    }


    public function homepage()
    {

        $post = Post::with('category')->where('post_status','=','active')->get();



        return view('home.homepage', compact('post'));
    }

    public function post_details ($id)
    {

        $post=Post::find($id);

        return view('home.post_details', compact('post'));
    }

    public function create_post()
    {

        $categories = Categories::all();

        return view('home.create_post', compact('categories'));
    }

    public function user_post(Request $request)
    {

        $user=Auth()->user();
        $userid=$user->id;
        $username=$user->name;
        $usertype=$user->usertype;

        $post = new Post;

        $post->title = $request->title;
        $post->description = $request->description;
        $post->post_status = 'pending';
        $post->user_id = $userid;
        $post->name = $username;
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

        return redirect()->back();
    }


    public function my_post()
    {

        $user=Auth::user();

        $userid=$user->id;

        $data=Post::where('user_id','=',$userid)->get();

        return view('home.my_post',compact('data'));
    }

     public function my_post_del($id)
    {

        $data = Post::find($id);

        $data->delete();

        return redirect()->back()->with('message','Post Deleted Successfully');
        
    }

     public function mypost_edit_page($id)
    {

        $data = Post::find($id);
        $categories = Categories::all();

        return view('home.mypost_edit_page', compact('data', 'categories'));
        
    }


    public function my_post_update(Request $request,$id)
    {
        $data = Post::find($id);

        $data->title = $request->title;
        $data->description = $request->description;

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
}
