{{--
  Split-panel layout for auth pages (login / register): image on the left, form on the right.
  Expects: $imageUrl, $imageClass (optional, e.g. 'split-panel__image--admin'), $tagline, $title, $subtitle,
           $formAction, $formContentView (view name for form body, e.g. 'partials.login-form-fields'),
           $formViewData (array for that view), $demoEmail (optional, for login pages), $links (array)
--}}
<div class="split-panel">
    <div class="split-panel__image split-panel__image--photo {{ $imageClass ?? '' }}" style="background-image: url('{{ $imageUrl }}');">
        <div class="split-panel__image-inner">
            <p class="split-panel__tagline">{{ $tagline }}</p>
        </div>
    </div>
    <div class="split-panel__form">
        <div class="split-panel__form-inner">
            <h1 class="split-panel__title">{{ $title }}</h1>
            <p class="split-panel__subtitle">{{ $subtitle }}</p>

            @if(!empty($demoEmail))
            <div class="demo-creds">
                <p>Demo credentials (from seeder)</p>
                <code>Email: {{ $demoEmail }}</code>
                <code>Password: password</code>
            </div>
            @endif

            <form method="POST" action="{{ $formAction }}" class="auth-form">
                @csrf
                @include($formContentView, $formViewData ?? [])
            </form>

            @if(!empty($links))
            <div class="split-panel__links">
                @foreach($links as $link)
                    <a href="{{ $link['url'] }}">{{ $link['text'] }}</a>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>
