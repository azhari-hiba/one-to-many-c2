<?php

namespace App\Http\Controllers;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::all();
        return view('articles.index', compact('articles'));
    }

    public function create()
    {
        return view('articles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' =>'required',
            'content' =>'required',
            // 'author' =>'required', hayedto 7it hada statique
        ]);

        // Article::create($validated);
         $request->user()->articles()->create($validated);

        return redirect()->route('articles.index')
            ->with('success','created');
    }

    public function show(Article $article)
    {
        return view('articles.show', compact('article'));
    }

    public function edit(Article $article)
    {
        //!hachno zdna bach mamodifich ila ida kan auth :
         if(auth()->user()->id !== $article->user_id){
        return redirect()->route('articles.index')
            ->with('error','not authorized');
    }
        return view('articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        //!hachno zdna  bach mamodifich ila ida kan auth:
        if($request->user()->id !== $article->user_id){
        return redirect()->route('articles.index')
            ->with('error','not authorized');
    }
        $validated = $request->validate([
            'title' =>'required',
            'content' =>'required',
            // 'author' =>'required', hta hadi hna ghan7aydoh 7it bghinah denamique
        ]);

        $article->update($validated);

        return redirect()->route('articles.index')
            ->with('success','updated');
    }

    public function destroy(Article $article)
    {
        //!hachno zdna bach maymsa7ch ila ida kan auth :
        if(auth()->user()->id !== $article->user_id){
        return redirect()->route('articles.index')
            ->with('error','not authorized');
    }
        $article->delete();

        return redirect()->route('articles.index')
            ->with('success','deleted');
    }
}