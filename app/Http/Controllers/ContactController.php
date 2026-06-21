<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Services\ContactSubmissionService;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    public function store(StoreContactRequest $request, ContactSubmissionService $submissions): RedirectResponse
    {
        $submissions->submit($request->validated(), $request->ip());

        return redirect()
            ->to(route('home').'#contact')
            ->with('contact_success', portfolio('contact.success_message'));
    }
}
