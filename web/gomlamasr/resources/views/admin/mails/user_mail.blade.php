@extends('layouts.mail')
@section('content')
<table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
            <td class="h2-center"style="color:#000000; font-family:'Playfair Display', Times, 'Times New Roman', serif; font-size:32px; line-height:36px; text-align:center; padding-bottom:20px;"><div mc:edit="text_4">{{$request['subject']}}</div></td>
        </tr>
        <tr>
            <td class="text-center"style="color:#5d5c5c; font-family:'Raleway', Arial,sans-serif; font-size:14px; line-height:22px; text-align:center; padding-bottom:22px;"><div mc:edit="text_5">{{$request['message']}}</div></td>
        </tr>
        
    </table>
@endsection