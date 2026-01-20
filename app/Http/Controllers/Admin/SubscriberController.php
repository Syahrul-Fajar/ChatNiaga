<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\SendMail;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class SubscriberController extends Controller
{
    public function index()
    {
        return view('admin.subscriber.index');
    }

    public function subscriberSearch(Request $request)
    {
        $search = @$request->search['value'];
        $subscribers = Subscriber::query()
            ->when(!empty($request->search['value']), function ($query) use ($request) {
                $query->where('email', 'LIKE', '%' . $request->search['value'] . '%');
            })
            ->orderBy('id', 'DESC');

        return DataTables::of($subscribers)
            ->addColumn('no', function ($item) {
                static $counter = 0;
                $counter++;
                return $counter;
            })
            ->addColumn('email', function ($item) {
                return $item->email;
            })
            ->addColumn('joined', function ($item) {
                return dateTime($item->created_at, 'd M Y h:i A');
            })
            ->addColumn('action', function ($item) {
                $deleteUrl = route('admin.subscriber.remove', $item->id);
                $sendEmailUrl = route('admin.subscriber.sendEmailForm', $item->id);
                return '

                        <div class="btn-group" role="group">
                      <a href="' . $sendEmailUrl . '" class="btn btn-white btn-sm">
                        <i class="bi-envelope dropdown-item-icon"></i> ' . trans("Send Mail") . '
                      </a>
                    <div class="btn-group">
                      <button type="button" class="btn btn-white btn-icon btn-sm dropdown-toggle dropdown-toggle-empty" id="userEditDropdown" data-bs-toggle="dropdown" aria-expanded="false"></button>
                      <div class="dropdown-menu dropdown-menu-end mt-1" aria-labelledby="userEditDropdown">
                          <a class="deleteBtn text-danger"
                               href="javascript:void(0)"
                               data-route="' . $deleteUrl . '"
                               data-bs-toggle="modal" data-bs-target="#deleteModal">
                               <i class="bi-trash dropdown-item-icon text-danger"></i> '.trans("Delete") . '
                            </a>
                      </div>
                    </div>
                  </div>
                        ';
            })
            ->rawColumns(['no', 'email', 'joined' , 'action'])
            ->make(true);
    }

    public function remove($id)
    {
        try {
            $subscriber = Subscriber::findOrFail($id);
            $subscriber->delete();
            return back()->with('success', 'Subscriber has been removed');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function sendEmailForm($id)
    {
        $subscriber = Subscriber::findOrFail($id);
        return view('admin.subscriber.send_email_form', compact('subscriber'));
    }

    public function sendEmail(Request $request, $id)
    {
        $rules = [
            'subject' => 'required',
            'message' => 'required',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $basic = basicControl();
        $email_from = $basic->sender_email;
        $requestMessage = $request->message;
        $subject = $request->subject;
        $email_body = $basic->email_description;

        if (!Subscriber::first()) return back()->withInput()->with('error', 'No subscribers to send email.');
        $subscriber = Subscriber::where('id',$id)->first();
            $name = explode('@', $subscriber->email)[0];
            $message = str_replace("[[name]]", $name, $email_body);
            $message = str_replace("[[message]]", $requestMessage, $message);
            @Mail::to($subscriber->email)->queue(new SendMail($email_from, $subject, $message));
        return back()->with('success', 'Email has been sent to subscribers.');
    }


}
