<x-layout>
    <div class="container pt-4 mt-5 min-vh-100">

        {{-- title --}}
        <div class="text-center row justify-content-center align-items-center">
            <div class="col-12">
                <h1 class="mb-1 display-1 fw-bold">
                    {{ $article->title }}
                </h1>

                <p class="mb-2 fs-4">
                    {{ __('ui.articoloPubblicatoDi') }} {{ $article->user->name }}
                </p>
            </div>
        </div>

        {{-- card --}}
        <div class="pt-3 pb-5 row justify-content-center align-item-center">

            {{-- fotografia --}}
            <div
                class="px-0 mt-2 mb-5 col-12 d-flex justify-content-center align-items-center col-md-6 bg-2-s rounded-5 img-container-detail show-border">
                @if ($article->images->count() > 0)
                    <swiper-container class="mySwiper swiper-container-show" pagination="false" effect="coverflow"
                        grab-cursor="true" centered-slides="true" slides-per-view="auto" coverflow-effect-rotate="50"
                        coverflow-effect-stretch="0" coverflow-effect-depth="100" coverflow-effect-modifier="1"
                        coverflow-effect-slide-shadows="true">
                        @foreach ($article->images as $key => $image)
                            <swiper-slide
                                class="swiper-slide-show rounded-4 overflow-hidden @if ($loop->first) active @endif">
                                <div>
                                    <img src="{{ $image->getUrl(600, 600) }}" class="rounded-4 h-100 aspect-ratio-1"
                                        alt="Immagine {{ $key + 1 }} dell'articolo {{ $article->title }}" />
                                </div>
                            </swiper-slide>
                        @endforeach
                    </swiper-container>
                @else
                    <swiper-container class="mySwiper swiper-container-show" pagination="true" effect="coverflow"
                        grab-cursor="true" centered-slides="true" slides-per-view="auto" coverflow-effect-rotate="50"
                        coverflow-effect-stretch="0" coverflow-effect-depth="100" coverflow-effect-modifier="1"
                        coverflow-effect-slide-shadows="true">
                        <swiper-slide class="overflow-hidden swiper-slide-show rounded-4">
                            <div>
                                <img src="https://picsum.photos/300" class="rounded-4 h-100 aspect-ratio-1"
                                    alt="Nessun foto inserita dall'utente">
                            </div>
                        </swiper-slide>
                    </swiper-container>
                @endif
            </div>

            {{-- dettagli articolo --}}
            <div class="mb-3 col-12 col-md-6 min-vh-50 ps-lg-5 d-flex justify-content-between flex-column ">
                <div>
                    {{-- Prezzo e condizione --}}
                    <h3 class="mb-3 fw-bold price-detail">
                        {{ __('ui.€') }}{{ $article->price }}
                        <span class="fs-1 c-7 fst-italic text-uppercase ">
                            @if ($article->condition == 'new')
                                {{ __('ui.new') }}
                            @elseif ($article->condition == 'used')
                                {{ __('ui.used') }}
                            @elseif ($article->condition == 'reconditioned')
                                {{ __('ui.reconditioned') }}
                            @endif
                        </span>
                    </h3>

                    {{-- Descrizione --}}
                    <p class="fs-7">
                        <span class="fw-bold">
                            {{ __('ui.informazioniSuQuestoArticolo') }}:
                        </span>
                        <br>
                        {{ $article->description }}
                    </p>

                    {{-- Categoria --}}
                    <div class="pt-2 mt-3 fs-7">
                        <p class="pb-0 mb-0 fw-bold">
                            {{ __('ui.categoria') }}:
                        </p>
                        <a href="{{ route('byCategory', ['category' => $article->category]) }}"
                            class="c-1 fst-italic fs-5" target="_blank">
                            {{ __("ui.{$article->category->name}") }}
                        </a>

                    </div>

                    {{-- Altri tag --}}
                    @foreach ($article->images as $key => $image)
                        @if ($image->labels)
                            <p class="pt-2 mt-3 mb-0 fs-7 fw-bold">
                                @if ($article->images->count() > 1)
                                    Hashtag che descrivono l'immagine {{ $key + 1 }}:
                                @else
                                    Hashtag che descrivono l'immagine:
                                @endif
                            </p>
                            <p class="mt-0 fs-7">
                                @foreach ($image->labels as $label)
                                    <span class="c-7">
                                        #{{ $label }}
                                    </span>

                                    @if (!$loop->last)
                                        <span class="c-7">
                                            ,
                                        </span>
                                    @else
                                        <span class="c-7">
                                            .
                                        </span>
                                    @endif
                                @endforeach
                            </p>
                        @endif
                    @endforeach

                </div>
                {{-- Informazioni secondarie --}}
                <div class="data-container-detail w-100 d-flex justify-content-between" id="data-container-detail">
                    <p class="data-detail">{{ __('ui.approvatoDaiNostriRevisori') }}</p>
                    <p class="data-detail">{{ $article->updated_at->format('d/m/Y') }}</p>
                </div>


            </div>
        </div>
    </div>

    <x-footer />
</x-layout>
