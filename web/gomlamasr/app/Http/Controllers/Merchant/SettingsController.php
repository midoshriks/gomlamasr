<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\Currency;
use App\Models\State;
use App\Models\Merchant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Http\Requests\Front\PasswordUpdateRequest;
use Illuminate\Support\Facades\Hash;


class SettingsController extends Controller
{
    /**
    * assign roles
    */
    public function __construct()
    {
        // $this->middleware('can:edit_setting',     ['only' => ['edit', 'update']]);
    }

    public function edit()
    {
        // dd(Auth::guard('merchant')->user());
        $states=State::get();
        return view('merchant.pages.settings.edit',compact('states'));
    }

    public function update(Request $request)
    {
        // dd($request->all());
        Merchant::where('id',Auth::guard('merchant')->user()->id)->update($request->except('_token','photo'));

        if($request->has('photo'))
        {
            $photo=$request->file('photo');
            $name=time().Str::random(4).'.'.$photo->getClientOriginalExtension();
            $photo->move('uploads/merchant',$name);
            Merchant::where('id',Auth::guard('merchant')->user()->id)->update([
                'photo'=>$name
            ]);
        }
        session()->flash('success',trans('account updated successfully'));

        // if($request->has('category_cover'))
        // {
        //     $category_cover=$request->file('category_cover');
        //     $category_cover->move('assets/front/img','no-cover.jpg');
        // }

        // if($request->has('product_image'))
        // {
        //     $product_image=$request->file('product_image');
        //     $product_image->move('assets/front/img','no-image.jpg');
        // }

        // if($request->has('video_cover'))
        // {
        //     $video_cover=$request->file('video_cover');
        //     $video_cover->move('assets/front/img/slides','slide_home_1.jpg');
        // }

        // if($request->has('video'))
        // {
        //     $video=$request->file('video');
        //     $video->move('assets\front\video','intro.mp4');
        // }

        // Setting::where('key','delivery')->update([
        //     'value'=>json_encode($request->delivery)
        // ]);

        session()->flash('success','Settings updated successfully');

        return redirect()->back();
    }

    public function change_password()
    {
        return view('merchant.pages.settings.change_password');
    }

    public function password_update(PasswordUpdateRequest $request)
    {
        $merchant= Merchant::find(Auth::guard('merchant')->user()->id);
        if(Hash::check($request->old_password,$merchant->password))
        {
            Merchant::where('id',Auth::guard('merchant')->user()->id)->update([
                'password'=>bcrypt($request->password)
            ]);

            session()->flash('success',trans('password updated successfully'));

        }
        else{

            session()->flash('failed',trans('wrong old password'));

        }

        return redirect()->back();


    }


}
