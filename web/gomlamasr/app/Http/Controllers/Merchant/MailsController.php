<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Mail\SendUserEmail;
use Mail;
class MailsController extends Controller
{
    public function SendMail(Request $request)
    {
        $email=Mail::to($request->email)
                    ->send(new SendUserEmail($request->all()));

        session()->flash('success',trans('mail sent successfully'));
        return redirect()->back();
    }
}
