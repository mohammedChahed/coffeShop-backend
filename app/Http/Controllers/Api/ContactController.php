<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactMessageRequest;
use App\Http\Resources\ContactMessageResource;
use App\Models\ContactMessage;

class ContactController extends Controller
{
    public function store(StoreContactMessageRequest $request)
    {
        $message = ContactMessage::create($request->validated());

        return new ContactMessageResource($message);
    }

    public function index()
    {
        $messages = ContactMessage::latest()->get();

        return ContactMessageResource::collection($messages);
    }
}
