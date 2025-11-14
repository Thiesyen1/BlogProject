<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Post;
use App\Models\Categories;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Hash;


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

    public function edit_cat_page($id)
    {

        $categories = Categories::find($id);
        

        return view('admin.edit_cat_page', compact( 'categories'));
        
    }


    public function update_category(Request $request,$id)
    {

        $data = Categories::find($id);

         $data->cat_name = $request->cat_name;


        $data->save();

        return redirect()->back()->with('message', 'Category Updated Successfully');
        
    }

     public function category_delete($id)
    {

        $categories = Categories::find($id);

        $categories->delete();

        return redirect()->back()->with('message','Category Deleted Successfully');
        
    }

    public function show_admin()
    {

     $user = Auth()->user();

     $usertype=$user->usertype;

     $data=User::where('usertype','=',$usertype)->get();


        return view('admin.show_admin', compact('data'));
    }

    public function add_admin_page()
    {
        return view('admin.add_admin_page');
    }


    public function add_admin(Request $request)
    {

        $user= new User;

        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->usertype = 'admin';

        $user->save();

        return redirect()->back()->with('message','New Admin Added Successfully');
    }

    public function edit_admin_page($id)
    {

        $data = User::find($id);

        return view('admin.edit_admin_page', compact('data'));
        
    }

    public function update_admin(Request $request, $id)
    {
        $data = User::find($id);

        $data->name = $request->name;
        $data->phone = $request->phone;
        $data->email = $request->email;

        // Update password ONLY if a new one is provided
        if ($request->password != null) {
            $data->password = Hash::make($request->password);
        }

        if ($request->image) {
            $imagename = time().'.'.$request->image->getClientOriginalExtension();
            $request->image->move('adminimage', $imagename);
            $data->profile_photo_path = $imagename;  // fix field name
        }

        $data->save();

        return redirect()->back()->with('message', 'Admin Updated Successfully');
    }

    public function admin_delete($id)
    {

        $data = User::find($id);

        $data->delete();

        return redirect()->back()->with('message','Admin Deleted Successfully');
        
    }


    public function show_normal_users()
    {


     $usertype='user';

     $data=User::where('usertype','=',$usertype)->get();


        return view('admin.show_normal_users', compact('data'));
    }


    public function edit_normalUsers_page($id)
    {

        $data = User::find($id);

        return view('admin.edit_normalUsers_page', compact('data'));
        
    }

    public function update_normalUsers(Request $request, $id)
    {
        $data = User::find($id);

        $data->name = $request->name;
        $data->phone = $request->phone;
        $data->email = $request->email;

        // Update password ONLY if a new one is provided
        if ($request->password != null) {
            $data->password = Hash::make($request->password);
        }

        if ($request->image) {
            $imagename = time().'.'.$request->image->getClientOriginalExtension();
            $request->image->move('userimage', $imagename);
            $data->profile_photo_path = $imagename;  // fix field name
        }

        $data->save();

        return redirect()->back()->with('message', 'User Updated Successfully');
    }

    public function normalUsers_delete($id)
    {

        $data = User::find($id);

        $data->delete();

        return redirect()->back()->with('message','User Deleted Successfully');
        
    }



}
