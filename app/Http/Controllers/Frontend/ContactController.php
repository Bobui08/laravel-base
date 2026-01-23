<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\SeoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function __construct(
        protected SeoService $seoService
    ) {}

    /**
     * Display the contact page.
     */
    public function show(): View
    {
        $seo = $this->seoService->generatePageMeta([
            'title' => 'Liên hệ',
            'description' => 'Liên hệ với chúng tôi.',
        ]);

        return view('frontend.contact.show', compact('seo'));
    }

    /**
     * Submit contact form.
     */
    public function submit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ], [
            'name.required' => 'Vui lòng nhập họ tên.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không hợp lệ.',
            'subject.required' => 'Vui lòng nhập tiêu đề.',
            'message.required' => 'Vui lòng nhập nội dung.',
        ]);

        // TODO: Send email notification
        // Mail::to(config('mail.admin_email'))->send(new ContactFormMail($validated));

        // TODO: Save to database if needed
        // Contact::create($validated);

        return redirect()
            ->route('contact.show')
            ->with('success', 'Cảm ơn bạn đã liên hệ. Chúng tôi sẽ phản hồi trong thời gian sớm nhất.');
    }
}
