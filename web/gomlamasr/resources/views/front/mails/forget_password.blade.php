@extends('layouts.mail')
@section('content')
<table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
            <td class="h2-center"style="color:#000000; font-family:'Playfair Display', Times, 'Times New Roman', serif; font-size:32px; line-height:36px; text-align:center; padding-bottom:20px;"><div mc:edit="text_4"></div></td>
        </tr>
        <tr>
            <td class="text-center"style="color:#5d5c5c; font-family:'Raleway', Arial,sans-serif; font-size:14px; line-height:22px; text-align:center; padding-bottom:22px;">
                <div mc:edit="text_5">
                    <h3>
                        <b>{{__('Hello')}}</b><br>
                        {{$user['name']}}<br>
                        {{__('you have requested to reset your password')}}<br><br>
                    </h3>
                    <a style="
                        color: #fff;
                        background-color: #337ab7;
                        border-color: #2e6da4;font-size:25px;    
                        display: inline-block;
                        margin-bottom: 0;
                        font-weight: 700;
                        text-align: center;
                        white-space: nowrap;
                        vertical-align: middle;
                        -ms-touch-action: manipulation;
                        touch-action: manipulation;
                        cursor: pointer;
                        background-image: none;
                        border: 1px solid transparent;
                        padding: 6px 12px;
                        font-size: 14px;
                        line-height: 1.42857143;
                        border-radius: 4px;margin-top:20px;
                    " target="_blank" href="{{route('resetPassword',$user['remember_token'])}}">{{__('click here to reset your password')}}</a>
                </div>
            </td>
        </tr>
        
    </table>
@endsection