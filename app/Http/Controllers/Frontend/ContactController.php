<?php 

namespace App\Http\Controllers\Frontend;

use App\Domains\Notification\Notifications\ContactNotification;
use App\Domains\Notification\Services\NotificationService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
 

class ContactController extends Controller{
    public function index(){
        return view(
            'static.contact'
        );
    }

    public function store(Request $request){

    // 'president@baseballindia.com',
        app(NotificationService::class)->send(
            recipients: [ 'president@baseballindia.com'],
            notification: new ContactNotification(
                fullName:$request->full_name,
                subject:$request->subject,
                phoneNumber : $request->phone_number,
                message : $request->message
            )
        );
        return redirect()->back();
    }
}