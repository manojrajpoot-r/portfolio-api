<?php

namespace App\Http\Controllers\Api\Contact;
use App\Http\Controllers\Controller;
use App\Http\Requests\ContactRequest;
use App\Mail\ContactMail;
use App\Models\Contact;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    use ApiResponseTrait;

    public function store(ContactRequest $request): JsonResponse
    {
        Contact::create($request->validated());

        Mail::to(config('mail.from.address'))
            ->queue(new ContactMail($request->validated()));

        return $this->success(null, 'Message sent! We will get back to you soon.', 201);
    }
}