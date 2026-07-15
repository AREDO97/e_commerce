<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VideoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //form for upload
        return view('videos.form');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //all videos
        $videos=Video::all();
        return view('videos.list',compact('videos'));
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    $request->validate([
        'video' => 'required|file|mimes:mp4,mov,avi,webm|max:51200',
        'caption' => 'nullable|string',
    ]);

    $path = $request->file('video')->store('videos', 'public');

    Video::create([
        'user_id' => auth()->id(),
        'caption' => $request->caption,
        'video_path' => $path,
    ]);

    return redirect()->route('videos.index')
        ->with('success', 'Video uploaded successfully.');
}

    /**
     * Display the specified resource.
     */
    public function show(Video $video)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Video $video)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Video $video)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Video $video)
    {
        //
    }
}
