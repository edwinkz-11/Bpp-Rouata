<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactRequest;
use App\Mail\PesanMasuk;
use App\Models\ContactMessage;
use App\Models\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('web.contact');
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        $message = ContactMessage::create($request->safe()->except('website') + ['status' => 'new']);

        $this->notify($message);

        return redirect()->route('contact')->with('sent', true);
    }

    /** Pesan sudah tersimpan, jadi gangguan server email tidak boleh menggagalkan kiriman pengunjung. */
    private function notify(ContactMessage $message): void
    {
        $to = config('routa.notify_email') ?: Profile::bpp()->email;

        if (! $to) {
            return;
        }

        try {
            Mail::to($to)->send(new PesanMasuk($message));
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
