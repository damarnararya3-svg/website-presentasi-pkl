@props(['preview' => 'cover'])

<div class="thumb-canvas thumb-canvas--{{ $preview }}" aria-hidden="true">
    @switch($preview)
        @case('cover')
            <span class="thumb-col">
                <span class="thumb-kicker"></span>
                <span class="thumb-title"></span>
                <span class="thumb-title thumb-title--short"></span>
                <span class="thumb-line"></span>
                <span class="thumb-line thumb-line--short"></span>
            </span>
            <span class="thumb-side">
                <span class="thumb-logo"></span>
                <span class="thumb-line thumb-line--short"></span>
            </span>
            @break

        @case('background')
            <span class="thumb-col">
                <span class="thumb-kicker"></span>
                <span class="thumb-block thumb-block--quote"></span>
            </span>
            <span class="thumb-grid thumb-grid--two">
                <span class="thumb-card"></span>
                <span class="thumb-card"></span>
                <span class="thumb-card"></span>
                <span class="thumb-card"></span>
            </span>
            @break

        @case('history')
            <span class="thumb-col thumb-col--full">
                <span class="thumb-kicker"></span>
                <span class="thumb-rail">
                    @for ($i = 0; $i < 6; $i++)
                        <span class="thumb-rail__node"></span>
                    @endfor
                </span>
                <span class="thumb-grid thumb-grid--three">
                    <span class="thumb-card"></span>
                    <span class="thumb-card"></span>
                    <span class="thumb-card"></span>
                </span>
            </span>
            @break

        @case('profile')
            <span class="thumb-col thumb-col--full">
                <span class="thumb-kicker"></span>
                <span class="thumb-title thumb-title--short"></span>
                <span class="thumb-grid thumb-grid--two">
                    <span class="thumb-card thumb-card--icon"></span>
                    <span class="thumb-card thumb-card--icon"></span>
                    <span class="thumb-card thumb-card--icon"></span>
                    <span class="thumb-card thumb-card--icon"></span>
                </span>
            </span>
            @break

        @case('timeline')
            <span class="thumb-col thumb-col--full">
                <span class="thumb-kicker"></span>
                <span class="thumb-title thumb-title--short"></span>
                <span class="thumb-rail">
                    @for ($i = 0; $i < 6; $i++)
                        <span class="thumb-rail__node{{ $i === 0 ? ' is-active' : '' }}"></span>
                    @endfor
                </span>
                <span class="thumb-card thumb-card--empty"></span>
            </span>
            @break

        @case('tools')
            <span class="thumb-col thumb-col--full">
                <span class="thumb-kicker"></span>
                <span class="thumb-process">
                    @for ($i = 0; $i < 6; $i++)
                        <span class="thumb-process__step">
                            <span class="thumb-dot"></span>
                            <span class="thumb-card thumb-card--media"></span>
                        </span>
                    @endfor
                </span>
            </span>
            @break

        @case('process')
            <span class="thumb-col thumb-col--full">
                <span class="thumb-kicker"></span>
                <span class="thumb-process">
                    @for ($i = 0; $i < 6; $i++)
                        <span class="thumb-process__step">
                            <span class="thumb-dot"></span>
                            <span class="thumb-card thumb-card--media"></span>
                        </span>
                    @endfor
                </span>
            </span>
            @break

        @case('figma')
            <span class="thumb-col">
                <span class="thumb-kicker"></span>
                <span class="thumb-block thumb-block--image"></span>
            </span>
            <span class="thumb-col thumb-col--panel">
                <span class="thumb-line"></span>
                <span class="thumb-line"></span>
                <span class="thumb-line thumb-line--short"></span>
                <span class="thumb-line"></span>
                <span class="thumb-line thumb-line--short"></span>
            </span>
            @break

        @case('implementation')
            <span class="thumb-col">
                <span class="thumb-kicker"></span>
                <span class="thumb-block thumb-block--image"></span>
            </span>
            <span class="thumb-col thumb-col--rail">
                <span class="thumb-line thumb-line--short"></span>
                <span class="thumb-block thumb-block--small"></span>
                <span class="thumb-block thumb-block--small"></span>
                <span class="thumb-block thumb-block--small"></span>
            </span>
            @break

        @case('learning')
            <span class="thumb-col thumb-col--full">
                <span class="thumb-kicker"></span>
                <span class="thumb-title thumb-title--short"></span>
                <span class="thumb-grid thumb-grid--two">
                    <span class="thumb-card thumb-card--list"></span>
                    <span class="thumb-card thumb-card--list"></span>
                </span>
            </span>
            @break

        @case('conclusion')
            <span class="thumb-col thumb-col--full">
                <span class="thumb-kicker"></span>
                <span class="thumb-block thumb-block--statement"></span>
                <span class="thumb-grid thumb-grid--two">
                    <span class="thumb-card"></span>
                    <span class="thumb-card"></span>
                </span>
            </span>
            @break

        @default
            <span class="thumb-col thumb-col--centered">
                <span class="thumb-kicker"></span>
                <span class="thumb-title"></span>
                <span class="thumb-line"></span>
                <span class="thumb-line thumb-line--short"></span>
                <span class="thumb-pill"></span>
            </span>
    @endswitch
</div>
