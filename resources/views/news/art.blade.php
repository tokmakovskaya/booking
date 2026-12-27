<svg class="art art-{{ $variant }}" viewBox="0 0 420 280" aria-hidden="true" fill="#302545">
    <circle cx="210" cy="140" r="115" fill="#fff" opacity=".24"/>
    <ellipse cx="210" cy="140" rx="188" ry="67" transform="rotate(-21 210 140)" stroke="currentColor" stroke-width="1.4" stroke-dasharray="5 6" fill="none"/>
    @if ($variant === 0)
        <g transform="rotate(-10 210 140)">
            <rect x="123" y="68" width="194" height="169" rx="21"/>
            <rect x="114" y="58" width="194" height="169" rx="21" fill="#fffaf1" stroke="#302545" stroke-width="4"/>
            <path d="M116 107V78q0-18 18-18h154q18 0 18 18v29Z" fill="#ff754e"/>
            @foreach ([154,211,268] as $x)
                <path d="M{{ $x }} 45v30" stroke="#302545" stroke-width="10" stroke-linecap="round"/>
            @endforeach
            @for ($i = 0; $i < 12; $i++)
                <rect x="{{ 139 + 39 * ($i % 4) }}" y="{{ 122 + 32 * intdiv($i, 4) }}" width="24" height="19" rx="5" fill="#ddd7ed"/>
            @endfor
            <circle cx="265" cy="197" r="34" fill="#b9eaa9" stroke="#302545" stroke-width="4"/>
            <path d="M250 196l11 11 19-22" fill="none" stroke="#302545" stroke-width="6" stroke-linecap="round"/>
        </g>
    @elseif ($variant === 1)
        <path d="M255 38a108 108 0 1 0 64 165A125 125 0 0 1 255 38" fill="#ffda86"/>
        <circle cx="185" cy="155" r="84"/>
        <circle cx="179" cy="148" r="80" fill="#fff9ee" stroke="#302545" stroke-width="4"/>
        @for ($i = 0; $i < 12; $i++)
            <rect x="176" y="78" width="6" height="13" rx="3" transform="rotate({{ 30*$i }} 179 148)"/>
        @endfor
        <path d="M146 118l33 30 39-20" stroke="#302545" stroke-width="8" stroke-linecap="round" fill="none"/>
        <circle cx="179" cy="148" r="9" fill="#ff714e"/>
    @else
        <g transform="rotate(10 210 140)">
            <rect x="113" y="68" width="193" height="164" rx="29"/>
            <rect x="106" y="58" width="193" height="164" rx="29" fill="#fffaf1" stroke="#302545" stroke-width="4"/>
            <path d="M108 111V87q0-27 27-27h135q27 0 27 27v24" fill="#ff714e"/>
            <path d="M153 45v33m99-33v33" stroke="#302545" stroke-linecap="round" stroke-width="13"/>
            <path d="M128 136h61m-61 25h45m-45 25h59" stroke="#cab8fa" stroke-width="11" stroke-linecap="round"/>
        </g>
        <circle cx="277" cy="177" r="64" fill="#302545"/>
        <circle cx="274" cy="172" r="60" fill="#ffe283" stroke="#302545" stroke-width="4"/>
        <path d="M274 134v38l26 13" fill="none" stroke="#302545" stroke-width="8" stroke-linecap="round"/>
        <circle cx="274" cy="172" r="7"/>
    @endif
    <path d="M70 56q0 28 25 28-25 0-25 28 0-28-25-28 25 0 25-28M353 162q0 18 17 18-17 0-17 18 0-18-17-18 17 0 17-18" fill="currentColor"/>
    <path d="M320 54l18-18m-6 37 27-5m-60-27 4-23" stroke="currentColor" stroke-width="5" stroke-linecap="round"/>
    <circle cx="83" cy="211" r="9" fill="#ff714e"/>
</svg>
