<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Card;
use App\Models\CardImage;
use App\Models\Stat;
use App\Models\PostImage;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    public function showPost(Post $post)
    {
        return view('posts.show', ['post' => $post->load('images')]);
    }

    public function storePost(Request $request)
    {
        $request->validate(['tag' => 'required', 'title' => 'required', 'description' => 'required', 'meta' => 'required']);

        $data = $request->only(['tag', 'title', 'description', 'content', 'meta', 'order']);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('posts', 'public');
            $data['image'] = $path;
        }

        Post::create($data);
        return back()->with('success', 'Post ditambahkan!');
    }

    public function updatePost(Request $request, Post $post)
    {
        $data = array_filter($request->only(['tag', 'title', 'description', 'content', 'meta']), fn($v) => $v !== null);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('posts', 'public');
            $data['image'] = $path;
        }

        $post->update($data);
        return back()->with('success', 'Post diupdate!');
    }

    public function storePostImage(Request $request, Post $post)
    {
        $request->validate(['image' => 'required|file|image']);
        $post->load('images');
        if ($post->images->count() >= 3) {
            return redirect()->route('posts.show', $post)->with('success', 'Maksimal 3 foto.');
        }
        $file = $request->file('image');
        $hash = md5_file($file->getRealPath());
        $exists = $post->images->contains(function($img) use ($hash) {
            $path = storage_path('app/public/'.$img->image);
            return file_exists($path) && md5_file($path) === $hash;
        });
        if ($exists) {
            return redirect()->route('posts.show', $post)->with('success', 'Foto sudah ada.');
        }
        $path = $file->store('posts', 'public');
        PostImage::create(['post_id' => $post->id, 'image' => $path]);
        return redirect()->route('posts.show', $post)->with('success', 'Foto ditambahkan!');
    }

    public function destroyPostImage(PostImage $postImage)
    {
        $postImage->delete();
        return back()->with('success', 'Foto dihapus!');
    }

    public function updateContentImage(Request $request, Post $post)
    {
        if ($request->hasFile('content_image')) {
            $path = $request->file('content_image')->store('posts', 'public');
            $post->update(['content_image' => $path]);
        }
        return back()->with('success', 'Foto berhasil diganti!');
    }

    public function destroyContentImage(Post $post)
    {
        $post->update(['content_image' => null]);
        return back()->with('success', 'Foto dihapus!');
    }

    public function destroyPost(Post $post)
    {
        $post->delete();
        return back()->with('success', 'Post dihapus!');
    }

    public function showCard(Card $card)
    {
        return view('cards.show', ['card' => $card->load('images')]);
    }

    public function storeCard(Request $request)
    {
        $request->validate(['icon' => 'required', 'title' => 'required', 'subtitle' => 'required']);
        Card::create($request->only(['icon', 'title', 'subtitle', 'order']));
        return back()->with('success', 'Card ditambahkan!');
    }

    public function updateCard(Request $request, Card $card)
    {
        $data = $request->only(['icon', 'title', 'subtitle', 'description', 'memories_description', 'full_name', 'nickname', 'mbti', 'birthday', 'zodiac', 'favorite_things', 'favorite_music', 'likes', 'dislikes', 'habits', 'random_facts']);
        $data = array_filter($data, fn($v) => $v !== null);

        if ($request->hasFile('profile_image')) {
            $data['profile_image'] = $request->file('profile_image')->store('cards', 'public');
        }

        $card->update($data);
        return back()->with('success', 'Profil diupdate!');
    }

    public function storeCardImage(Request $request, Card $card)
    {
        $request->validate(['image' => 'required|file|image']);
        $path = $request->file('image')->store('cards', 'public');
        CardImage::create(['card_id' => $card->id, 'image' => $path, 'caption' => $request->input('caption')]);
        return back()->with('success', 'Foto ditambahkan!');
    }

    public function updateCardImage(Request $request, CardImage $cardImage)
    {
        $cardImage->update(['caption' => $request->input('caption')]);
        return back()->with('success', 'Caption disimpan!');
    }

    public function destroyCardImage(CardImage $cardImage)
    {
        $cardImage->delete();
        return back()->with('success', 'Foto dihapus!');
    }

    public function destroyCard(Card $card)
    {
        $card->delete();
        return back()->with('success', 'Card dihapus!');
    }

    public function storeStat(Request $request)
    {
        $request->validate(['value' => 'required', 'label' => 'required']);
        Stat::create($request->only(['value', 'label', 'order']));
        return back()->with('success', 'Stat ditambahkan!');
    }

    public function updateStat(Request $request, Stat $stat)
    {
        $stat->update($request->only(['value', 'label']));
        return back()->with('success', 'Stat diupdate!');
    }

    public function destroyStat(Stat $stat)
    {
        $stat->delete();
        return back()->with('success', 'Stat dihapus!');
    }
}
