<?php

namespace App\Http\Controllers;

use Mail;
use App\Mail\SendEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function sendAppointmentToMail(Request $req)
    {
        $req->validate([
            'name' => 'required|max:255',
            'email' => 'required|email',
            'phone' => 'required',
            'date' => 'required',
            'location' => 'required',
        ]);

        $data = ([
            'name' => $req->name,
            'email' => $req->email,
            'phone' => $req->phone,
            'date' => $req->date,
            'location' => $req->location,
            'msg' => $req->msg,
        ]);
        Mail::to('dr.mahalimkhan@gmail.com')->send(new SendEmail($data));
        // Mail::to('armanhassan504@gmail.com')->send(new SendEmail($data));
        // Mail::to('mdsoumikaswad@gmail.com')->send(new SendEmail($data));
        return back()->with('success','Appointment Request Sent.');


    }
}

