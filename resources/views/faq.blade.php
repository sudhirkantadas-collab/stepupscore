@extends('layouts.masterlayout')

@section('content')
    <style>
        .faq-header {
            background: linear-gradient(to right, #0d6efd, #6610f2);
            color: white;
            padding: 60px 0;
            text-align: center;
        }

        .faq-header h1 {
            font-size: 2.5rem;
            font-weight: bold;
        }

        .accordion-button:not(.collapsed) {
            background-color: #0d6efd;
            color: white;
        }
    </style>
    <div class="faq-header">
        <div class="container">
            <h1>Credit Improvement FAQs</h1>
            <p class="lead mt-3">Everything You Need to Know About Credit Scores & Repair</p>
        </div>
    </div>

    <div class="container my-5">
        <div class="accordion" id="creditFaq">

            @foreach ($faqs as $question => $answer)
                <div class="accordion-item">
                    <h2 class="accordion-header" id="heading{{ $loop->index }}">
                        <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button"
                            data-bs-toggle="collapse" data-bs-target="#collapse{{ $loop->index }}"
                            aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                            aria-controls="collapse{{ $loop->index }}">
                            {{ $loop->iteration }}. {{ $question }}
                        </button>
                    </h2>

                    <div id="collapse{{ $loop->index }}"
                        class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}"
                        aria-labelledby="heading{{ $loop->index }}" data-bs-parent="#creditFaq">
                        <div class="accordion-body">
                            {!! $answer !!}
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
@endsection
