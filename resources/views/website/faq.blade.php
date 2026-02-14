@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'الأسئلة الشائعة' : 'FAQs')

@section('content')
<div class="hero-gradient py-5">
    <div class="container hero-content text-center">
        <h1 class="display-5 fw-bold mb-3">{{ __('plans.faq_title') }}</h1>
        <p class="lead opacity-90">{{ __('plans.faq_subtitle') }}</p>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="accordion" id="faqAccordion">
                @foreach(__('plans.faqs') as $index => $faq)
                    <div class="accordion-item border-0 mb-3 rounded-4 overflow-hidden shadow-sm">
                        <h2 class="accordion-header">
                            <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }} fw-bold" 
                                    type="button" 
                                    data-bs-toggle="collapse" 
                                    data-bs-target="#faq{{ $index }}">
                                <i class="bi bi-question-circle me-2" style="color: #2B5BA4;"></i>
                                {{ $faq['question'] }}
                            </button>
                        </h2>
                        <div id="faq{{ $index }}" 
                             class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" 
                             data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted">
                                {{ $faq['answer'] }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
