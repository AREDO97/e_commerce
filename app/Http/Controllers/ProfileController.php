<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Message;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\Profile;
class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }


    //upload new profile
    public function index()
    {
        return view('profile.users');
    }
    //submit profile to db
    public function profile(Request $request)
    {

    $path=$request->file('image')->store('images','public');
        Profile::create([
    'user_id'=>auth()->user()->id,
    'course'=>$request->course,
    'year_of_study'=>$request->year_of_study,
    'image'=>$path
        ]);
    return redirect()->route('user_profile')
    ->with('success','profile submitted');

    }
    // return profile
    public function userProfile()
    {
        $profiles=Profile::all();
        return view('profile.user_info',compact('profiles'));
    }
    // update profile
    public function updateProfile(Request $request ,Profile $profile)
    {
     $path=$request->file('image')->store('images','public');
    $profile->update([
'course'=>$request->course,
'year_of_study'=>$request->year_of_study,
'image'=>$path
    ]);

    $profile->save();
 return redirect()->route('user_profile')
    ->with('success','profile updated sucessifully');   
    }
    // all users
    public function allUsers()
    {
//messages
        $messages=Message::where('receiver_id',auth()->user()->id)
        ->orWhere('sender_id',auth()->user()->id)->get();
        $users=User::all();
        return view('profile.allUsers',compact('users','messages'));
    }
}
