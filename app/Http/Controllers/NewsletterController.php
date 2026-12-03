<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email:rfc', 'max:190']], [
            'email.required' => __('site.nl_required'),
            'email.email'    => __('site.nl_invalid'),
        ]);

        // TODO: خزّن الإيميل (Model / Mailchimp / ...)
        // Subscriber::firstOrCreate(['email' => $data['email']]);

        return response()->json(['ok' => true, 'message' => __('site.nl_success')]);
    }
}
