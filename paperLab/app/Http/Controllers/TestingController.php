<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Mail;
use App\Mail\Testingmail;

class TestingController extends Controller
{
public function index(){
    $subject = 'Testing Subject';
    $body ='Test Message';

    Mail::to('user@gmail.com')->send(new Testingmail($subject,$body));

}
    
}
