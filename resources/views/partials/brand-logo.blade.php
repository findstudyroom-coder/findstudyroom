@php
    $variant = $variant ?? 'light';
    $svgClass = $svgClass ?? '';
    $svgStyle = $svgStyle ?? 'height: 40px; width: auto; display: block;';
    $wrapperStyle = $variant === 'dark'
        ? 'display: inline-flex; align-items: center; background: #ffffff; border-radius: 10px; padding: 6px 12px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.14); line-height: 1;'
        : 'display: inline-flex; align-items: center; line-height: 1;';
@endphp
<span style="{{ $wrapperStyle }}" class="{{ $wrapperClass ?? '' }}">
    <svg xmlns="http://www.w3.org/2000/svg"
         viewBox="38 43 564 114"
         preserveAspectRatio="xMinYMid meet"
         role="img"
         aria-label="Findstudyroom — Stack Up Your Focus"
         font-family="'Poppins','Nunito','Segoe UI',Arial,sans-serif"
         @if($svgClass) class="{{ $svgClass }}" @endif
         @if($svgStyle) style="{{ $svgStyle }}" @endif>
        <!-- Stacked bars mark -->
        <g transform="translate(40,51)">
            <rect x="14" y="0"  width="104" height="26" rx="13" fill="#1B2A41"/>
            <rect x="30" y="36" width="104" height="26" rx="13" fill="#2BA69A"/>
            <rect x="6"  y="72" width="104" height="26" rx="13" fill="#E8A33D"/>
        </g>
        <!-- Highlighter behind "study" -->
        <rect x="307" y="74" width="160" height="38" rx="5" fill="#FFE066" transform="rotate(-1.2 387 93)"/>
        <!-- Wordmark -->
        <g font-size="50" font-weight="700" fill="#1B2A41">
            <text x="195" y="108" textLength="114" lengthAdjust="spacingAndGlyphs">find</text>
            <text x="313" y="108" textLength="150" lengthAdjust="spacingAndGlyphs">study</text>
            <text x="467" y="108" textLength="124" lengthAdjust="spacingAndGlyphs">room</text>
        </g>
        <text x="198" y="144" font-size="14" font-weight="500" letter-spacing="6" fill="#7A8794">STACK UP YOUR FOCUS</text>
    </svg>
</span>
