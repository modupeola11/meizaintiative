<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NewsModel;

class NewsController extends Controller
{
    // public function __construct(){
    //     $this->middleware('auth');
    // }


    public function store(Request $request){
        $news=new NewsModel;

    $request->validate([
        'category_name' => 'required|string',
        'title' => 'required|string|max:255',
        'detail' => 'required|string',
        'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:50', // 2MB max
    ]);
        $news->author= $request->author;
        $news->category_name=$request->category_name;
        $news->title=$request->title;
        $news->detail=$request->detail;
        $news->image=$request->image;


        
        if($file = $request->hasFile('image')) {
            $file = $request->file('image') ;
            $fileName = $file->getClientOriginalName() ;
            $destinationPath = public_path().'/images/' ;
            $file->move($destinationPath,$fileName);
            $news->image = '/images/'.$fileName ;
        }
        $news->save();
        return redirect()->back()->with('success', 'News Posted successfully');
    }
    
    public function delete($id){
        $news=NewsModel::find($id);
        $news->delete();
        return redirect('/news');
    }
    
    public function edit($id){
        $edit=NewsModel::where('id', $id)->get();
        return view('dashboard/edit', ['edit'=> $edit]);
    }

    public function update(Request $request, $id){
        $news1=NewsModel::where('id', $id)->update(
            [
                'category' => $request->category,
                'title' => $request->title,
                'detail' => $request->detail
            ]
        );
        return redirect()->back()->with('success', 'Post updated successfully');
    }

     public function details($id){
        $news=NewsModel::where('id', $id)->first();

        $shareComponent = \Share::currentPage(
            // 'https://pranabkalita.com/posts/mastering-laravel-macros-a-comprehensive-guide',
            // 'Your share text comes here',
        )
        ->facebook()
        ->twitter()
        ->linkedin()
        ->whatsapp();        
        

        return view('blog_details', ['news'=> $news, 'shareComponent'=> $shareComponent]);
    }
}