@extends('layouts.page', ['layout' => 'public', 'page' => 'faq', 'title' => 'faqTitle', 'nav' => 'faq', 'scripts' => ['pages']])

@section('content')
    <section class="page-head">
        <div class="container">
            <h1 data-i18n="faqTitle"></h1>
            <p class="lead" data-i18n="faqLead"></p>
        </div>
    </section>

    <section class="section">
        <div class="container narrow">
            <div class="faq">
                <details class="faq-item" open><summary data-i18n="faqQ1"></summary><p data-i18n="faqA1"></p></details>
                <details class="faq-item"><summary data-i18n="faqQ2"></summary><p data-i18n="faqA2"></p></details>
                <details class="faq-item"><summary data-i18n="faqQ3"></summary><p data-i18n="faqA3"></p></details>
                <details class="faq-item"><summary data-i18n="faqQ4"></summary><p data-i18n="faqA4"></p></details>
                <details class="faq-item"><summary data-i18n="faqQ5"></summary><p data-i18n="faqA5"></p></details>
                <details class="faq-item"><summary data-i18n="faqQ6"></summary><p data-i18n="faqA6"></p></details>
                <details class="faq-item"><summary data-i18n="faqQ7"></summary><p data-i18n="faqA7"></p></details>
            </div>

            <div class="card faq-more">
                <span data-i18n="faqMore"></span>
                <a class="btn btn-primary" href="/contact" data-i18n="navContact"></a>
            </div>
        </div>
    </section>
@endsection
