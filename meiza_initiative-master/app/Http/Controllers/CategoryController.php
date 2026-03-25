<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    // public function __construct(){
    //     $this->middleware('auth');
    // }


    public function insert(Request $request){
        $cats=new Category;
        $cats->category_name= $request->category_name;
        $cats->save();
        return redirect()->back()->with('success', 'Category successfully');
    }
    
    // public function delete($id){
    //     $news=NewsModel::find($id);
    //     $news->delete();
    //     return redirect('/news');
    // }
    
    // public function edit($id){
    //     $edit=NewsModel::where('id', $id)->get();
    //     return view('dashboard/edit', ['edit'=> $edit]);
    // }

    // public function update(Request $request, $id){
    //     $news1=NewsModel::where('id', $id)->update(
    //         [
    //             'category' => $request->category,
    //             'title' => $request->title,
    //             'detail' => $request->detail
    //         ]
    //     );
    //     return redirect()->back()->with('success', 'Post updated successfully');
    // }

    //  public function details($id){
    //     $news=NewsModel::where('id', $id)->get();

    //     $shareComponent = \Share::currentPage(
    //         // 'https://pranabkalita.com/posts/mastering-laravel-macros-a-comprehensive-guide',
    //         // 'Your share text comes here',
    //     )
    //     ->facebook()
    //     ->twitter()
    //     ->linkedin()
    //     ->whatsapp();        
        

    //     return view('single', ['news'=> $news, 'shareComponent'=> $shareComponent]);
    // }
}